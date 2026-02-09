<?php

namespace Tests\Unit;

use App\Models\Student;
use App\Services\PredictionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PredictionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $predictionService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->predictionService = new PredictionService;
    }

    /**
     * Test prediction with heuristic when no data is present.
     */
    public function test_prediction_uses_heuristic_when_empty_db(): void
    {
        // Heuristic: >5 hrs AND >75% attendance = Pass
        $this->assertEquals('Pass', $this->predictionService->predict(6, 80));
        $this->assertEquals('Fail', $this->predictionService->predict(4, 80));
        $this->assertEquals('Fail', $this->predictionService->predict(6, 70));
    }

    /**
     * Test prediction with ML when enough data is present.
     */
    public function test_prediction_uses_ml_with_data(): void
    {
        // Create strong correlations for the ML to pick up
        // Success group
        Student::factory()->count(5)->create([
            'study_hours' => 10,
            'attendance' => 95,
            'pass_fail' => 'Pass',
        ]);

        // Failure group
        Student::factory()->count(5)->create([
            'study_hours' => 1,
            'attendance' => 20,
            'pass_fail' => 'Fail',
        ]);

        // Test high values
        $this->assertEquals('Pass', $this->predictionService->predict(9, 90));

        // Test low values
        $this->assertEquals('Fail', $this->predictionService->predict(2, 30));
    }
}

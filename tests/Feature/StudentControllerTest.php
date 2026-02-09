<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test dashboard access.
     */
    public function test_dashboard_can_be_accessed(): void
    {
        $response = $this->get('/students');

        $response->assertStatus(200);
        $response->assertSee('Student Dashboard');
    }

    /**
     * Test successful student creation and prediction.
     */
    public function test_student_can_be_added_with_prediction(): void
    {
        // Seed some data for training
        Student::factory()->create(['study_hours' => 10, 'attendance' => 95, 'pass_fail' => 'Pass']);
        Student::factory()->create(['study_hours' => 2, 'attendance' => 40, 'pass_fail' => 'Fail']);

        $response = $this->post('/students', [
            'name' => 'New Student',
            'study_hours' => 8,
            'attendance' => 90,
        ]);

        $response->assertRedirect('/students');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('students', [
            'name' => 'New Student',
        ]);
    }

    /**
     * Test validation errors.
     */
    public function test_validation_fails_for_invalid_input(): void
    {
        $response = $this->post('/students', [
            'name' => '', // Required
            'study_hours' => 25, // Max 24
            'attendance' => 101, // Max 100
        ]);

        $response->assertSessionHasErrors(['name', 'study_hours', 'attendance']);
    }

    /**
     * Test student deletion.
     */
    public function test_student_can_be_deleted(): void
    {
        $student = Student::factory()->create();

        $response = $this->delete("/students/{$student->id}");

        $response->assertRedirect('/students');
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}

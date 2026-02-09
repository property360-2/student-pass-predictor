<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic unit test example.
     */
    public function test_student_can_be_created(): void
    {
        $student = Student::create([
            'name' => 'Test Student',
            'study_hours' => 5.5,
            'attendance' => 90,
            'pass_fail' => 'Pass',
        ]);

        $this->assertDatabaseHas('students', [
            'name' => 'Test Student',
            'pass_fail' => 'Pass',
        ]);
    }

    public function test_student_model_mass_assignment(): void
    {
        $student = new Student();
        $student->fill([
            'name' => 'Mass Assign',
            'study_hours' => 10,
            'attendance' => 100,
            'pass_fail' => 'Pass',
            'random_attribute' => 'Should Not Be Filled', // This should be ignored
        ]);

        $this->assertEquals('Mass Assign', $student->name);
        $this->assertNull($student->random_attribute);
    }
}

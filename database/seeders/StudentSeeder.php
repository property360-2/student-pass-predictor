<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::create(['name' => 'Alice', 'study_hours' => 10, 'attendance' => 95, 'pass_fail' => 'Pass']);
        Student::create(['name' => 'Bob', 'study_hours' => 2, 'attendance' => 45, 'pass_fail' => 'Fail']);
        Student::create(['name' => 'Charlie', 'study_hours' => 8, 'attendance' => 90, 'pass_fail' => 'Pass']);
        Student::create(['name' => 'Diana', 'study_hours' => 1, 'attendance' => 30, 'pass_fail' => 'Fail']);
        Student::create(['name' => 'Eve', 'study_hours' => 6, 'attendance' => 80, 'pass_fail' => 'Pass']);
    }
}

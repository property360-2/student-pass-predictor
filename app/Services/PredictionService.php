<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Phpml\Classification\Linear\LogisticRegression;

class PredictionService
{
    /**
     * Predict pass/fail outcome using Logistic Regression or Heuristic Fallback.
     *
     * @return string 'Pass' or 'Fail'
     */
    public function predict(float $studyHours, float $attendance): string
    {
        // Optimization: Fetch only necessary columns for training
        // Limiting to recent 1000 records for performance balance if dataset grows large
        $students = Student::whereNotNull('pass_fail')
            ->select('study_hours', 'attendance', 'pass_fail')
            ->latest()
            ->take(1000)
            ->get();

        $samples = [];
        $labels = [];

        foreach ($students as $student) {
            $samples[] = [$student->study_hours, $student->attendance];
            // Map 'Pass' to 1 and 'Fail' to -1
            $labels[] = ($student->pass_fail === 'Pass') ? 1 : -1;
        }

        // Need at least 2 samples with different labels ideally, but 2 samples total is the bare minimum for code execution
        if (count($samples) >= 2) {
            try {
                $classifier = new LogisticRegression;
                $classifier->train($samples, $labels);
                $numericPrediction = $classifier->predict([$studyHours, $attendance]);

                // Map back to string
                return ($numericPrediction == 1) ? 'Pass' : 'Fail';
            } catch (\Exception $e) {
                // Log the error for debugging
                Log::error('ML Prediction Error: '.$e->getMessage());

                return $this->heuristicPredict($studyHours, $attendance);
            }
        }

        // Fallback rule if not enough data
        return $this->heuristicPredict($studyHours, $attendance);
    }

    /**
     * Fallback prediction algorithm based on simple heuristics.
     *
     * @return string 'Pass' or 'Fail'
     */
    private function heuristicPredict(float $studyHours, float $attendance): string
    {
        // Simple heuristic: >5 hours study AND >75% attendance = Pass
        if ($studyHours > 5 && $attendance > 75) {
            return 'Pass';
        }

        return 'Fail';
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Phpml\Classification\Linear\LogisticRegression;
use Illuminate\Support\Facades\Log;

/**
 * Class StudentController
 * 
 * Handles student management and pass/fail predictions.
 * 
 * @package App\Http\Controllers
 */
class StudentController extends Controller
{
    /**
     * Display a listing of the students with summary statistics.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $students = Student::latest()->paginate(10);
        
        // Calculate global stats efficiently
        $totalStudents = Student::count();
        $predictedPass = Student::where('pass_fail', 'Pass')->count();
        $predictedFail = Student::where('pass_fail', 'Fail')->count();
        $avgStudyHours = Student::avg('study_hours');

        return view('students.index', compact('students', 'totalStudents', 'predictedPass', 'predictedFail', 'avgStudyHours'));
    }

    /**
     * Show the form for creating a new student.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage and predict the outcome.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'study_hours' => 'required|numeric|min:0|max:24',
            'attendance' => 'required|numeric|between:0,100',
        ]);

        $prediction = $this->predictPassFail($request->study_hours, $request->attendance);

        Student::create([
            'name' => $request->name,
            'study_hours' => $request->study_hours,
            'attendance' => $request->attendance,
            'pass_fail' => $prediction
        ]);

        return redirect()->route('students.index')->with('success', 'Student added successfully! Predicted outcome: ' . $prediction);
    }

    /**
     * Predict pass/fail outcome using Logistic Regression or Heuristic Fallback.
     *
     * @param  float  $studyHours
     * @param  float  $attendance
     * @return string 'Pass' or 'Fail'
     */
    private function predictPassFail($studyHours, $attendance)
    {
        // Optimize: Select only necessary columns
        $students = Student::whereNotNull('pass_fail')
            ->select('study_hours', 'attendance', 'pass_fail')
            ->get();
        
        $samples = [];
        $labels = [];

        foreach ($students as $student) {
            $samples[] = [$student->study_hours, $student->attendance];
            // Map 'Pass' to 1 and 'Fail' to -1
            $labels[] = ($student->pass_fail === 'Pass') ? 1 : -1;
        }

        if (count($samples) >= 2) {
            try {
                $classifier = new LogisticRegression();
                $classifier->train($samples, $labels);
                $numericPrediction = $classifier->predict([$studyHours, $attendance]);
                
                // Map back to string
                return ($numericPrediction == 1) ? 'Pass' : 'Fail';
            } catch (\Exception $e) {
                // Log the error for debugging
                Log::error('ML Prediction Error: ' . $e->getMessage());
                
                return $this->heuristicPredict($studyHours, $attendance);
            }
        }

        // Fallback rule if not enough data
        return $this->heuristicPredict($studyHours, $attendance);
    }

    /**
     * Fallback prediction algorithm based on simple heuristics.
     *
     * @param  float  $studyHours
     * @param  float  $attendance
     * @return string 'Pass' or 'Fail'
     */
    private function heuristicPredict($studyHours, $attendance)
    {
        // Simple heuristic: >5 hours study AND >75% attendance = Pass
        if ($studyHours > 5 && $attendance > 75) {
            return 'Pass';
        }
        return 'Fail';
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\PredictionService;
use Illuminate\Http\Request;

/**
 * Class StudentController
 *
 * Handles student management and pass/fail predictions.
 */
class StudentController extends Controller
{
    protected $predictionService;

    public function __construct(PredictionService $predictionService)
    {
        $this->predictionService = $predictionService;
    }

    /**
     * Display a listing of the students with summary statistics.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $students = Student::latest()->paginate(10);

        // Calculate global stats efficiently
        // In a high-traffic app, these should be cached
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
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'study_hours' => 'required|numeric|min:0|max:24',
            'attendance' => 'required|numeric|between:0,100',
        ]);

        $prediction = $this->predictionService->predict($request->study_hours, $request->attendance);

        Student::create([
            'name' => $request->name,
            'study_hours' => $request->study_hours,
            'attendance' => $request->attendance,
            'pass_fail' => $prediction,
        ]);

        return redirect()->route('students.index')->with('success', 'Student added successfully! Predicted outcome: '.$prediction);
    }

    /**
     * Remove the specified student from storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}

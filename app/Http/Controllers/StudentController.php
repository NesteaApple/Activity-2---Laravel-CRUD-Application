<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all students and send them to the 'index' view
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        // Just show the form to add a new student
        return view('students.create');
    }

    public function store(Request $request)
    {
        // 1. Validate the form data
        $request->validate([
            'student_id' => 'required|unique:students',
            'full_name'  => 'required',
            'course'     => 'required',
            'year_level' => 'required',
            'email'      => 'required|email|unique:students',
        ]);

        // 2. Save to database using the $fillable fields we set up earlier
        Student::create($request->all());

        // 3. Redirect back to the list with a success message
        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully!');
    }

    /**
     * Display the specified resource.
     */
    // Shows a single student's details
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Shows the form to edit a student
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Saves the updated student data to the database
    public function update(Request $request, Student $student)
    {
        $request->validate([
            // Notice we ignore the current student's ID for the unique check
            'student_id' => 'required|unique:students,student_id,' . $student->id,
            'full_name'  => 'required',
            'course'     => 'required',
            'year_level' => 'required',
            'email'      => 'required|email|unique:students,email,' . $student->id,
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully!');
    }

    // Deletes the student from the database
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully!');
    }
}

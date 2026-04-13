<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // READ - Show all students
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // CREATE - Show form
    public function create()
    {
        return view('students.create');
    }

    // CREATE - Save to database
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:students',
            'course'     => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:4',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully!');
    }

    // READ - Show one student
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // UPDATE - Show edit form
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // UPDATE - Save changes
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:students,email,' . $student->id,
            'course'     => 'required|string|max:255',
            'year_level' => 'required|integer|min:1|max:4',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully!');
    }

    // DELETE
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // READ: List all students
    public function index()
    {
        $students = Student::orderBy('id', 'desc')->get();
        return view('students.index', compact('students'));
    }

    // CREATE: Show add student form
    public function create()
    {
        return view('students.create');
    }

    // CREATE: Save new student to MySQL
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:100',
            'rollno' => 'required|string|max:50|unique:students,rollno',
            'email'  => 'required|email|max:100',
            'course' => 'required|string|max:100',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
                         ->with('success', 'Student record added successfully.');
    }

    // UPDATE: Show edit form for a student
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // UPDATE: Save changes to MySQL
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:100',
            'rollno' => 'required|string|max:50|unique:students,rollno,' . $student->id,
            'email'  => 'required|email|max:100',
            'course' => 'required|string|max:100',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
                         ->with('success', 'Student record updated successfully.');
    }

    // DELETE: Remove student from MySQL
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student record deleted successfully.');
    }
}
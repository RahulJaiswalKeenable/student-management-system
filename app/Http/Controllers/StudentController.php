<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Show dashboard with student list
    public function index(Request $request)
    {
        $search = $request->input('search');
        $students = Student::when($search, function($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('class', 'like', "%{$search}%");
        })->paginate(5);
        // });

        return view('students.index', compact('students', 'search'));
    }

    // Show create form
    // public function create()
    // {
    //     return view('students.create');
    // }
    public function create()
{
    return view('students.form'); // no $student passed → create mode
}

public function edit(Student $student)
{
    return view('students.form', compact('student')); // $student passed → edit mode
}


    // Store student record
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'age'     => 'required|integer',
            'class'   => 'required|string|max:100',
            'contact' => 'nullable|string|max:20',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    // Show edit form
    // public function edit(Student $student)
    // {
    //     return view('students.edit', compact('student'));
    // }

    // Update student
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'age'     => 'required|integer',
            'class'   => 'required|string|max:100',
            'contact' => 'required|string|max:20',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}

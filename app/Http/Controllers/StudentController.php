<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display the student listing page.
    // Student records will be loaded using Fetch API.
    public function index()
    {
        return view('student.list');
    }

    // Return student records as JSON for AJAX search and pagination.
    public function data(Request $request)
    {
        // Get the search keyword from the request.
        $search = $request->input('search', '');

        // Build the student database query.
        $students = Student::query()
            ->where(function ($query) use ($search) {

                // Search students by name.
                $query->where('name', 'LIKE', "%{$search}%")

                    // Search students by email.
                    ->orWhere('email', 'LIKE', "%{$search}%")

                    // Search students by phone.
                    ->orWhere('phone', 'LIKE', "%{$search}%");
            })

            // Sort students by ID.
            ->orderBy('id')

            // Display five students per page.
            ->paginate(5);

        // Return student records and pagination information as JSON.
        return response()->json([
            'data' => $students->items(),
            'current_page' => $students->currentPage(),
            'last_page' => $students->lastPage(),
            'total' => $students->total(),
            'per_page' => $students->perPage(),
        ]);
    }

    // Display a single student's details.
    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    // Display the create student form.
    public function create()
    {
        return view('student.create');
    }

    // Store a new student in the database.
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $student = Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display the edit student form.
    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    // Update an existing student's information.
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate($this->rules($student));

        $student->update($validated);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete a student from the database.
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Define validation rules for creating and updating students.
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}

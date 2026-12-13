<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display the student listing page.
    // Student records will be loaded separately using Fetch API.
    public function index()
    {
        return view('student.list');
    }

    // Return student records as JSON for Fetch API search and pagination.
    public function data(Request $request)
    {
        // Get the search keyword and requested page.
        $search = trim($request->input('search', ''));
        $currentPage = max(1, (int) $request->input('page', 1));

        // Set the number of students displayed per page.
        $perPage = 5;

        // Create the student database query.
        $query = Student::query();

        // Apply search condition when a search keyword exists.
        if ($search !== '') {
            $query->where(function ($query) use ($search) {

                // Search students by name.
                $query->where('name', 'LIKE', "%{$search}%")

                    // Search students by email.
                    ->orWhere('email', 'LIKE', "%{$search}%")

                    // Search students by phone.
                    ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Get the total number of matching students.
        $totalStudents = $query->count();

        // Calculate the last page.
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Make sure the requested page is within the available range.
        $currentPage = min($currentPage, $lastPage);

        // Retrieve students using server-side pagination.
        $students = $query
            ->orderBy('id')
            ->skip(($currentPage - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return student records and pagination information as JSON.
        return response()->json([
            'students' => $students,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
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

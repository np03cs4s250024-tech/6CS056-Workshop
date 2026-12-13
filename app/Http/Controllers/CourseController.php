<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display courses based on the user's role.
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = $user->role === 'admin'
            ? Course::all()
            : $user->courses;

        return view('course.list', ['courses' => $courses]);
    }

    // Search courses based on the user's role.
    public function search(Request $request)
    {
        $user = $request->user();

        // Admins can search all courses.
        // Normal users can search only their own courses.
        $courses = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // Search courses by name.
        $search = $request->input('search', '');

        $courses = $courses
            ->where('name', 'LIKE', '%' . $search . '%')
            ->get();

        // Return matching courses as JSON.
        return response()->json($courses);
    }

    // Display course creation form.
    public function create()
    {
        return view('course.create');
    }

    // Store a course under the authenticated user.
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()
            ->courses()
            ->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Display a course if the user has permission.
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    // Display the edit form if the user has permission.
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    // Update a course if the user has permission.
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete a course if the user has permission.
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Validation rules for courses.
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard']),
            ],
            'is_active' => 'boolean',
        ];
    }
}


<x-layouts.app title="Course Details">

    {{-- Page heading --}}
    <h1 class="page-heading">Course Details</h1>

    {{-- Course details card --}}
    <div class="details-container">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <p>
                <span class="details-label">ID:</span>
                <span class="details-value">{{ $course->id }}</span>
            </p>

            <p>
                <span class="details-label">Name:</span>
                <span class="details-value">{{ $course->name }}</span>
            </p>

            <p>
                <span class="details-label">Description:</span>
                <span class="details-value">{{ $course->description }}</span>
            </p>

            <p>
                <span class="details-label">Duration:</span>
                <span class="details-value">{{ $course->duration }} weeks</span>
            </p>

            <p>
                <span class="details-label">Fee:</span>
                <span class="details-value">{{ number_format($course->fee, 2) }}</span>
            </p>

            <p>
                <span class="details-label">Difficulty:</span>
                <span class="details-value">{{ $course->difficulty }}</span>
            </p>

            <p>
                <span class="details-label">Active:</span>
                <span class="details-value">{{ $course->is_active ? 'Yes' : 'No' }}</span>
            </p>

        </div>

        {{-- Action buttons --}}
        <div class="mt-6 flex flex-wrap items-center gap-3">

            <a href="{{ route('courses.edit', $course) }}"
               class="btn-primary">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="btn-secondary">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>


<x-layouts.app title="Student Details">

    {{-- Page heading --}}
    <h1 class="page-heading">Student Details</h1>

    {{-- Student details card --}}
    <div class="details-container">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <p>
                <span class="details-label">ID:</span>
                <span class="details-value">{{ $student->id }}</span>
            </p>

            <p>
                <span class="details-label">Name:</span>
                <span class="details-value">{{ $student->name }}</span>
            </p>

            <p>
                <span class="details-label">Email:</span>
                <span class="details-value">{{ $student->email }}</span>
            </p>

            <p>
                <span class="details-label">Phone:</span>
                <span class="details-value">{{ $student->phone }}</span>
            </p>

            <p>
                <span class="details-label">Address:</span>
                <span class="details-value">{{ $student->address }}</span>
            </p>

            <p>
                <span class="details-label">Date of Birth:</span>
                <span class="details-value">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </span>
            </p>

            <p>
                <span class="details-label">Age:</span>
                <span class="details-value">
                    {{ $student->age ?? 'Not available' }}
                </span>
            </p>

        </div>

        {{-- Action buttons --}}
        <div class="mt-6 flex flex-wrap items-center gap-3">

            <a href="{{ route('students.edit', $student) }}"
               class="btn-primary">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="btn-secondary">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>

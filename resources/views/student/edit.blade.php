
<x-layouts.app title="Edit Student">

    {{-- Page heading --}}
    <h1 class="page-heading">Edit Student</h1>

    {{-- Student update form --}}
    <form action="{{ route('students.update', $student) }}"
          method="POST"
          class="form-container">

        @csrf
        @method('PUT')

        {{-- Existing student form fields --}}
        <x-students.form :student="$student" />

        {{-- Form buttons --}}
        <div class="mt-6 flex items-center gap-3">

            <button type="submit" class="btn-primary">
                Update Student
            </button>

            <a href="{{ route('students.show', $student) }}"
               class="btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</x-layouts.app>

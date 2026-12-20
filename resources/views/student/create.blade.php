
<x-layouts.app title="Create Student">

    {{-- Page heading --}}
    <h1 class="page-heading">Create Student</h1>

    {{-- Student creation form --}}
    <form action="{{ route('students.store') }}"
          method="POST"
          class="form-container">

        @csrf

        {{-- Student form fields --}}
        <x-students.form :student="new \App\Models\Student()" />

        {{-- Form buttons --}}
        <div class="mt-6 flex items-center gap-3">

            {{-- Submit button --}}
            <button type="submit" class="btn-primary">
                Create Student
            </button>

            {{-- Cancel button --}}
            <a href="{{ route('students.index') }}"
               class="btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</x-layouts.app>

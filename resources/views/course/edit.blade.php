
<x-layouts.app title="Edit Course">

    {{-- Page heading --}}
    <h1 class="page-heading">Edit Course</h1>

    {{-- Course update form --}}
    <form action="{{ route('courses.update', $course) }}"
          method="POST"
          class="form-container">

        @csrf
        @method('PUT')

        {{-- Existing course form fields --}}
        @include('course._form')

        {{-- Form buttons --}}
        <div class="mt-6 flex items-center gap-3">

            <button type="submit" class="btn-primary">
                Update Course
            </button>

            <a href="{{ route('courses.show', $course) }}"
               class="btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</x-layouts.app>

<h1 class="page-heading">Create Course</h1>

<form action="{{ route('courses.store') }}"
      method="POST"
      class="form-container">

    @csrf

    @include('course._form')

    <div class="mt-6 flex items-center gap-3">
        <button type="submit" class="btn-primary">
            Create Course
        </button>

        <a href="{{ route('courses.index') }}" class="btn-secondary">
            Cancel
        </a>
    </div>
</form>
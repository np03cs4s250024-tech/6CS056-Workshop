
<x-layouts.app title="Courses">

    {{-- Page heading --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="page-heading mb-0">Courses</h1>

        <a href="{{ route('courses.create') }}" class="btn-primary">
            + Create Course
        </a>
    </div>

    {{-- Course Search --}}
    <div class="search-group">

        <label for="course-search" class="search-label">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            class="search-input"
            placeholder="Search by course name..."
        >

    </div>

    {{-- Courses Table --}}
    <div class="table-container">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">

                @forelse($courses as $course)

                    <tr>
                        <td>{{ $course->id }}</td>

                        <td>{{ $course->name }}</td>

                        <td>{{ $course->duration }} weeks</td>

                        <td>{{ number_format($course->fee, 2) }}</td>

                        <td>{{ $course->difficulty }}</td>

                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                        <td>
                            <a href="{{ route('courses.show', $course) }}"
                               class="action-link">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="action-link">
                                Edit
                            </a>

                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Course Search JavaScript --}}
    <script>

        const searchInput = document.querySelector('#course-search');

        const courseResults = document.querySelector('#course-results');

        let searchTimeout;

        let courseController = null;


        // Search courses using Fetch API
        async function searchCourses(search) {

            // Abort previous request
            if (courseController) {
                courseController.abort();
            }

            // Create new AbortController
            const controller = new AbortController();

            courseController = controller;

            // Build search URL
            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params}`;

            try {

                // Send Fetch request
                const response = await fetch(url, {

                    signal: controller.signal,

                    headers: {
                        'Accept': 'application/json'
                    }

                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to search courses');
                }

                // Convert response to JSON
                const courses = await response.json();

                // Prevent an older response from updating the table
                if (courseController !== controller) {
                    return;
                }

                // Check whether courses exist
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;

                    return;
                }

                // Update course table
                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;

            }
        }


        // Debounced search input
        searchInput.addEventListener('input', function () {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Start a new timeout
            searchTimeout = setTimeout(() => {

                searchCourses(this.value);

            }, 300);

        });


        // Build course table rows
        function buildTableRow(course) {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            return `
                <tr>

                    <td>${course.id}</td>

                    <td>${escapeHTML(course.name)}</td>

                    <td>${escapeHTML(course.duration)} weeks</td>

                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>

                    <td>${escapeHTML(course.difficulty)}</td>

                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>

                        <a href="/courses/${course.id}"
                           class="action-link">
                            View
                        </a>

                        <a href="/courses/${course.id}/edit"
                           class="action-link">
                            Edit
                        </a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >

                            <input
                                type="hidden"
                                name="_token"
                                value="${csrfToken}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button type="submit" class="btn-danger">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>
            `;
        }


        // Escape course text before inserting into HTML
        function escapeHTML(value) {

            const element = document.createElement('div');

            element.textContent = value ?? '';

            return element.innerHTML;
        }

    </script>

</x-layouts.app>

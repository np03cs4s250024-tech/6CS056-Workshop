
<x-layouts.app title="Students">
    <h1>Students</h1>

    {{-- Link to create a new student --}}
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    {{-- Search input for filtering students --}}
    <div style="margin: 20px 0;">
        <input
            type="text"
            id="student-search"
            placeholder="Search students by name, email or phone..."
            style="padding: 10px; width: 100%; max-width: 400px;"
        >
    </div>

    {{-- Student table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        {{-- JavaScript will insert student records here --}}
        <tbody id="student-results">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    {{-- Pagination controls --}}
    <div style="margin-top: 20px;">
        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info">Page 1</span>

        <button type="button" id="next-page" disabled>
            Next
        </button>
    </div>

    {{-- Display total student count --}}
    <p id="student-count"></p>

    {{-- Display errors --}}
    <p id="student-error" style="color: red;"></p>

    <script>
        // Get references to HTML elements.
        const searchInput = document.getElementById('student-search');
        const studentResults = document.getElementById('student-results');
        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');
        const studentCount = document.getElementById('student-count');
        const errorMessage = document.getElementById('student-error');

        // Store the current pagination page.
        let currentPage = 1;

        // Store the last available page.
        let lastPage = 1;

        // Store the debounce timeout.
        let searchTimeout;

        // Store the current AbortController.
        let controller = null;

        // Base URL for student routes.
        const studentBaseUrl = @json(url('/students'));

        // Escape HTML to prevent unsafe content from being inserted.
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        // Create a table row for each student.
        function buildStudentRow(student) {
            const id = Number(student.id);

            return `
                <tr>
                    <td>${id}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>
                    <td>
                        <a href="${studentBaseUrl}/${id}">View</a>

                        <a href="${studentBaseUrl}/${id}/edit">Edit</a>

                        <form action="${studentBaseUrl}/${id}"
                              method="POST"
                              style="display: inline;">

                            <input type="hidden"
                                   name="_token"
                                   value="${escapeHTML(
                                       document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                                   )}">

                            <input type="hidden"
                                   name="_method"
                                   value="DELETE">

                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this student?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Fetch student records from the server.
        async function loadStudents(page = 1) {

            // Cancel the previous request if it is still running.
            if (controller) {
                controller.abort();
            }

            // Create a new AbortController.
            controller = new AbortController();

            // Get the search keyword.
            const search = searchInput.value.trim();

            // Prepare the search and pagination parameters.
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            // Display loading information.
            studentResults.innerHTML = `
                <tr>
                    <td colspan="5">Loading students...</td>
                </tr>
            `;

            errorMessage.textContent = '';

            try {
                // Send a Fetch API request to the server.
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                // Check whether the server returned a successful response.
                if (!response.ok) {
                    throw new Error('Unable to load students. Server returned an error.');
                }

                // Convert the response into JSON.
                const result = await response.json();

                // Update pagination information.
                currentPage = result.current_page;
                lastPage = result.last_page;

                // Display the student records.
                if (result.data.length > 0) {
                    studentResults.innerHTML = result.data
                        .map(buildStudentRow)
                        .join('');
                } else {
                    studentResults.innerHTML = `
                        <tr>
                            <td colspan="5">No students found.</td>
                        </tr>
                    `;
                }

                // Update pagination information.
                pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

                // Enable or disable pagination buttons.
                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;

                // Display the total number of matching students.
                studentCount.textContent = `Total students: ${result.total}`;

            } catch (error) {

                // Ignore requests cancelled by AbortController.
                if (error.name === 'AbortError') {
                    return;
                }

                // Display an error message.
                console.error('Student loading error:', error);

                studentResults.innerHTML = `
                    <tr>
                        <td colspan="5">Unable to load students.</td>
                    </tr>
                `;

                errorMessage.textContent =
                    'Something went wrong while loading students. Please try again.';
            }
        }

        // Implement debouncing for the search input.
        searchInput.addEventListener('input', function () {

            // Clear the previous timeout.
            clearTimeout(searchTimeout);

            // Reset pagination when a new search is entered.
            currentPage = 1;

            // Wait 300 milliseconds after the user stops typing.
            searchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

        // Load the previous page.
        previousButton.addEventListener('click', function () {
            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }
        });

        // Load the next page.
        nextButton.addEventListener('click', function () {
            if (currentPage < lastPage) {
                loadStudents(currentPage + 1);
            }
        });

        // Load the first page when the page opens.
        loadStudents(1);
    </script>
</x-layouts.app>

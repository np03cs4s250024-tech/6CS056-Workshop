
<x-layouts.app title="Students">

    {{-- Page heading and Create Student button --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">

        <h1 class="page-heading mb-0">Students</h1>

        <a href="{{ route('students.create') }}" class="btn-primary">
            + Create Student
        </a>

    </div>

    {{-- Search input --}}
    <div class="search-group">

        <label for="student-search" class="search-label">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            class="search-input"
            placeholder="Search students..."
        >

    </div>

    {{-- Student table --}}
    <div class="table-container">

        <table class="data-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            {{-- JavaScript loads student records --}}
            <tbody id="student-table-body">

                <tr>
                    <td colspan="5">Loading students...</td>
                </tr>

            </tbody>

        </table>

    </div>

    {{-- Pagination controls --}}
    <div id="student-pagination" class="pagination-container">

        <button
            type="button"
            id="student-previous"
            class="pagination-button"
            disabled
        >
            Previous
        </button>

        <span id="student-page" class="pagination-info">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            class="pagination-button"
            disabled
        >
            Next
        </button>

    </div>

    {{-- Display error messages --}}
    <p id="student-error" class="error-message"></p>


    <script>

        // Get references to HTML elements.
        const searchInput = document.querySelector("#student-search");
        const studentTableBody = document.querySelector("#student-table-body");
        const errorMessage = document.querySelector("#student-error");

        // Store the current and last available student pages.
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // Store the current AbortController.
        let studentController = null;

        // Store the search debounce timeout.
        let studentSearchTimeout;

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

        // Create a table row for a student.
        function buildStudentRow(student) {
            const id = Number(student.id);

            return `
                <tr>
                    <td>${id}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>

                    <td>
                        <a href="${studentBaseUrl}/${id}"
                           class="action-link">View</a>

                        <a href="${studentBaseUrl}/${id}/edit"
                           class="action-link">Edit</a>

                        <form action="${studentBaseUrl}/${id}"
                              method="POST"
                              class="inline-form"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input
                                type="hidden"
                                name="_token"
                                value="${escapeHTML(
                                    document.querySelector(
                                        'meta[name="csrf-token"]'
                                    )?.getAttribute('content') || ''
                                )}"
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

        // Render student records inside the table.
        function renderStudents(data) {
            let studentTableRows = '';

            // Display a message if no students are found.
            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            // Create a table row for every student.
            data.students.forEach(student => {
                studentTableRows += buildStudentRow(student);
            });

            return studentTableRows;
        }

        // Update the Previous and Next pagination controls.
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {
            const previousButton =
                document.querySelector("#student-previous");

            const nextButton =
                document.querySelector("#student-next");

            const pageLabel =
                document.querySelector("#student-page");

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page.
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Fetch student records from Laravel.
        async function loadStudents(page = 1) {

            // Cancel the previous request if it is still running.
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController.
            const requestController = new AbortController();
            studentController = requestController;

            // Get the current search value.
            const search = searchInput.value.trim();

            // Build the URL containing search and page parameters.
            const params = new URLSearchParams();

            if (search !== '') {
                params.append('search', search);
            }

            params.append('page', page);

            const url = `{{ route('students.data') }}?${params.toString()}`;

            // Display loading information.
            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5">Loading students...</td>
                </tr>
            `;

            errorMessage.textContent = '';

            try {

                // Send the Fetch API request.
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: requestController.signal
                });

                // Check whether the response was successful.
                if (!response.ok) {
                    throw new Error('Unable to load student records.');
                }

                // Convert the response into JSON.
                const data = await response.json();

                // Ignore responses from older requests.
                if (studentController !== requestController) {
                    return;
                }

                // Update pagination state variables.
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Render student records in the table.
                studentTableBody.innerHTML = renderStudents(data);

                // Update pagination controls.
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore requests cancelled by AbortController.
                if (error.name === 'AbortError') {
                    return;
                }

                // Display genuine request errors.
                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5">Unable to load students.</td>
                    </tr>
                `;

                errorMessage.textContent =
                    'Something went wrong while loading students. Please try again.';
            }
        }

        // Wait until the HTML document has loaded.
        document.addEventListener("DOMContentLoaded", function () {

            // Load the first page of students.
            loadStudents(1);

            // Implement debounced student search.
            searchInput.addEventListener("input", function () {

                // Cancel the previous timeout.
                clearTimeout(studentSearchTimeout);

                // Reset pagination to the first page.
                currentStudentPage = 1;

                // Wait 300 milliseconds before sending the request.
                studentSearchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 300);
            });

            // Handle the Next button.
            document
                .querySelector("#student-next")
                .addEventListener("click", function () {

                    // Make sure the current page is not the last page.
                    if (currentStudentPage < lastStudentPage) {
                        loadStudents(currentStudentPage + 1);
                    }
                });

            // Handle the Previous button.
            document
                .querySelector("#student-previous")
                .addEventListener("click", function () {

                    // Make sure the current page is not the first page.
                    if (currentStudentPage > 1) {
                        loadStudents(currentStudentPage - 1);
                    }
                });
        });

    </script>

</x-layouts.app>

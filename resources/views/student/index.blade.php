
<x-layout title="Student List">
    <h1>Students</h1>

    @if (session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <a href="{{ route('students.create') }}">Create New Student</a>

    <div style="margin: 20px 0;">
        <input
            type="text"
            id="student-search"
            placeholder="Search by name, email or phone..."
            style="padding: 8px; width: 300px;"
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Age</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="7">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <button type="button" id="previous-page" disabled>
            Previous
        </button>

        <span id="page-info" style="margin: 0 10px;">
            Page 1 of 1
        </span>

        <button type="button" id="next-page" disabled>
            Next
        </button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let searchTimeout = null;
        let studentController = null;

        const searchInput = document.getElementById('student-search');
        const tableBody = document.getElementById('student-table-body');
        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        // Escape HTML to safely display student information.
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        // Load students from the server.
        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = searchInput.value.trim();

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            tableBody.innerHTML = `
                <tr><td colspan="7">Loading students...</td></tr>
            `;

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params.toString()}`,
                    {
                        signal: studentController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                displayStudents(data.students);
                updatePagination();

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7">Error loading students. Please try again.</td>
                    </tr>
                `;

                console.error(error);
            }
        }

        // Display student records in the table.
        function displayStudents(students) {
            if (students.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7">No student records available.</td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = students.map(student => `
                <tr>
                    <td>${escapeHTML(student.id)}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>
                    <td>${escapeHTML(student.address)}</td>
                    <td>${escapeHTML(student.age)}</td>
                    <td>
                        <a href="/students/${encodeURIComponent(student.id)}">
                            Details
                        </a>

                        |

                        <a href="/students/${encodeURIComponent(student.id)}/edit">
                            Edit
                        </a>

                        |

                        <form
                            action="/students/${encodeURIComponent(student.id)}"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this student?')"
                        >
                            <input
                                type="hidden"
                                name="_token"
                                value="{{ csrf_token() }}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        // Update pagination buttons and page information.
        function updatePagination() {
            pageInfo.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;
            nextButton.disabled = currentStudentPage >= lastStudentPage;
        }

        // Previous page.
        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Next page.
        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Debounced search.
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

        // Load the first page when the page opens.
        loadStudents(1);
    </script>
</x-layout>

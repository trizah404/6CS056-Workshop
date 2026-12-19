<x-layouts.app title="Students">
    <div class="mb-5 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-900 md:text-2xl">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Search and manage enrolled student records.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white whitespace-nowrap hover:bg-blue-700">
            Create Student
        </a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..."
               class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none md:max-w-sm">
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-between gap-3">
        <button type="button" id="student-previous"
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Previous
        </button>
        <span id="student-page" class="text-sm text-gray-500">Page 1</span>
        <button type="button" id="student-next"
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>
    </div>

    <script>
        const studentsUrl = "{{ route('students.data') }}";
        const tableBody = document.querySelector('#student-table-body');
        const searchBox = document.querySelector('#student-search');

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let searchTimeout;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function loadStudents(page = 1) {
            // Cancel the previous request, start a new one
            if (studentController) studentController.abort();
            studentController = new AbortController();

            const params = new URLSearchParams({
                search: searchBox.value,
                page: page
            });

            try {
                const response = await fetch(`${studentsUrl}?${params}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Server responded with ' + response.status);
                }

                const data = await response.json();

                tableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return; // cancelled on purpose
                console.error(error);
                tableBody.innerHTML =
                    '<tr class="border-t border-gray-100"><td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">Something went wrong. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr class="border-t border-gray-100"><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td></tr>';
            }

            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            let rows = '';
            data.students.forEach(student => {
                rows += `
                    <tr class="border-t border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">${student.id}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="/students/${student.id}" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/students/${student.id}/edit" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                            <form action="/students/${student.id}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });
            return rows;
        }

        function updateStudentPagination(current, last) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = current === 1;
            nextButton.disabled = current === last;
            pageLabel.textContent = `Page ${current} of ${last}`;
        }

        // First page is also loaded with Fetch
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search: always restarts from page 1
        searchBox.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>

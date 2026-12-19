<x-layouts.app title="Courses">
    <div class="mb-5 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-900 md:text-2xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage the course catalogue.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white whitespace-nowrap hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..."
               class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none md:max-w-sm">
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Duration</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Fee</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Difficulty</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Active</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold tracking-wide text-gray-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-t border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('courses.show', $course) }}" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-gray-100">
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const searchUrl = "{{ route('courses.search') }}";

        let searchTimeout;
        let searchController = null;

        async function searchCourses(search) {
            // Cancel the previous request (if still running)
            if (searchController) searchController.abort();
            searchController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`${searchUrl}?${params}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: searchController.signal
                });

                if (!response.ok) {
                    throw new Error('Server responded with ' + response.status);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr class="border-t border-gray-100"><td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') return; // cancelled on purpose
                console.error(error);
                courseResults.innerHTML =
                    '<tr class="border-t border-gray-100"><td colspan="7" class="px-4 py-6 text-center text-sm text-red-600">Something went wrong. Please try again.</td></tr>';
            }
        }

        // Debounce: wait 300ms after the last keystroke
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function buildTableRow(course) {
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            return `
                <tr class="border-t border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">${course.id}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <a href="/courses/${course.id}" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="/courses/${course.id}/edit" class="mr-3 text-sm font-medium text-blue-600 hover:text-blue-800">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>

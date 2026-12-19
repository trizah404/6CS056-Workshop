<x-layouts.app title="Student Details">
    <h1 class="mb-5 text-xl font-semibold text-gray-900 md:text-2xl">Student Details</h1>

    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm md:p-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="mt-0.5 text-sm font-medium text-gray-900">{{ $student->id }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="mt-0.5 text-sm font-medium text-gray-900">{{ $student->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="mt-0.5 text-sm font-medium text-gray-900">{{ $student->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="mt-0.5 text-sm font-medium text-gray-900">{{ $student->phone }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Address</p>
                <p class="mt-0.5 text-sm font-medium text-gray-900">{{ $student->address }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="mt-0.5 text-sm font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Age</p>
                <p class="mt-0.5 text-sm font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</p>
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Edit Student</a>
            <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Back to Students</a>
        </div>
    </div>
</x-layouts.app>

<x-layouts.app title="Edit Student">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm md:p-6">
        <h1 class="mb-5 text-xl font-semibold text-gray-900 md:text-2xl">Edit Student</h1>

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            <x-students.form :student="$student" />
            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>

<x-layouts.app title="Create Course">
    <h1 class="mb-1 text-2xl font-bold">Create Course</h1>
    <p class="mb-6 text-sm text-gray-500">Fill in the details of the new course.</p>
    <div class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            <x-courses.form :course="new \App\Models\Course(['is_active' => true])" />
            <div class="mt-2 flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Create Course</button>
                <a href="{{ route('courses.index') }}" class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.app>

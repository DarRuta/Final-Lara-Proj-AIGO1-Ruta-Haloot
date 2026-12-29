<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Member Details</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-md p-6">
                @foreach (['student_id' => 'Student ID', 'full_name' => 'Full Name', 'email' => 'Email', 'course' => 'Course', 'year_level' => 'Year Level', 'position' => 'Position', 'status' => 'Status'] as $field => $label)
                    <p class="mb-2"><strong>{{ $label }}:</strong> {{ $member->$field }}</p>
                @endforeach

                <div class="mt-4">
                    <a href="{{ route('members.edit', $member) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Edit</a>
                    <a href="{{ route('members.index') }}" class="ml-2 text-gray-600">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
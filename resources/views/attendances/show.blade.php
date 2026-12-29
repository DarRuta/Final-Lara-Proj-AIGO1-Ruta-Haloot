<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Attendance Details</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-md p-6">
                <p class="mb-2"><strong>Member:</strong> {{ $attendance->member->full_name }} ({{ $attendance->member->student_id }})</p>
                <p class="mb-2"><strong>Event:</strong> {{ $attendance->event_name }}</p>
                <p class="mb-2"><strong>Date:</strong> {{ $attendance->event_date->format('F j, Y') }}</p>
                <p class="mb-2">
                    <strong>Status:</strong>
                    <span class="px-2 py-1 rounded-full text-sm {{ $attendance->status === 'Present' ? 'bg-green-100 text-green-700' : ($attendance->status === 'Absent' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                        {{ $attendance->status }}
                    </span>
                </p>
                <p class="mb-2"><strong>Remarks:</strong> {{ $attendance->remarks ?: 'No remarks' }}</p>

                <div class="mt-4">
                    <a href="{{ route('attendances.edit', $attendance) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Edit</a>
                    <a href="{{ route('attendances.index') }}" class="ml-2 text-gray-600">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

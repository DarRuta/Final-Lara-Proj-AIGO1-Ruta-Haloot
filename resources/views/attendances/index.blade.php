<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Attendance</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between mb-4">
                <form method="GET" action="{{ route('attendances.index') }}" class="flex gap-2">
                    <input type="text" name="q" id="search" value="{{ $search }}" placeholder="Search..." class="rounded-lg border-gray-300">
                    <select name="status" id="statusFilter" class="rounded-lg border-gray-300">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Search</button>
                </form>

                <a href="{{ route('attendances.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Add Attendance</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-xl shadow-md overflow-hidden">
                    <thead class="bg-indigo-600 text-white">
                        <tr>
                            @foreach (['Member', 'Event', 'Date', 'Status', 'Actions'] as $heading)
                                <th class="px-4 py-3 text-left">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $attendance)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $attendance->member->full_name }}</td>
                                <td class="px-4 py-2">{{ $attendance->event_name }}</td>
                                <td class="px-4 py-2">{{ $attendance->event_date->format('M j, Y') }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 rounded-full text-sm {{ $attendance->status === 'Present' ? 'bg-green-100 text-green-700' : ($attendance->status === 'Absent' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                        {{ $attendance->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap">
                                    <a href="{{ route('attendances.show', $attendance) }}" class="text-indigo-600">View</a>
                                    <a href="{{ route('attendances.edit', $attendance) }}" class="text-indigo-600 mx-2">Edit</a>
                                    @can('delete-records')
                                        <button type="button" data-action="{{ route('attendances.destroy', $attendance) }}" class="delete-btn bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg">Delete</button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center">No attendance records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $attendances->links() }}</div>
        </div>
    </div>
</x-app-layout>

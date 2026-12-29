<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Members</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between mb-4">
                <form method="GET" action="{{ route('members.index') }}">
                    <input type="text" name="q" id="search" value="{{ $search }}" placeholder="Search..." class="rounded-lg border-gray-300">
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Search</button>
                </form>

                <a href="{{ route('members.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Add Member</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-xl shadow-md overflow-hidden">
                    <thead class="bg-indigo-600 text-white">
                        <tr>
                            @foreach (['Student ID', 'Name', 'Email', 'Course', 'Year', 'Position', 'Status', 'Actions'] as $heading)
                                <th class="px-4 py-3 text-left">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $member->student_id }}</td>
                                <td class="px-4 py-2">{{ $member->full_name }}</td>
                                <td class="px-4 py-2">{{ $member->email }}</td>
                                <td class="px-4 py-2">{{ $member->course }}</td>
                                <td class="px-4 py-2">{{ $member->year_level }}</td>
                                <td class="px-4 py-2">{{ $member->position }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 rounded-full text-sm {{ $member->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $member->status }}</span>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap">
                                    <a href="{{ route('members.show', $member) }}" class="text-indigo-600">View</a>
                                    <a href="{{ route('members.edit', $member) }}" class="text-indigo-600 mx-2">Edit</a>
                                    @can('delete-records')
                                        <button type="button" data-action="{{ route('members.destroy', $member) }}" class="delete-btn bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg">Delete</button>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center">No members found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $members->links() }}</div>
        </div>
    </div>

    <div id="deleteModal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <p class="mb-4">Are you sure you want to delete this member?</p>

            <form id="deleteForm" method="POST" class="flex justify-end gap-2">
                @csrf
                @method('DELETE')
                <button type="button" id="cancelDelete" class="px-4 py-2 rounded-lg border">Cancel</button>
                <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Delete</button>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const modal = document.getElementById('deleteModal');

            // Open the popup and remember which member to delete
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', () => {
                    document.getElementById('deleteForm').action = button.dataset.action;
                    modal.classList.replace('hidden', 'flex');
                });
            });

            // Close the popup without deleting
            document.getElementById('cancelDelete').addEventListener('click', () => {
                modal.classList.replace('flex', 'hidden');
            });

            // Live search: submit 400ms after the last keystroke
            const search = document.getElementById('search');
            let timer;

            search.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => search.form.submit(), 400);
            });

            // After the reload, put the cursor back at the end of the text
            if (search.value) {
                search.focus();
                search.setSelectionRange(search.value.length, search.value.length);
            }
        </script>
    @endpush
</x-app-layout>
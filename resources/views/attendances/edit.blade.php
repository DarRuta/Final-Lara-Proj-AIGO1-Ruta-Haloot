<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">Edit Attendance</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('attendances.update', $attendance) }}" class="bg-white rounded-xl shadow-md p-6">
                @method('PUT')
                @include('attendances._form')
            </form>
        </div>
    </div>
</x-app-layout>

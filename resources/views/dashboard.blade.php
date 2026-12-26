<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white p-6 rounded shadow">
                    <p class="text-gray-500 text-sm">System Users</p>
                    <p class="text-3xl font-bold">{{ $totalUsers }}</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <p class="text-gray-500 text-sm">Total Members</p>
                    <p class="text-3xl font-bold">{{ $totalMembers }}</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <p class="text-gray-500 text-sm">Active Members</p>
                    <p class="text-3xl font-bold">{{ $activeMembers }}</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <p class="text-gray-500 text-sm">Total Events</p>
                    <p class="text-3xl font-bold">{{ $totalEvents }}</p>
                </div>
                <div class="bg-white p-6 rounded shadow">
                    <p class="text-gray-500 text-sm">Attendance Records</p>
                    <p class="text-3xl font-bold">{{ $totalAttendance }}</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded shadow mt-6">
                <h3 class="font-semibold mb-4">Attendance per Event</h3>
                <canvas id="attendanceChart" height="100"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            new Chart(document.getElementById('attendanceChart'), {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Attendance records',
                        data: @json($chartData),
                        backgroundColor: '#6366f1'
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        </script>
    @endpush
</x-app-layout>

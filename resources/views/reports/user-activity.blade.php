@extends('layouts.app')

@section('title', 'User Activity Report')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    <h1 class="text-2xl font-bold mb-6">
        📊 User Activity Report (1 Bulan Terakhir)
    </h1>

    {{-- Statistik Khusus 3 Method --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        {{-- CREATE --}}
        <div class="bg-white p-6 rounded-xl shadow text-center">
            <h3 class="text-sm font-semibold text-gray-500 uppercase">
                Create
            </h3>
            <p class="mt-3 text-3xl font-bold text-green-600">
                {{ $actionStats['CREATE'] ?? 0 }}
            </p>
        </div>

        {{-- UPDATE --}}
        <div class="bg-white p-6 rounded-xl shadow text-center">
            <h3 class="text-sm font-semibold text-gray-500 uppercase">
                Update
            </h3>
            <p class="mt-3 text-3xl font-bold text-yellow-500">
                {{ $actionStats['UPDATE'] ?? 0 }}
            </p>
        </div>

        {{-- DELETE --}}
        <div class="bg-white p-6 rounded-xl shadow text-center">
            <h3 class="text-sm font-semibold text-gray-500 uppercase">
                Delete
            </h3>
            <p class="mt-3 text-3xl font-bold text-red-600">
                {{ $actionStats['DELETE'] ?? 0 }}
            </p>
        </div>

    </div>

    {{-- Chart Aktivitas --}}
    <div class="bg-white p-4 rounded-lg shadow mb-6">
        <canvas id="activityChart"
                height="100"></canvas>
    </div>

    {{-- Tabel 10 Aktivitas Terbaru --}}
    <div class="bg-white p-4 rounded-lg shadow">
        <h2 class="text-lg font-semibold mb-4">10 Aktivitas Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">#</th>
                        <th class="px-4 py-2 border">User</th>
                        <th class="px-4 py-2 border">Action</th>
                        <th class="px-4 py-2 border">Reference</th>
                        <th class="px-4 py-2 border">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestActivities as $index => $activity)
                    <tr class="text-center">
                        <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 border">{{ $activity->user->name ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $activity->action }}</td>
                        <td class="px-4 py-2 border">
                            {{ $activity->reference_type }} #{{ $activity->reference_id }}
                        </td>
                        <td class="px-4 py-2 border">
                            {{ $activity->created_at->format('d M Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('activityChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($activitiesPerDate))!!},
    datasets: [{
        label: 'Jumlah Aktivitas',
        data: {!! json_encode(array_values($activitiesPerDate)) !!},
        backgroundColor: 'rgba(59, 130, 246, 0.2)',
        borderColor: 'rgba(59, 130, 246, 1)',
        borderWidth: 2,
        tension: 0.3,
        fill: true
            }]
        },
    options: {
        responsive: true,
            scales: {
            y: {
                beginAtZero: true,
                    ticks: { stepSize: 1 }
            },
            x: {
                ticks: { autoSkip: true, maxTicksLimit: 15 }
            }
        }
    }
    });
</script>

@endsection

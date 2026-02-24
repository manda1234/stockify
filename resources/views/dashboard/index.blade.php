@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6 p-4 md:p-6">

    <!-- Header -->
    <h1 class="text-3xl font-bold text-gray-900">📊 Dashboard</h1>
    <p class="text-gray-600">Ringkasan informasi penting sistem</p>

    <!-- Cards Ringkasan (compact & responsive) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Produk -->
        <div class="bg-white rounded-lg shadow p-4 flex flex-col justify-between hover:shadow-lg transition-shadow duration-200">
            <p class="text-gray-500 text-sm">Total Produk</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
        </div>

        <!-- Transaksi Masuk -->
        <div class="bg-white rounded-lg shadow p-4 flex flex-col justify-between hover:shadow-lg transition-shadow duration-200">
            <p class="text-gray-500 text-sm">Transaksi Masuk (Bulan ini)</p>
            <p class="text-2xl font-bold text-green-600">{{ $incomingTransactions }}</p>
        </div>

        <!-- Transaksi Keluar -->
        <div class="bg-white rounded-lg shadow p-4 flex flex-col justify-between hover:shadow-lg transition-shadow duration-200">
            <p class="text-gray-500 text-sm">Transaksi Keluar (Bulan ini)</p>
            <p class="text-2xl font-bold text-red-600">{{ $outgoingTransactions }}</p>
        </div>

        <!-- Pengguna Terbaru -->
        <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-shadow duration-200">
            <p class="text-gray-500 text-sm">Pengguna Terbaru</p>
            <ul class="mt-2 text-gray-700 max-h-36 overflow-y-auto">
                @forelse($latestUsers as $user)
                    <li class="text-sm truncate">{{ $user->name }} ({{ $user->role }})</li>
                @empty
                    <li class="text-sm text-gray-400">Belum ada pengguna</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Grafik Stok Barang (16:9 rasio & responsif) -->
    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow duration-200">
        <h2 class="text-lg font-bold text-gray-900 mb-4">📦 Grafik Stok Barang</h2>
        <div class="relative w-full" style="padding-top: 56.25%;"> <!-- 16:9 ratio -->
            <canvas id="stockChart" class="absolute top-0 left-0 w-full h-full"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($productNames) !!},
            datasets: [{
                label: 'Stok',
                data: {!! json_encode($productStock) !!},
                backgroundColor: 'rgba(59, 130, 246, 0.7)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true, // tetap 16:9
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                },
                x: {
                    ticks: {
                        autoSkip: false,
                        maxRotation: 45,
                        minRotation: 0
                    }
                }
            }
        }
    });
</script>
@endsection

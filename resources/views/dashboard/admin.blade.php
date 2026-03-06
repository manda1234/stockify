@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-4 md:p-8 space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-gray-100">
            Dashboard Admin
        </h1>
        <p class="text-gray-500 dark:text-gray-400">
            Ringkasan sistem
        </p>
    </div>

    <!-- FILTER BULAN -->
    <form method="GET"
          class="flex gap-3 items-center">
        <input type="month"
               name="month"
               value="{{ request('month', now()->format('Y-m')) }}"
               class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2
                      bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Filter
        </button>
    </form>

    <!-- SUMMARY -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Produk</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalProducts }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Kategori</p>
            <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $totalCategories }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total User</p>
            <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $totalUsers }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Supplier</p>
            <p class="text-3xl font-bold text-red-600 dark:text-red-400">{{ $totalSuppliers }}</p>
        </div>
    </div>

    <!-- GRAFIK & PIE -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-100">
                Grafik Transaksi Bulan {{ $monthName }}
            </h2>
            <div class="h-[350px]">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-100">
                Diagram Stok per Kategori
            </h2>
            <div class="h-[350px]">
                <canvas id="pieChart"></canvas>
            </div>
        </div>

    </div>

    <!-- STOK RENDAH & AKTIVITAS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- PERINGATAN STOK RENDAH -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                    Peringatan Stok Rendah
                </h2>
                <span class="bg-red-500 text-white text-xs px-3 py-1 rounded-full">
                    {{ count($lowStockProducts ?? []) }} Item
                </span>
            </div>

            <div class="space-y-4">
                @forelse($lowStockProducts ?? [] as $product)
                <div
                     class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-gray-100">{{ $product->name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            SKU: {{ $product->sku }} • {{ $product->category->name ?? '-' }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-red-600 dark:text-red-400 font-bold text-lg">
                            {{ $product->current_stock }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Min: {{ $product->minimum_stock }} <!-- ← MINIMUM_STOCK -->
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 dark:text-gray-400 text-sm">
                    Tidak ada stok rendah 🎉
                </p>
                @endforelse
            </div>
        </div>

        <!-- AKTIVITAS TERBARU -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-100">
                Aktivitas Terbaru
            </h2>

            <div class="space-y-5">
                @forelse($recentTransactions ?? [] as $transaction)
                <div
                     class="flex gap-3 items-start border-b border-gray-200 dark:border-gray-700 pb-4 last:border-0 last:pb-0">

                    <div
                         class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 font-semibold">
                        {{ strtoupper(substr($transaction->user->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="flex-1">
                        <p class="font-medium text-gray-900 dark:text-gray-100">
                            {{ $transaction->user->name ?? 'User' }}
                        </p>

                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $transaction->type }} {{ $transaction->product->name ?? '' }}
                        </p>

                        <p class="text-xs text-gray-400 dark:text-gray-500">
                            {{ $transaction->created_at->diffForHumans() }}
                        </p>
                    </div>

                </div>
                @empty
                <p class="text-gray-500 dark:text-gray-400 text-sm">
                    Belum ada aktivitas
                </p>
                @endforelse
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const darkMode = document.documentElement.classList.contains('theme-dark');

    // ================= TRANSAKSI BULANAN =================
    new Chart(document.getElementById('transactionChart'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: @json($incomingData),
                    backgroundColor: '#10B981',
                    borderRadius: 6,
                    barThickness: 16
                },
                {
                    label: 'Barang Keluar',
                    data: @json($outgoingData),
                    backgroundColor: '#F59E0B',
                    borderRadius: 6,
                    barThickness: 16
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: darkMode ? '#E5E7EB' : '#374151',
                        usePointStyle: true,
                        pointStyle: 'rectRounded',
                        padding: 20
                    }
                }
            },
            scales: {
                x: { grid: { display: false, color: darkMode ? '#374151' : '#E5E7EB' } },
                y: {
                    beginAtZero: true,
                    grid: { color: darkMode ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.05)' },
                    ticks: { stepSize: 1, color: darkMode ? '#E5E7EB' : '#374151' }
                }
            }
        }
    });

    // ================= PIE KATEGORI =================
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: @json($pieLabels),
            datasets: [{
                data: @json($pieValues),
                backgroundColor: [
                    '#3B82F6',
                    '#10B981',
                    '#F59E0B',
                    '#EF4444',
                    '#8B5CF6',
                    '#EC4899'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: darkMode ? '#E5E7EB' : '#374151'
                    }
                }
            }
        }
    });
</script>

@endsection

@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-4 md:p-8 space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
            Dashboard Admin
        </h1>
        <p class="text-gray-500">
            Ringkasan sistem
        </p>
    </div>

    <!-- FILTER BULAN -->
    <form method="GET"
          class="flex gap-3 items-center">
        <input type="month"
               name="month"
               value="{{ request('month', now()->format('Y-m')) }}"
               class="border rounded-lg px-3 py-2">

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Filter
        </button>
    </form>

    <!-- SUMMARY -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Produk</p>
            <p class="text-3xl font-bold">{{ $totalProducts }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Kategori</p>
            <p class="text-3xl font-bold text-blue-600">{{ $totalCategories }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total User</p>
            <p class="text-3xl font-bold text-green-600">{{ $totalUsers }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-gray-500">Total Supplier</p>
            <p class="text-3xl font-bold text-red-600">{{ $totalSuppliers }}</p>
        </div>
    </div>

    <!-- GRAFIK & PIE BERDEKATAN -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- GRAFIK TRANSAKSI BULAN -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold mb-4">
                Grafik Transaksi Bulan {{ $monthName }}
            </h2>
            <div class="h-[350px]">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>

        <!-- PIE CHART -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold mb-4">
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
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">
                    Peringatan Stok Rendah
                </h2>
                <span class="bg-red-500 text-white text-xs px-3 py-1 rounded-full">
                    {{ count($lowStockProducts ?? []) }} Item
                </span>
            </div>

            <div class="space-y-4">

                @forelse($lowStockProducts ?? [] as $product)
                <div class="border rounded-lg p-4 flex justify-between items-center">
                    <div>
                        <p class="font-medium">{{ $product->name }}</p>
                        <p class="text-sm text-gray-500">
                            SKU: {{ $product->sku }} • {{ $product->category->name ?? '-' }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-red-600 font-bold text-lg">
                            {{ $product->current_stock }}
                        </p>
                        <p class="text-xs text-gray-500">
                            Min: {{ $product->min_stock }}
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-sm">
                    Tidak ada stok rendah 🎉
                </p>
                @endforelse

            </div>
        </div>


        <!-- AKTIVITAS TERBARU -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold mb-4">
                Aktivitas Terbaru
            </h2>

            <div class="space-y-5">

                @forelse($recentTransactions ?? [] as $transaction)
                <div class="flex gap-3 items-start border-b pb-4 last:border-0 last:pb-0">

                    <div
                         class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-semibold">
                        {{ strtoupper(substr($transaction->user->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="flex-1">
                        <p class="font-medium">
                            {{ $transaction->user->name ?? 'User' }}
                        </p>

                        <p class="text-sm text-gray-600">
                            {{ $transaction->type }}
                            {{ $transaction->product->name ?? '' }}
                        </p>

                        <p class="text-xs text-gray-400">
                            {{ $transaction->created_at->diffForHumans() }}
                        </p>
                    </div>

                </div>
                @empty
                <p class="text-gray-500 text-sm">
                    Belum ada aktivitas
                </p>
                @endforelse

            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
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
                        usePointStyle: true,
                        pointStyle: 'rectRounded',
                        padding: 20
                    }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { stepSize: 1 }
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
            maintainAspectRatio: false
        }
    });
</script>

@endsection

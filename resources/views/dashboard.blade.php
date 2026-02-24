@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h2 class="text-2xl font-bold mb-6">Dashboard</h2>

<!-- Statistik -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Total Produk</h3>
        <p class="text-2xl font-bold">{{ $totalProducts }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Total Kategori</h3>
        <p class="text-2xl font-bold">{{ $totalCategories }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Total Supplier</h3>
        <p class="text-2xl font-bold">{{ $totalSuppliers }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Total Transaksi</h3>
        <p class="text-2xl font-bold">{{ $totalTransactions }}</p>
    </div>

</div>

<!-- Grafik -->
<div class="bg-white p-6 rounded shadow">
    <h3 class="text-lg font-semibold mb-4">Grafik Stok Masuk & Keluar</h3>
    <canvas id="stockChart"></canvas>
</div>

<script>
    const ctx = document.getElementById('stockChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Stok Masuk',
                    data: {!! json_encode($incomingData) !!},
                    backgroundColor: '#3B82F6'
                },
                {
                    label: 'Stok Keluar',
                    data: {!! json_encode($outgoingData) !!},
                    backgroundColor: '#EF4444'
                }
            ]
        },
        options: {
            responsive: true
        }
    });
</script>

@endsection

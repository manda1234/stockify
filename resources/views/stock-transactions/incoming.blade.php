@extends('layouts.app')

@section('content')
<div class="p-8 bg-gray-50 min-h-screen"
     x-data="{ openModal: false }">

    <h1 class="text-3xl font-bold mb-6">📥 Barang Masuk</h1>

    <!-- Button Tambah Barang Masuk -->
    <div class="mb-4">
        <button @click="openModal = true"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
            Tambah Barang Masuk
        </button>
    </div>

    <!-- Modal Form Barang Masuk -->
    <div x-show="openModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div @click.away="openModal = false"
             class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-96 p-6 relative">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                    Tambah Barang Masuk
                </h2>
                <button @click="openModal = false"
                        class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200">
                    ✕
                </button>
            </div>

            <form action="{{ route('stock-transactions.incoming.store') }}"
                  method="POST">
                @csrf

                <!-- Produk -->
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Produk
                    </label>
                    <select name="product_id"
                            class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Supplier -->
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Supplier
                    </label>
                    <select name="supplier_id"
                            class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Quantity -->
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Jumlah
                    </label>
                    <input type="number"
                           name="quantity"
                           class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>

                <!-- Tanggal -->
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tanggal
                    </label>
                    <input type="date"
                           name="date"
                           class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button"
                            @click="openModal = false"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Card Barang Masuk -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        @foreach ($transactions as $trx)
        <div id="trx-{{ $trx->id }}"
             class="bg-white rounded-xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 p-5 border border-gray-100">

            <!-- Header -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-lg text-gray-800">
                    {{ $trx->product?->name ?? '-' }}
                </h2>

                <span class="status text-sm px-3 py-1 rounded-full
                    {{ $trx->status == 'Pending'
                        ? 'bg-yellow-100 text-yellow-600 font-semibold'
                        : 'bg-green-100 text-green-600 font-semibold' }}">
                    {{ $trx->status }}
                </span>
            </div>

            <!-- Detail -->
            <div class="space-y-2 text-sm text-gray-600">
                <p><span class="font-semibold">Supplier:</span> {{ $trx->supplier?->name ?? '-' }}</p>
                <p><span class="font-semibold">Qty:</span> {{ $trx->quantity }}</p>
                <p><span class="font-semibold">Tanggal:</span> {{ $trx->date }}</p>
            </div>

            <!-- Action -->
            <div class="mt-5">
                @if (auth()->check() && auth()->user()->role === 'Staff Gudang' && $trx->status === 'Pending')
                <button class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg confirm-btn transition"
                        data-id="{{ $trx->id }}">
                    Konfirmasi
                </button>
                @else
                <div class="text-center text-gray-400 text-sm">
                    -
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $transactions->links() }}
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.confirm-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                if (!confirm('Apakah yakin ingin konfirmasi transaksi ini?')) return;

                fetch(`/stock-transactions/incoming/${id}/confirm`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            const card = document.getElementById('trx-' + id);
                            const statusSpan = card.querySelector('.status');
                            statusSpan.innerText = 'Diterima';
                            statusSpan.className = 'status text-sm px-3 py-1 rounded-full bg-green-100 text-green-600 font-semibold';
                            this.remove();
                            alert(data.message);
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Terjadi kesalahan, coba lagi.');
                    });
            });
        });
    });
</script>

@endsection

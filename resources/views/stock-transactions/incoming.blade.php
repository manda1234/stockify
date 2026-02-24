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

            <!-- Header Modal -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Tambah Barang Masuk</h2>
                <button @click="openModal = false"
                        class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('stock-transactions.incoming.store') }}"
                  method="POST">
                @csrf

                <div class="mb-3">
                    <label for="product_id"
                           class="block text-sm font-medium text-gray-700 dark:text-gray-300">Produk</label>
                    <select name="product_id"
                            id="product_id"
                            class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="quantity"
                           class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jumlah</label>
                    <input type="number"
                           name="quantity"
                           id="quantity"
                           class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>

                <div class="mb-3">
                    <label for="date"
                           class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
                    <input type="date"
                           name="date"
                           id="date"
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

    <!-- Table Barang Masuk -->
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full table-auto">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-2">#</th>
                    <th class="px-4 py-2">Produk</th>
                    <th class="px-4 py-2">Supplier</th>
                    <th class="px-4 py-2">Qty</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $trx)
                <tr id="trx-{{ $trx->id }}"
                    class="border-b hover:bg-gray-100">
                    <td class="px-4 py-2">{{ $trx->id }}</td>
                    <td class="px-4 py-2 font-semibold">{{ $trx->product->name }}</td>
                    <td class="px-4 py-2">{{ $trx->product->supplier->name }}</td>
                    <td class="px-4 py-2">{{ $trx->quantity }}</td>
                    <td class="px-4 py-2">{{ $trx->date }}</td>
                    <td class="px-4 py-2 status">
                        <span
                              class="{{ $trx->status == 'Pending' ? 'text-yellow-500 font-bold' : 'text-green-600 font-bold' }}">
                            {{ $trx->status }}
                        </span>
                    </td>
                    <td class="px-4 py-2">
                        @if($trx->status === 'Pending')
                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded confirm-btn transition"
                                data-id="{{ $trx->id }}">
                            Konfirmasi
                        </button>
                        @else
                        <span class="text-gray-500">✓</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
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
                            const row = document.getElementById('trx-' + id);
                            row.querySelector('.status span').innerText = 'Diterima';
                            row.querySelector('.status span').className = 'text-green-600 font-bold';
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

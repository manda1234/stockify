@extends('layouts.app')

@section('title', 'Transaksi Keluar')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen"
     x-data="{ openModal: false }">
    <h1 class="text-2xl font-bold mb-4">Transaksi Keluar</h1>

    <!-- Tombol Tambah Barang Keluar -->
    <div class="mb-4">
        <button @click="openModal = true"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
            Tambah Barang Keluar
        </button>
    </div>

    <!-- Modal Form Barang Keluar -->
    <div x-show="openModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div @click.away="openModal = false"
             class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-96 p-6 relative">

            <!-- Header Modal -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Tambah Barang Keluar</h2>
                <button @click="openModal = false"
                        class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('stock-transactions.outgoing.store') }}"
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

    <!-- Table Barang Keluar -->
    <table class="min-w-full bg-white border rounded-lg">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-2 px-4 border">ID</th>
                <th class="py-2 px-4 border">Produk</th>
                <th class="py-2 px-4 border">Qty</th>
                <th class="py-2 px-4 border">Tanggal</th>
                <th class="py-2 px-4 border">Status</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr class="text-center"
                id="row-{{ $t->id }}">
                <td class="py-2 px-4 border">{{ $t->id }}</td>
                <td class="py-2 px-4 border">{{ $t->product->name }}</td>
                <td class="py-2 px-4 border">{{ $t->quantity }}</td>
                <td class="py-2 px-4 border">{{ $t->date }}</td>
                <td class="py-2 px-4 border">
                    <span id="status-{{ $t->id }}"
                          class="px-2 py-1 rounded {{ $t->status == 'Diterima' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                        {{ $t->status }}
                    </span>
                </td>
                <td class="py-2 px-4 border">
                    @if ($t->status == 'Pending')
                    <button onclick="confirmOutgoing({{ $t->id }})"
                            class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                        Konfirmasi
                    </button>
                    @else
                    <span class="text-gray-500">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6"
                    class="text-center py-4">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>

<script>
    function confirmOutgoing(id) {
        if (!confirm('Yakin ingin mengkonfirmasi barang keluar ini?')) return;

        fetch(`/stock-transactions/outgoing/${id}/confirm`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const statusEl = document.getElementById(`status-${id}`);
                    statusEl.textContent = 'Diterima';
                    statusEl.classList.remove('bg-yellow-200', 'text-yellow-800');
                    statusEl.classList.add('bg-green-200', 'text-green-800');
                    document.querySelector(`#row-${id} button`).remove();
                    alert(data.message);
                } else {
                    alert(data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan');
            });
    }
</script>
@endsection

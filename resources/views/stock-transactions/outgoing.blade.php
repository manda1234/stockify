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

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                    Tambah Barang Keluar
                </h2>
                <button @click="openModal = false"
                        class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200">
                    ✕
                </button>
            </div>

            <form action="{{ route('stock-transactions.outgoing.store') }}"
                  method="POST">
                @csrf

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Produk
                    </label>
                    <select name="product_id"
                            class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Jumlah
                    </label>
                    <input type="number"
                           name="quantity"
                           class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>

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

    <!-- Card Barang Keluar -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        @forelse($transactions as $t)
        <div id="row-{{ $t->id }}"
             class="bg-white rounded-xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 p-5 border border-gray-100">

            <!-- Header -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-lg text-gray-800">
                    {{ $t->product->name }}
                </h2>

                <span id="status-{{ $t->id }}"
                      class="px-3 py-1 text-sm rounded-full
                      {{ $t->status == 'Diterima'
                          ? 'bg-green-100 text-green-700 font-semibold'
                          : 'bg-yellow-100 text-yellow-700 font-semibold' }}">
                    {{ $t->status }}
                </span>
            </div>

            <!-- Detail -->
            <div class="space-y-2 text-sm text-gray-600">
                <p><span class="font-semibold">Qty:</span> {{ $t->quantity }}</p>
                <p><span class="font-semibold">Tanggal:</span> {{ $t->date }}</p>
            </div>

            <!-- Aksi -->
            <div class="mt-5">
                @if ($t->status == 'Pending')
                <button onclick="confirmOutgoing({{ $t->id }})"
                        class="w-full px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                    Konfirmasi
                </button>
                @else
                <div class="text-center text-green-600 font-bold">
                    ✔ Sudah Diterima
                </div>
                @endif
            </div>

        </div>
        @empty
        <div class="col-span-3 text-center py-10 text-gray-500">
            Tidak ada data
        </div>
        @endforelse
    </div>

    <div class="mt-6">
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
                    statusEl.className = 'px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-semibold';

                    const card = document.getElementById(`row-${id}`);
                    const actionDiv = card.querySelector('.mt-5');
                    actionDiv.innerHTML = '<div class="text-center text-green-600 font-bold">✔ Sudah Diterima</div>';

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

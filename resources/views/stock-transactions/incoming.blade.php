@extends('layouts.app')

@section('content')
<div class="p-8 bg-gray-50 min-h-screen"
     x-data="{ openModal: false }">

    <h1 class="text-3xl font-bold mb-6">📥 Barang Masuk</h1>

    <!-- Button Tambah Barang Masuk -->
    @if(auth()->check() && auth()->user()->role == 'Manajer Gudang')
    <div class="mb-4">
        <button @click="openModal = true"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
            Tambah Barang Masuk
        </button>
    </div>
    @endif

    <!-- Modal Form Barang Masuk -->
    <div x-show="openModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div @click.away="openModal = false"
             class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-96 p-6 relative">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Tambah Barang Masuk</h2>
                <button @click="openModal = false"
                        class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200">✕</button>
            </div>

            <form action="{{ route('stock-transactions.incoming.store') }}"
                  method="POST">
                @csrf

                <div class="mb-3">
                    <label class="block text-sm font-medium">Produk</label>
                    <select name="product_id"
                            class="w-full border rounded-lg px-3 py-2 mt-1"
                            required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium">Supplier</label>
                    <select name="supplier_id"
                            class="w-full border rounded-lg px-3 py-2 mt-1"
                            required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers ?? [] as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium">Jumlah</label>
                    <input type="number"
                           name="quantity"
                           class="w-full border rounded-lg px-3 py-2 mt-1"
                           required>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium">Tanggal</label>
                    <input type="date"
                           name="date"
                           class="w-full border rounded-lg px-3 py-2 mt-1"
                           required>
                </div>

                <!-- Field Catatan -->
                <div class="mb-3">
                    <label class="block text-sm font-medium">Catatan</label>
                    <textarea name="notes"
                              class="w-full border rounded-lg px-3 py-2 mt-1"
                              rows="3"
                              placeholder="Masukkan catatan barang masuk"></textarea>
                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button"
                            @click="openModal = false"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Table Barang Masuk -->
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">#</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Produk</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Supplier</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Qty</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Catatan</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach($transactions as $trx)

                <tr id="trx-{{ $trx->id }}"
                    class="hover:bg-gray-50">

                    <td class="px-4 py-2 text-sm text-gray-600">
                        {{ $loop->iteration + ($transactions->currentPage() - 1) * $transactions->perPage() }}
                    </td>

                    <td class="px-4 py-2 text-sm text-gray-700 font-semibold">
                        {{ $trx->product->name }}
                    </td>

                    <td class="px-4 py-2 text-sm text-gray-700">
                        {{ $trx->product->supplier->name }}
                    </td>

                    <td class="px-4 py-2 text-sm text-gray-700">
                        {{ $trx->quantity }}
                    </td>

                    <td class="px-4 py-2 text-sm text-gray-700">
                        {{ $trx->created_at->format('d M Y') }}
                    </td>

                    <td class="px-4 py-2 text-sm text-gray-700">
                        {{ $trx->notes ?? '-' }}
                    </td>

                    <td class="px-4 py-2 text-sm">
                        <span
                              class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $trx->status == 'Pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600' }}">
                            {{ $trx->status }}
                        </span>
                    </td>

                    <td class="px-4 py-2 text-center">
                        @if($trx->status === 'Pending' && auth()->check() && auth()->user()->role === 'Staff Gudang')
                        <form class="confirm-form inline"
                              action="/stock-transactions/incoming/{{ $trx->id }}/confirm"
                              method="POST">
                            @csrf
                            <button
                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded confirm-btn transition">
                                Konfirmasi
                            </button>
                        </form>
                        @else
                        <span class="text-gray-400 text-sm">-</span>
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
    document.querySelectorAll('.confirm-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi?',
                text: 'Barang akan dimasukkan ke stok',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Konfirmasi',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
    })
</script>
@endsection

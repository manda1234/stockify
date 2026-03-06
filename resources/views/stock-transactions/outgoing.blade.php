<<<<<<< HEAD
@extends('layouts.app')

@section('title', 'Transaksi Keluar')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen"
     x-data="{ openModal: false }">

    <h1 class="text-2xl font-bold mb-4">Transaksi Keluar</h1>




    <!-- Tombol Tambah -->
    @if(auth()->check() && auth()->user()->role == 'Manajer Gudang')
    <div class="mb-4">
        <button @click="openModal = true"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
            Tambah Barang Keluar
        </button>
    </div>
    @endif

    <!-- Modal Form Barang Keluar -->
    <div>
        <div x-show="openModal"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="openModal = false"
                 class="bg-white rounded-lg shadow-lg w-96 p-6 relative">

                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Tambah Barang Keluar</h2>
                    <button @click="openModal = false"
                            class="text-gray-500 hover:text-gray-800">✕</button>
                </div>

                <form action="{{ route('stock-transactions.outgoing.store') }}"
                      method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Produk</label>
                        <select name="product_id"
                                class="w-full border rounded px-3 py-2 mt-1"
                                required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Jumlah</label>
                        <input type="number"
                               name="quantity"
                               class="w-full border rounded px-3 py-2 mt-1"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium">Tanggal</label>
                        <input type="date"
                               name="date"
                               class="w-full border rounded px-3 py-2 mt-1"
                               required>
                    </div>

                    <!-- Catatan / Notes -->
                    <div class="mb-3">
                        <label class="block text-sm font-medium">Catatan</label>
                        <textarea name="notes"
                                  class="w-full border rounded px-3 py-2 mt-1"
                                  placeholder="Isi catatan jika perlu"></textarea>
                    </div>

                    <div class="flex justify-end space-x-2 mt-4">
                        <button type="button"
                                @click="openModal = false"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded">
                            Batal
                        </button>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- Tabel Transaksi Keluar -->
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">#</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Produk</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Qty</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Catatan</th> <!-- <- notes -->
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($transactions as $index => $t)

                <tr class="hover:bg-gray-50">

                    <td class="px-4 py-2 text-sm text-gray-600">
                        {{ $index + $transactions->firstItem() }}
                    </td>

                    <td class="px-4 py-2 text-sm text-gray-700">
                        {{ $t->product?->name ?? '-' }}
                    </td>

                    <td class="px-4 py-2 text-sm text-gray-700">
                        {{ $t->quantity }}
                    </td>

                    <td class="px-4 py-2 text-sm text-gray-700">
                        {{ $t->date ? $t->date->format('d M Y') : '-' }}
                    </td>

                    <!-- Catatan -->
                    <td class="px-4 py-2 text-sm text-gray-700">
                        {{ $t->notes ?? '-' }}
                    </td>

                    <td class="px-4 py-2 text-sm">
                        <span
                              class="px-2 py-1 rounded-full text-xs font-medium
                            {{ $t->status == 'Pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600' }}">
                            {{ $t->status }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-center">
                        @if($t->status == 'Pending' && auth()->check() && auth()->user()->role === 'Staff Gudang')
                        <form method="POST"
                              action="{{ route('stock-transactions.outgoing.confirm', $t->id) }}"
                              class="confirm-form inline">
                            @csrf
                            <button type="button"
                                    class="confirm-btn bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded transition">
                                Konfirmasi
                            </button>
                        </form>
                        @else

                        @endif
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7"
                        class="px-4 py-6 text-center text-gray-500">
                        Tidak ada data
                    </td>
                </tr>

                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $transactions->links() }}
    </div>

</div>

<script>
    document.querySelectorAll('.confirm-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            const form = this.closest('form'); // ambil form induknya
            Swal.fire({
                title: 'Konfirmasi Barang Keluar?',
                text: "Stok barang akan dikurangi",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#22c55e', // hijau
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Konfirmasi',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // submit form jika user klik ya
                }
            });
        });
    });
</script>
@endsection
=======
<!-- Updated date display -->\n<!-- Other existing content -->\n<td>{{ $trx->created_at->format('Y-m-d H:i:s') }}</td>\n<!-- Other existing content -->
>>>>>>> b256c442329f91757b89f48a04e904b976704519

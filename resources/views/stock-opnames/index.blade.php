@extends('layouts.app')

@section('title', 'Stock Opnames')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    @if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
    @endif

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Stock Opnames</h1>

        <button onclick="openModal()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
            + Tambah Stock Opname
        </button>
    </div>

    <!-- Table Responsive -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                <!-- Header -->
                <thead class="bg-gray-800 text-white text-xs uppercase sticky top-0">
                    <tr>
                        <th class="px-6 py-3 text-left">No</th>
                        <th class="px-6 py-3 text-left">Produk</th>
                        <th class="px-6 py-3 text-center">Stok Sebelum</th>
                        <th class="px-6 py-3 text-center">Stok Setelah</th>
                        <th class="px-6 py-3 text-center">Selisih</th>
                        <th class="px-6 py-3 text-left">Keterangan</th>
                        <th class="px-6 py-3 text-center">Tanggal</th>
                        <th class="px-6 py-3 text-left">User</th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody class="divide-y divide-gray-200">
                    @forelse($opnames as $opname)
                    <tr class="hover:bg-blue-50 transition duration-150">

                        <!-- Nomor -->
                        <td class="px-6 py-4 text-gray-700">
                            {{ $opnames->firstItem() + $loop->index }}
                        </td>

                        <!-- Produk -->
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ optional($opname->product)->name ?? '-' }}
                        </td>

                        <!-- Stok Sebelum -->
                        <td class="px-6 py-4 text-center">
                            {{ $opname->stock_before }}
                        </td>

                        <!-- Stok Setelah -->
                        <td class="px-6 py-4 text-center">
                            {{ $opname->stock_after }}
                        </td>

                        <!-- Selisih -->
                        <td class="px-6 py-4 text-center font-semibold
                        {{ $opname->difference < 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $opname->difference }}
                        </td>

                        <!-- Keterangan -->
                        <td class="px-6 py-4 text-gray-600">
                            {{ $opname->note ?? '-' }}
                        </td>

                        <!-- Tanggal -->
                        <td class="px-6 py-4 text-center text-gray-700">
                            {{ $opname->date->format('d-m-Y') }}
                        </td>

                        <!-- User -->
                        <td class="px-6 py-4 text-gray-700">
                            {{ optional($opname->user)->name ?? '-' }}
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8"
                            class="text-center py-8 text-gray-500">
                            Belum ada data stock opname
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $opnames->links() }}
    </div>

</div>

<!-- MODAL -->
<div id="modalOpname"
     class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-start justify-center pt-20 z-50">

    <div class="bg-white w-full max-w-lg rounded-lg shadow-lg p-6 relative">

        <button onclick="closeModal()"
                class="absolute top-3 right-3 text-gray-500 text-xl">
            &times;
        </button>

        <h2 class="text-xl font-bold mb-4">Tambah Stock Opname</h2>

        <form action="{{ route('stock-opnames.store') }}"
              method="POST"
              class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm mb-1">Produk</label>
                <select name="product_id"
                        class="w-full border rounded px-3 py-2"
                        required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm mb-1">Stok Setelah</label>
                <input type="number"
                       name="stock_after"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div>
                <label class="block text-sm mb-1">Tanggal</label>
                <input type="date"
                       name="date"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div>
                <label class="block text-sm mb-1">Keterangan</label>
                <textarea name="note"
                          rows="3"
                          class="w-full border rounded px-3 py-2"
                          placeholder="Contoh: Barang rusak, audit, selisih stok"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <button type="button"
                        onclick="closeModal()"
                        class="px-4 py-2 bg-gray-300 rounded">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modalOpname').classList.remove('hidden');
    }
    function closeModal() {
        document.getElementById('modalOpname').classList.add('hidden');
    }
</script>

@endsection

@extends('layouts.app')

@section('title', 'Input Barang Keluar')

@section('content')
<div class="max-w-2xl mx-auto p-6">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-red-600 p-4">
            <h2 class="text-white font-bold text-lg">📤 Form Barang Keluar</h2>
        </div>

        <form action="{{ route('stock-transactions.store-outgoing') }}"
              method="POST"
              class="p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Produk</label>
                <select name="product_id"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 outline-none"
                        required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->name }} (Sisa Stok: {{ $product->current_stock }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Keluar</label>
                    <input type="number"
                           name="quantity"
                           min="1"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="0"
                           required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal</label>
                    <input type="date"
                           name="date"
                           value="{{ date('Y-m-d') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Tujuan / Referensi</label>
                <input type="text"
                       name="reference"
                       class="w-full border rounded-lg px-3 py-2"
                       placeholder="Contoh: Toko Cabang A">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded-lg transition">
                    Ajukan Pengeluaran
                </button>
                <a href="{{ route('stock-transactions.index') }}"
                   class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-center font-bold py-2 rounded-lg transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

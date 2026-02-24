@extends('layouts.app')

@section('title', 'Tambah Transaksi Stok')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-2">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Tambah Transaksi {{ $type }}</h1>
            <p class="text-gray-500">Isi detail transaksi {{ $type }} untuk produk</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('stock-transactions.index') }}"
               class="px-4 py-2 bg-gray-600 text-white rounded-lg shadow hover:bg-gray-700">Kembali</a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6 max-w-xl mx-auto">
        <form method="POST"
              action="{{ $type === 'Masuk' ? route('stock-transactions.incoming.store') : route('stock-transactions.outgoing.store') }}">
            @csrf

            <!-- Produk -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Produk</label>
                <select name="product_id"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                    <option value="">Pilih produk</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}"
                            {{
                            old('product_id')==$product->id ? 'selected' : '' }}>
                        {{ $product->name }} ({{ $product->sku }})
                    </option>
                    @endforeach
                </select>
                @error('product_id')
                <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Quantity -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Jumlah</label>
                <input type="number"
                       name="quantity"
                       min="1"
                       value="{{ old('quantity') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                @error('quantity')
                <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Reference -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Referensi (opsional)</label>
                <input type="text"
                       name="reference"
                       value="{{ old('reference') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300"
                       placeholder="Contoh: PO-1234">
                @error('reference')
                <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Catatan -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Catatan (opsional)</label>
                <textarea name="note"
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300"
                          placeholder="Tambahkan catatan">{{ old('note') }}</textarea>
                @error('note')
                <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Tanggal Transaksi</label>
                <input type="datetime-local"
                       name="date"
                       value="{{ old('date', now()->format('Y-m-d\TH:i')) }}"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                @error('date')
                <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit -->
            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                    Simpan Transaksi
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

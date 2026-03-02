@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div class="flex items-center gap-3">
            <a href="{{ route('products.index') }}"
               class="p-2 bg-white border border-gray-200 rounded-lg text-gray-600 hover:text-blue-600 hover:border-blue-300 transition shadow-sm">
                ←
            </a>
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                    Edit Produk
                </h1>
                <p class="text-sm text-gray-500">
                    Perbarui informasi produk
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <form method="POST"
              action="{{ route('products.update', $product->id) }}"
              enctype="multipart/form-data"
              class="divide-y divide-gray-100">

            @csrf
            @method('PUT')

            {{-- INFORMASI DASAR --}}
            <div class="p-6 sm:p-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Produk
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $product->name) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            SKU
                        </label>
                        <input type="text"
                               name="sku"
                               value="{{ old('sku', $product->sku) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Kategori
                        </label>
                        <select name="category_id"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                            @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                    {{
                                    old('category_id',
                                    $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Supplier
                        </label>
                        <select name="supplier_id"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">
                            @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                    {{
                                    old('supplier_id',
                                    $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea name="description"
                              rows="4"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            {{-- HARGA & STOK --}}
            <div class="p-6 sm:p-8 bg-gray-50/50">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Harga Beli
                        </label>
                        <input type="number"
                               name="purchase_price"
                               value="{{ old('purchase_price', $product->purchase_price) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Harga Jual
                        </label>
                        <input type="number"
                               name="selling_price"
                               value="{{ old('selling_price', $product->selling_price) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Stok Minimum
                        </label>
                        <input type="number"
                               name="minimum_stock"
                               value="{{ old('minimum_stock', $product->minimum_stock) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Stok Saat Ini
                        </label>
                        <div class="px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-gray-600">
                            {{ $product->current_stock }} Unit
                        </div>
                    </div>

                </div>
            </div>

            {{-- ATRIBUT --}}
            <div class="p-6 sm:p-8 space-y-6">
                <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-gray-800">
                        Atribut Tambahan
                    </h3>
                    <button type="button"
                            id="add-attribute"
                            class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                        + Tambah
                    </button>
                </div>

                <div id="attributes-container"
                     class="space-y-4">

                    @php
                    $oldAttributes = old('attributes');
                    $attributesData = $oldAttributes ?? $product->attributes->toArray();
                    @endphp

                    @forelse($attributesData as $index => $attr)
                    <div class="flex flex-col sm:flex-row gap-3 attribute-row">

                        <input type="text"
                               name="attributes[{{ $index }}][name]"
                               value="{{ $attr['name'] ?? '' }}"
                               placeholder="Nama"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500/20">

                        <input type="text"
                               name="attributes[{{ $index }}][value]"
                               value="{{ $attr['value'] ?? '' }}"
                               placeholder="Nilai"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500/20">

                        <button type="button"
                                class="text-red-500 hover:text-red-700 remove-attribute">
                            Hapus
                        </button>
                    </div>
                    @empty
                    <div id="empty-attr"
                         class="text-center text-gray-400 text-sm py-4 border-2 border-dashed rounded-xl">
                        Belum ada atribut tambahan.
                    </div>
                    @endforelse

                </div>
            </div>


            {{-- BUTTON FIXED --}}
            <div class="p-6 sm:p-8 border-t border-gray-100 bg-white">
                <div class="flex flex-col sm:flex-row sm:justify-end gap-4">

                    <a href="{{ route('products.index') }}"
                       class="w-full sm:w-auto px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-center transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition">
                        Simpan Perubahan
                    </button>

                </div>
            </div>

        </form>
    </div>
</div>

{{-- SCRIPT --}}
<script>
    let attributeIndex = document.querySelectorAll('.attribute-row').length;
    const container = document.getElementById('attributes-container');

    document.getElementById('add-attribute').addEventListener('click', function () {

        const empty = document.getElementById('empty-attr');
        if (empty) empty.remove();

        const row = document.createElement('div');
        row.className = "flex flex-col sm:flex-row gap-3 attribute-row";

        row.innerHTML = `
        <input type="text"
               name="attributes[${attributeIndex}][name]"
               placeholder="Nama"
               class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500/20">

        <input type="text"
               name="attributes[${attributeIndex}][value]"
               placeholder="Nilai"
               class="flex-1 px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500/20">

        <button type="button"
                class="text-red-500 hover:text-red-700 remove-attribute">
            Hapus
        </button>
    `;

        container.appendChild(row);
        attributeIndex++;
    });

    container.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-attribute')) {

            e.target.closest('.attribute-row').remove();

            if (document.querySelectorAll('.attribute-row').length === 0) {
                const empty = document.createElement('div');
                empty.id = "empty-attr";
                empty.className = "text-center text-gray-400 text-sm py-4 border-2 border-dashed rounded-xl";
                empty.innerText = "Belum ada atribut tambahan.";
                container.appendChild(empty);
            }
        }
    });
</script>


@endsection

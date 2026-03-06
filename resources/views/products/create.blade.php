@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="px-4 sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="mb-6 sm:mb-8 max-w-3xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
            Tambah Produk Baru
        </h1>
        <p class="text-gray-500 mt-2 text-sm sm:text-base">
            Lengkapi form di bawah untuk menambah produk
        </p>
    </div>

    {{-- CARD FORM --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 
                p-5 sm:p-6 lg:p-8 
                w-full max-w-3xl mx-auto">

        <form action="{{ route('products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">

                {{-- KATEGORI --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Kategori <span class="text-red-600">*</span>
                    </label>
                    <select name="category_id"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                                {{
                                old('category_id')==$category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SUPPLIER --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Supplier <span class="text-red-600">*</span>
                    </label>
                    <select name="supplier_id"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                                {{
                                old('supplier_id')==$supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NAMA --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Nama Produk <span class="text-red-600">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SKU --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        SKU <span class="text-red-600">*</span>
                    </label>
                    <input type="text"
                           name="sku"
                           value="{{ old('sku') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('sku')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- HARGA BELI --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Harga Beli <span class="text-red-600">*</span>
                    </label>
                    <input type="number"
                           name="purchase_price"
                           value="{{ old('purchase_price') }}"
                           step="0.01"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('purchase_price')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- HARGA JUAL --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Harga Jual <span class="text-red-600">*</span>
                    </label>
                    <input type="number"
                           name="selling_price"
                           value="{{ old('selling_price') }}"
                           step="0.01"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('selling_price')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STOK --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Stok Awal <span class="text-red-600">*</span>
                    </label>
                    <input type="number"
                           name="stock"
                           value="{{ old('stock', 0) }}"
                           min="0"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('stock')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STOK MINIMUM --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Stok Minimum <span class="text-red-600">*</span>
                    </label>
                    <input type="number"
                           name="minimum_stock"
                           value="{{ old('minimum_stock', 10) }}"
                           min="0"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('minimum_stock')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STATUS --}}
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">
                        Status Produk
                    </label>
                    <select name="is_active"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="1"
                                {{
                                old('is_active',
                                1)==1
                                ? 'selected'
                                : ''
                                }}>Aktif</option>
                        <option value="0"
                                {{
                                old('is_active')==0
                                ? 'selected'
                                : ''
                                }}>Nonaktif</option>
                    </select>
                </div>

            </div>

            {{-- DESKRIPSI --}}
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Deskripsi
                </label>
                <textarea name="description"
                          rows="4"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>

            {{-- GAMBAR --}}
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Gambar Produk
                </label>

                <div onclick="document.getElementById('image').click()"
                     class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 transition">
                    <input type="file"
                           id="image"
                           name="image"
                           accept="image/*"
                           class="hidden"
                           onchange="document.getElementById('image-name').innerText = this.files[0]?.name || 'Pilih gambar'">

                    <p id="image-name"
                       class="text-gray-500 text-sm">
                        Klik untuk pilih gambar
                    </p>
                </div>

                @error('image')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>


            {{-- ATRIBUT --}}
            <div class="p-6 sm:p-8 space-y-6 border rounded-xl">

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
                    $oldAttributes = old('attributes', []);
                    @endphp

                    @forelse($oldAttributes as $index => $attr)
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

            {{-- BUTTON --}}
            <div class="flex flex-col sm:flex-row gap-4 sm:justify-end pt-4 border-t">

                <a href="{{ route('products.index') }}"
                   class="w-full sm:w-auto px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-center transition">
                    Batal
                </a>

                <button type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition">
                    Simpan Produk
                </button>

            </div>

        </form>
    </div>

</div>

<script>

    let attributeIndex = {{ count(old('attributes', [])) }}

    document.getElementById('add-attribute').addEventListener('click', function () {

        const container = document.getElementById('attributes-container')

        const empty = document.getElementById('empty-attr')
        if (empty) {
            empty.remove()
        }

        const html = `
    <div class="flex flex-col sm:flex-row gap-3 attribute-row">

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

    </div>
    `

        container.insertAdjacentHTML('beforeend', html)

        attributeIndex++

    })

    document.addEventListener('click', function (e) {

        if (e.target.classList.contains('remove-attribute')) {

            const row = e.target.closest('.attribute-row')
            row.remove()

            const container = document.getElementById('attributes-container')

            if (container.children.length === 0) {

                container.innerHTML = `
            <div id="empty-attr"
                 class="text-center text-gray-400 text-sm py-4 border-2 border-dashed rounded-xl">
                 Belum ada atribut tambahan.
            </div>
            `

            }

        }

    })

</script>

@endsection

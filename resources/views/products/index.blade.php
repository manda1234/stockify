@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100">
                Produk
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2">
                Kelola semua produk di sini
            </p>
        </div>

        @auth
        @if (auth()->user()->isAdmin() || auth()->user()->isManajerGudang())
        <a href="{{ route('products.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            + Tambah Produk
        </a>
        @endif
        @endauth
    </div>
</div>

<!-- Filter -->
<div class="mb-6">
    <form method="GET"
          action="{{ route('products.index') }}"
          class="flex flex-wrap gap-4">
        <select name="category_id"
                class="px-4 py-2 border border-gray-300 dark:border-gray-600
                       bg-white dark:bg-gray-800
                       text-gray-900 dark:text-gray-200
                       rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                    {{
                    request('category_id')==$category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
            @endforeach
        </select>

        <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Filter
        </button>
    </form>
</div>

<div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3">Produk</th>
                    <th class="px-6 py-3">SKU</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3">Stok</th>
                    <th class="px-6 py-3">Harga Jual</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr class="border-b border-gray-200 dark:border-gray-700
                           hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">
                        <a href="{{ route('products.show', $product->id) }}"
                           class="text-blue-600 dark:text-blue-400 hover:underline">
                            {{ $product->name }}
                        </a>
                    </td>

                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-mono
                                     bg-gray-100 dark:bg-gray-700
                                     text-gray-800 dark:text-gray-200
                                     rounded">
                            {{ $product->sku }}
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        {{ $product->category->name ?? '-' }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <span>{{ $product->current_stock }}</span>

                            @if ($product->current_stock <= $product->minimum_stock)
                                <span class="px-2 py-1 text-xs font-semibold
                                         text-red-800 bg-red-100
                                         dark:text-red-300 dark:bg-red-900
                                         rounded">
                                    Menipis
                                </span>
                                @endif
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                    </td>

                    <!-- AKSI -->
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-4">

                            <!-- Lihat -->
                            <a href="{{ route('products.show', $product->id) }}"
                               class="text-blue-600 dark:text-blue-400 hover:scale-110 transition"
                               title="Lihat">
                                👁
                            </a>

                            @auth
                            @if (auth()->user()->isAdmin() || auth()->user()->isManajerGudang())
                            <!-- Edit -->
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="text-yellow-600 dark:text-yellow-400 hover:scale-110 transition"
                               title="Edit">
                                ✏
                            </a>
                            @endif

                            @if (auth()->user()->isAdmin())
                            <!-- Hapus -->
                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  class="form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="btn-delete text-red-600 dark:text-red-400 hover:scale-110 transition"
                                        title="Hapus">
                                    🗑
                                </button>
                            </form>
                            @endif
                            @endauth

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6"
                        class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                        Tidak ada produk
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        {{ $products->links('pagination::tailwind') }}
    </div>
    @endif
</div>

<!-- SWEET ALERT DELETE -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const deleteButtons = document.querySelectorAll(".btn-delete");

        deleteButtons.forEach(button => {
            button.addEventListener("click", function () {

                const form = this.closest("form");

                Swal.fire({
                    title: "Yakin ingin menghapus?",
                    text: "Data produk akan dihapus permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc2626",
                    cancelButtonColor: "#6b7280",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });

            });
        });

    });
</script>

@endsection

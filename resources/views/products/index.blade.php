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
        @if(auth()->user()->isAdmin() || auth()->user()->isManajerGudang())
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
            @foreach($categories as $category)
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

                            @if($product->current_stock <= $product->minimum_stock)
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

                    <!-- AKSI ICON ONLY -->
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-4">

                            <!-- Lihat -->
                            <a href="{{ route('products.show', $product->id) }}"
                               class="text-blue-600 dark:text-blue-400 hover:scale-110 transition"
                               title="Lihat">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5
                                                 c4.477 0 8.268 2.943 9.542 7
                                                 -1.274 4.057-5.065 7-9.542 7
                                                 -4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>

                            @auth
                            @if(auth()->user()->isAdmin() || auth()->user()->isManajerGudang())
                            <!-- Edit -->
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="text-yellow-600 dark:text-yellow-400 hover:scale-110 transition"
                               title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M16.862 4.487a2.121 2.121 0 113 3L7 20H4v-3L16.862 4.487z" />
                                </svg>
                            </a>
                            @endif

                            @if(auth()->user()->isAdmin())
                            <!-- Hapus -->
                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 dark:text-red-400 hover:scale-110 transition"
                                        title="Hapus">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-5 h-5"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor"
                                         stroke-width="2">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M6 7h12M9 7v12m6-12v12M5 7l1-3h12l1 3" />
                                    </svg>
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

    @if($products->hasPages())
    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        {{ $products->links('pagination::tailwind') }}
    </div>
    @endif
</div>
@endsection

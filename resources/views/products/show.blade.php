@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')

@php
$purchase = $product->purchase_price ?? 0;
$selling = $product->selling_price ?? 0;
$margin = $selling - $purchase;

$marginPercent = 0;
if ($purchase > 0) {
$marginPercent = ($margin / $purchase) * 100;
}

$isLowStock = $product->isLowStock();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="w-full space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4 w-full border-b pb-6">

            <div class="min-w-0 flex-1">
                <h1 class="text-2xl sm:text-4xl font-extrabold text-gray-900 break-words leading-tight">
                    {{ $product->name }}
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    <span class="bg-gray-100 px-2 py-1 rounded text-xs font-mono uppercase tracking-wider">
                        SKU: {{ $product->sku }}
                    </span>
                </p>
            </div>

            <div class="flex flex-row items-center gap-3 shrink-0 mt-2 md:mt-0">
                @if (auth()->user()->isAdmin() )
                <!-- Edit -->
                <a href="{{ route('products.edit', $product->id) }}"
                   class="inline-flex items-center justify-center bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition text-sm shadow-sm">
                    Edit
                </a>
                @endif

                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center justify-center bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-lg font-semibold transition text-sm shadow-sm">
                    Kembali
                </a>
            </div>
        </div>

        {{-- GRID --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- LEFT --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white shadow-sm border border-gray-200 rounded-xl p-6 md:p-8 space-y-8">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Kategori</p>
                            <p class="text-lg font-semibold text-gray-800">
                                {{ $product->category->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Supplier</p>
                            <p class="text-lg font-semibold text-gray-800">
                                {{ $product->supplier->name ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Harga --}}
                    <div class="border-t border-gray-100 pt-8">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">
                            Informasi Harga
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-blue-50 border border-blue-100 p-5 rounded-xl">
                                <p class="text-sm text-blue-600 font-medium mb-1">Harga Beli</p>
                                <p class="text-2xl font-bold text-blue-900">
                                    Rp {{ number_format($purchase, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="bg-green-50 border border-green-100 p-5 rounded-xl">
                                <p class="text-sm text-green-600 font-medium mb-1">Harga Jual</p>
                                <p class="text-2xl font-bold text-green-900">
                                    Rp {{ number_format($selling, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div
                             class="mt-4 bg-gray-50 border border-gray-200 p-5 rounded-xl flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500 font-medium">Margin Keuntungan</p>
                                <p class="text-xl font-bold text-gray-900">
                                    Rp {{ number_format($margin, 0, ',', '.') }}
                                </p>
                            </div>

                            @if ($marginPercent > 0)
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">
                                +{{ round($marginPercent, 1) }}%
                            </span>
                            @elseif($marginPercent < 0)
                              <span
                              class="bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full">
                                {{ round($marginPercent, 1) }}%
                                </span>
                                @else
                                <span class="bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded-full">
                                    0%
                                </span>
                                @endif
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    @if ($product->description)
                    <div class="border-t border-gray-100 pt-8">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">
                            Deskripsi Produk
                        </p>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>
                    @endif

                    {{-- ATTRIBUTE PRODUK --}}
                    @if($product->attributes && $product->attributes->count())
                    <div class="border-t border-gray-100 pt-8">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">
                            Attribute Produk
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($product->attributes as $attr)
                            <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg">
                                <p class="text-sm text-gray-500 font-medium">
                                    {{ $attr->categoryAttribute->name ?? $attr->name }}
                                </p>
                                <p class="text-lg font-semibold text-gray-800">
                                    {{ $attr->value }}
                                </p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            {{-- RIGHT --}}
            <div class="space-y-6">

                <div class="bg-white shadow-sm border border-gray-200 rounded-xl p-6 text-center lg:text-left">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">
                        Stok Saat Ini
                    </p>

                    <span class="text-5xl font-black {{ $isLowStock ? 'text-red-600' : 'text-green-600' }}">
                        {{ $product->current_stock ?? 0 }}
                    </span>

                    @if ($isLowStock)
                    <div class="mt-4 text-red-600 text-xs font-bold bg-red-50 p-2 rounded">
                        Peringatan: Stok Menipis!
                    </div>
                    @endif
                </div>

                <div class="bg-white shadow-sm border border-gray-200 rounded-xl p-2 overflow-hidden">
                    @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="w-48 rounded-lg shadow">
                    @endif
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

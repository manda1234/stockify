@extends('layouts.app')

@section('content')
<div class="p-8 bg-gray-50 min-h-screen space-y-8"
     x-data="{ search: '', category: 'Semua' }">

    <div>
        <h1 class="text-3xl font-bold text-gray-900">Stok Barang</h1>
        <p class="text-gray-500">Monitoring dan manajemen stok gudang</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">Total Item</p>
                <p class="text-3xl font-bold">{{ $stats['total_item'] }}</p>
            </div>
            <div class="p-3 bg-blue-100 text-blue-600 rounded-full">📦</div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">Stok Kritis</p>
                <p class="text-3xl font-bold text-red-600">{{ $stats['stok_kritis'] }}</p>
            </div>
            <div class="p-3 bg-red-100 text-red-600 rounded-full">⚠️</div>
        </div>

    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border flex flex-wrap gap-4 items-center">
        <input type="text"
               x-model="search"
               placeholder="Cari SKU atau Nama..."
               class="border p-2 rounded-lg flex-1">
        <select x-model="category"
                class="border p-2 rounded-lg">
            <option>Semua Kategori</option>
        </select>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4 font-semibold text-gray-700">SKU</th>
                        <th class="p-4 font-semibold text-gray-700">Nama Produk</th>
                        <th class="p-4 font-semibold text-gray-700">Stok</th>
                        <th class="p-4 font-semibold text-gray-700">Status</th>

                        @if(auth()->user()->role !== 'staff')
                        <th class="p-4 font-semibold text-gray-700">Harga Jual</th>
                        @endif

                        <th class="p-4 font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr class="border-b hover:bg-gray-50"
                        x-show="search === '' || '{{ strtolower($product->name) }}'.includes(search.toLowerCase())">
                        <td class="p-4 font-mono text-sm">{{ $product->sku }}</td>
                        <td class="p-4">
                            <div class="font-medium text-gray-900">{{ $product->name }}</div>
                            <div class="text-xs text-gray-400">{{ $product->category->name ?? 'N/A' }}</div>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <span class="font-bold">{{ $product->current_stock }}</span>
                                <span class="text-gray-400 text-xs">/ {{ $product->minimum_stock * 5 }} pcs</span>
                            </div>
                            <div class="w-32 h-1.5 bg-gray-200 rounded-full mt-1">
                                <div class="h-1.5 rounded-full {{ $product->current_stock <= $product->minimum_stock ? 'bg-red-500' : 'bg-blue-500' }}"
                                     style="width: {{ min(($product->current_stock / ($product->minimum_stock ?: 1) * 20), 100) }}%">
                                </div>
                            </div>
                        </td>
                        <td class="p-4">
                            @if($product->current_stock <= $product->minimum_stock)
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs">Kritis</span>
                                @else
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">Normal</span>
                                @endif
                        </td>

                        @if(auth()->user()->role !== 'staff')
                        <td class="p-4 font-semibold">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                        @endif

                        <td class="p-4">
                            @if(auth()->user()->role === 'admin')
                            <button class="text-blue-600 hover:underline">Edit</button>
                            @else
                            <button class="text-gray-600 hover:underline">Detail</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

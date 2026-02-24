@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Laporan Stok Barang</h1>

<table class="w-full border text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-2">Produk</th>
            <th class="p-2">Kategori</th>
            <th class="p-2">Stok</th>
            <th class="p-2">Minimum</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr class="border-b">
            <td class="p-2">{{ $product->name }}</td>
            <td class="p-2">{{ $product->category->name ?? '-' }}</td>
            <td class="p-2">{{ $product->current_stock }}</td>
            <td class="p-2">{{ $product->minimum_stock }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

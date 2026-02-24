@extends('layouts.app')

@section('title', 'Export Produk')

@section('content')
<div class="max-w-md mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Export Produk</h1>
    <div class="space-y-2">
        <a href="{{ route('products.export.excel') }}"
           class="bg-green-600 text-white px-4 py-2 rounded block text-center">Export Excel</a>
        <a href="{{ route('products.export.pdf') }}"
           class="bg-red-600 text-white px-4 py-2 rounded block text-center">Export PDF</a>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-gray-500">Total Produk</h2>
        <p class="text-3xl font-bold">{{ $totalProduk }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-gray-500">Barang Masuk</h2>
        <p class="text-3xl font-bold">{{ $barangMasuk }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-gray-500">Barang Keluar</h2>
        <p class="text-3xl font-bold">{{ $barangKeluar }}</p>
    </div>

</div>

@endsection

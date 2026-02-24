@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
<h1 class="text-3xl font-bold mb-6">Tambah Supplier</h1>

<form action="{{ route('suppliers.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow max-w-lg">
    @csrf

    <input type="text" name="name" placeholder="Nama Supplier"
           class="w-full border p-2 rounded" required>

    <input type="text" name="phone" placeholder="Telepon"
           class="w-full border p-2 rounded">

    <input type="email" name="email" placeholder="Email"
           class="w-full border p-2 rounded">

    <textarea name="address" placeholder="Alamat"
              class="w-full border p-2 rounded"></textarea>

    <button class="px-4 py-2 bg-blue-600 text-white rounded">
        Simpan
    </button>
</form>
@endsection

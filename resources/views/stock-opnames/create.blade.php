@extends('layouts.app')

@section('title', 'Tambah Stock Opname')

@section('content')
<h1>Tambah Stock Opname</h1>

<form action="{{ route('stock-opnames.store') }}"
      method="POST">
    @csrf

    <label for="product_id">Produk:</label>
    <select name="product_id"
            required>
        @foreach($products as $product)
        <option value="{{ $product->id }}">{{ $product->name }} (Stok: {{ $product->current_stock }})</option>
        @endforeach
    </select>
    <br><br>

    <label for="stock_after">Stok Setelah:</label>
    <input type="number"
           name="stock_after"
           required>
    <br><br>

    <label for="date">Tanggal:</label>
    <input type="date"
           name="date"
           value="{{ date('Y-m-d') }}"
           required>
    <br><br>

    <button type="submit">Simpan</button>
</form>
@endsection

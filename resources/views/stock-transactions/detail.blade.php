@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <h1 class="text-2xl font-bold mb-4">Detail Transaksi #{{ $transaction->id }}</h1>

    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <p><strong>Produk:</strong> {{ $transaction->product->name }}</p>
        <p><strong>Jumlah:</strong> {{ $transaction->quantity }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->date }}</p>
        <p>
            <strong>Status:</strong>
            <span
                  class="px-2 py-1 rounded {{ $transaction->status == 'Diterima' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                {{ $transaction->status }}
            </span>
        </p>
        @if($transaction->type)
        <p><strong>Tipe:</strong> {{ $transaction->type }}</p>
        @endif
    </div>

    <a href="{{ url()->previous() }}"
       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Kembali</a>
</div>
@endsection

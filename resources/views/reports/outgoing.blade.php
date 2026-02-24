@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Laporan Barang {{ $type }}</h1>

<table class="w-full border text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-2">Produk</th>
            <th class="p-2">Jumlah</th>
            <th class="p-2">User</th>
            <th class="p-2">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $trx)
        <tr class="border-b">
            <td class="p-2">{{ $trx->product->name }}</td>
            <td class="p-2">{{ $trx->quantity }}</td>
            <td class="p-2">{{ $trx->user->name }}</td>
            <td class="p-2">{{ $trx->date }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

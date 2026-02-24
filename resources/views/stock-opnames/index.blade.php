@extends('layouts.app')

@section('title', 'Stock Opnames')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    <h1 class="text-2xl font-bold mb-6">Stock Opnames</h1>

    <table class="min-w-full border border-gray-300"
           cellpadding="5"
           cellspacing="0"
           style="margin-top:10px; width:100%;">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 text-left">ID</th>
                <th class="border px-3 py-2 text-left">Produk</th>
                <th class="border px-3 py-2 text-left">Stok Sebelumnya</th>
                <th class="border px-3 py-2 text-left">Stok Setelah</th>
                <th class="border px-3 py-2 text-left">Selisih</th>
                <th class="border px-3 py-2 text-left">Tanggal</th>
                <th class="border px-3 py-2 text-left">User</th>
            </tr>
        </thead>

        <tbody>
            @foreach($opnames as $opname)
            <tr class="hover:bg-gray-100">
                <td class="border px-3 py-2">{{ $opname->id }}</td>
                <td class="border px-3 py-2">{{ $opname->product->name }}</td>
                <td class="border px-3 py-2">{{ $opname->stock_before }}</td>
                <td class="border px-3 py-2">{{ $opname->stock_after }}</td>
                <td class="border px-3 py-2">{{ $opname->difference }}</td>
                <!-- Menggunakan Carbon parse agar string bisa di-format -->
                <td class="border px-3 py-2">
                    {{ \Carbon\Carbon::parse($opname->date)->format('d-m-Y') }}
                </td>
                <td class="border px-3 py-2">{{ $opname->user->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection

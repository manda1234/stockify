@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    <h1 class="text-2xl font-bold mb-8">
        Dashboard - {{ auth()->user()->role }}
    </h1>

    {{-- ========================= --}}
    {{-- GRID STATISTIK MODERN --}}
    {{-- ========================= --}}
    @php
    $cards = [
    ['title' => 'Total Produk', 'value' => $totalProducts, 'color' => 'blue'],
    ['title' => 'Total Pengguna', 'value' => $totalUsers, 'color' => 'indigo'],
    ['title' => 'Kategori', 'value' => $totalCategories, 'color' => 'purple'],
    ['title' => 'Supplier', 'value' => $totalSuppliers, 'color' => 'pink'],
    ['title' => 'Barang Masuk Hari Ini', 'value' => $incomingToday, 'color' => 'green'],
    ['title' => 'Barang Keluar Hari Ini', 'value' => $outgoingToday, 'color' => 'orange'],
    ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-10">
        @foreach($cards as $card)
        <div
             class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-{{ $card['color'] }}-500 hover:shadow-lg transition duration-300">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">{{ $card['title'] }}</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">
                        {{ is_countable($card['value']) ? count($card['value']) : $card['value'] }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-lg bg-{{ $card['color'] }}-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-{{ $card['color'] }}-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" />
                    </svg>
                </div>
            </div>

        </div>
        @endforeach
    </div>

    {{-- ========================= --}}
    {{-- STOK MENIPIS - URGENT MODE --}}
    {{-- ========================= --}}
    <div class="bg-red-50 border border-red-200 rounded-xl shadow-sm p-6 mb-10">
        <h3 class="text-lg font-bold text-red-700 mb-6 flex items-center gap-2">
            ⚠️ Stok Menipis ({{ count($lowStockProducts) }})
        </h3>

        @if(count($lowStockProducts) > 0)

        <div class="space-y-5">
            @foreach ($lowStockProducts as $product)

            @php
            $percentage = min(($product->current_stock / 50) * 100, 100);
            @endphp

            <div>
                <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                    <span>{{ $product->name }}</span>
                    <span class="text-red-600 font-bold">
                        {{ $product->current_stock }}
                    </span>
                </div>

                {{-- Progress Bar --}}
                <div class="w-full bg-red-200 rounded-full h-3">
                    <div class="bg-red-600 h-3 rounded-full transition-all duration-500"
                         style="width: {{ $percentage }}%">
                    </div>
                </div>
            </div>

            @endforeach
        </div>

        @else
        <p class="text-gray-500">Tidak ada stok menipis.</p>
        @endif
    </div>

    {{-- ========================= --}}
    {{-- TRANSAKSI TERBARU RESPONSIVE --}}
    {{-- ========================= --}}
    <div class="bg-white rounded-xl shadow-sm p-6">

        <h3 class="text-lg font-semibold mb-6">
            Transaksi Terbaru
        </h3>

        @if(count($latestTransactions) > 0)

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Produk</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Tipe</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Jumlah</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">User</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">

                    @foreach ($latestTransactions as $transaction)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3">
                            {{ $transaction->product?->name ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            <span
                                  class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $transaction->type == 'Masuk' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                                {{ $transaction->type }}
                            </span>
                        </td>

                        <td class="px-4 py-3 font-semibold">
                            {{ $transaction->quantity }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $transaction->user?->name ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            <span
                                  class="px-2 py-1 rounded-full text-xs font-semibold
                                {{ $transaction->status == 'Diterima' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $transaction->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        @else
        <p class="text-gray-500 text-center py-6">
            Tidak ada transaksi.
        </p>
        @endif

    </div>

</div>
@endsection

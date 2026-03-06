@extends('layouts.app')

@section('content')

<div class="space-y-8">

    <!-- ================= TITLE ================= -->
    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Manajemen Stok
        </h1>
        <p class="text-gray-500">
            Riwayat transaksi dan pergerakan stok
        </p>
    </div>

    <!-- ================= STAT CARDS ================= -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Masuk -->
        <div class="bg-white rounded-2xl shadow-sm p-6 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Transaksi Masuk (Bulan Ini)</p>
                <h2 class="text-3xl font-bold mt-1">
                    {{ $incomingCount ?? 0 }}
                </h2>
            </div>
            <div class="bg-green-100 text-green-600 p-4 rounded-full">
                ↑
            </div>
        </div>

        <!-- Keluar -->
        <div class="bg-white rounded-2xl shadow-sm p-6 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Transaksi Keluar (Bulan Ini)</p>
                <h2 class="text-3xl font-bold mt-1">
                    {{ $outgoingCount ?? 0 }}
                </h2>
            </div>
            <div class="bg-red-100 text-red-600 p-4 rounded-full">
                ↓
            </div>
        </div>

        <!-- Total -->
        <div class="bg-white rounded-2xl shadow-sm p-6 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm">Total Transaksi</p>
                <h2 class="text-3xl font-bold mt-1">
                    {{ $transactions->total() }}
                </h2>
            </div>
            <div class="bg-blue-100 text-blue-600 p-4 rounded-full">
                📅
            </div>
        </div>

    </div>

    <!-- ================= SEARCH & FILTER ================= -->
    <div class="bg-white p-6 rounded-2xl shadow-sm space-y-4">

        <div class="flex flex-col md:flex-row gap-4 md:items-center md:justify-between">

            <!-- SEARCH -->
            <form method="GET"
                  class="flex-1 flex gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari berdasarkan Nama Produk atau SKU..."
                       class="w-full px-4 py-2 border rounded-lg focus:ring focus:border-blue-400">

                <input type="hidden"
                       name="type"
                       value="{{ request('type','Semua') }}">

                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    Cari
                </button>
            </form>

            <!-- FILTER TYPE -->
            <form method="GET">
                <input type="hidden"
                       name="search"
                       value="{{ request('search') }}">

                <select name="type"
                        onchange="this.form.submit()"
                        class="px-4 py-2 border rounded-lg">

                    <option value="Semua"
                            {{
                            request('type','Semua')=='Semua'
                            ? 'selected'
                            : ''
                            }}>
                        Semua Transaksi
                    </option>

                    <option value="Masuk"
                            {{
                            request('type')=='Masuk'
                            ? 'selected'
                            : ''
                            }}>
                        Masuk
                    </option>

                    <option value="Keluar"
                            {{
                            request('type')=='Keluar'
                            ? 'selected'
                            : ''
                            }}>
                        Keluar
                    </option>

                    <option value="Penyesuaian"
                            {{
                            request('type')=='Penyesuaian'
                            ? 'selected'
                            : ''
                            }}>
                        Penyesuaian
                    </option>

                </select>
            </form>

        </div>

    </div>

    <!-- ================= TABLE ================= -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">ID</th>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-left">Tipe</th>
                        <th class="px-6 py-3 text-left">Produk</th>
                        <th class="px-6 py-3 text-left">SKU</th>
                        <th class="px-6 py-3 text-left">Qty</th>
                        <th class="px-6 py-3 text-left">User</th>
                        <th class="px-6 py-3 text-left">Catatan</th> <!-- <- notes -->
                        <th class="px-6 py-3 text-left">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($transactions as $trx)
                    <tr class="hover:bg-gray-50">

                        <td class="px-6 py-4 font-medium">
                            TRX-{{ str_pad($trx->id,3,'0',STR_PAD_LEFT) }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $trx->date ? \Carbon\Carbon::parse($trx->date)->format('d M Y') : '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs
                                {{ $trx->type == 'Masuk' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $trx->type == 'Keluar' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $trx->type == 'Penyesuaian' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                {{ $trx->type }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            {{ $trx->product?->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $trx->product?->sku ?? '-' }}
                        </td>

                        <td class="px-6 py-4 font-semibold
                            {{ $trx->type == 'Masuk' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $trx->type == 'Masuk' ? '+' : '-' }}
                            {{ $trx->quantity }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $trx->user?->name ?? '-' }}
                        </td>

                        <!-- ================= CATATAN / NOTES ================= -->
                        <td class="px-6 py-4 text-gray-500">
                            {{ $trx->notes ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-600">
                                {{ $trx->status }}
                            </span>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="9"
                            class="text-center py-6 text-gray-500">
                            Tidak ada transaksi
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    <!-- PAGINATION -->
    <div>
        {{ $transactions->appends(request()->query())->links() }}
    </div>

</div>

@endsection

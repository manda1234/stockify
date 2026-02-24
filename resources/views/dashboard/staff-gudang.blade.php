@extends('layouts.app')

@section('title', 'Dashboard Staff Gudang')

@section('content')
<div class="p-8 bg-gray-50 min-h-screen">

    <h1 class="text-3xl font-bold mb-8">Dashboard Staff Gudang</h1>

    <!-- ===================== -->
    <!-- SUMMARY CARDS MODERN -->
    <!-- ===================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <!-- Barang Masuk -->
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Barang Masuk Hari Ini</p>
                    <p class="text-2xl font-bold mt-1">{{ $incomingToday }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-green-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M12 5v14m7-7l-7 7-7-7" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Barang Keluar -->
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Barang Keluar Hari Ini</p>
                    <p class="text-2xl font-bold mt-1">{{ $outgoingToday }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M12 19V5m-7 7l7-7 7 7" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-yellow-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Menunggu Konfirmasi</p>
                    <p class="text-2xl font-bold mt-1">
                        {{ $pendingIncoming->count() + $pendingOutgoing->count() }}
                    </p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Completed -->
        <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Selesai Hari Ini</p>
                    <p class="text-2xl font-bold mt-1">{{ $completedToday }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24">
                        <path d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
        </div>

    </div>

    <!-- ===================== -->
    <!-- SHORTCUT BUTTON -->
    <!-- ===================== -->
    <div class="flex flex-wrap gap-4 mb-8">
        <a href="{{ route('stock-transactions.incoming.index') }}"
           class="px-5 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
            Barang Masuk
        </a>

        <a href="{{ route('stock-transactions.outgoing.index') }}"
           class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
            Barang Keluar
        </a>
    </div>

    <!-- ===================== -->
    <!-- DAFTAR TUGAS RESPONSIVE -->
    <!-- ===================== -->
    <div class="bg-white rounded-xl shadow-sm p-6">

        <h2 class="text-xl font-semibold mb-6">Daftar Tugas Pending</h2>

        @if($pendingIncoming->isEmpty() && $pendingOutgoing->isEmpty())
        <p class="text-gray-500">Tidak ada transaksi pending saat ini.</p>
        @else

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Incoming Pending -->
            @if($pendingIncoming->isNotEmpty())
            <div>
                <h3 class="font-semibold mb-4 text-green-600">Barang Masuk Pending</h3>

                <div class="space-y-3">
                    @foreach($pendingIncoming as $tx)
                    <div
                         class="bg-gray-50 p-4 rounded-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                        <div>
                            <p class="font-medium">
                                {{ $tx->product->name ?? 'N/A' }}
                            </p>
                            <p class="text-sm text-gray-500">
                                ID: {{ $tx->id }}
                            </p>
                        </div>

                        <a href="{{ route('stock-transactions.incoming.detail', $tx->id) }}"
                           class="text-sm bg-green-600 text-white px-3 py-1 rounded-lg hover:bg-green-700 transition w-fit">
                            Periksa
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Outgoing Pending -->
            @if($pendingOutgoing->isNotEmpty())
            <div>
                <h3 class="font-semibold mb-4 text-blue-600">Barang Keluar Pending</h3>

                <div class="space-y-3">
                    @foreach($pendingOutgoing as $tx)
                    <div
                         class="bg-gray-50 p-4 rounded-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                        <div>
                            <p class="font-medium">
                                {{ $tx->product->name ?? 'N/A' }}
                            </p>
                            <p class="text-sm text-gray-500">
                                ID: {{ $tx->id }}
                            </p>
                        </div>

                        <a href="{{ route('stock-transactions.outgoing.index') }}"
                           class="text-sm bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition w-fit">
                            Siapkan
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        @endif

    </div>

</div>
@endsection

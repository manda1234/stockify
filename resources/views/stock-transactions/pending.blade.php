@extends('layouts.app')

@section('title', 'Transaksi Pending')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">⏳ Transaksi Pending</h1>
            <p class="text-gray-600 mt-1">Transaksi yang menunggu persetujuan</p>
        </div>
    </div>

    <!-- Alert -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <p class="text-sm text-yellow-800">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong>Perhatian:</strong> Ada {{ \App\Models\StockTransaction::where('status', 'Pending')->count() }} transaksi yang menunggu persetujuan Anda.
        </p>
    </div>

    <!-- Pending Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @forelse ($transactions as $transaction)
            <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ $transaction->type === 'Masuk' ? 'border-green-500' : 'border-red-500' }}">
                <!-- Header -->
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $transaction->product->name }}</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fas fa-barcode mr-1"></i>
                            {{ $transaction->product->sku }}
                        </p>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $transaction->type === 'Masuk' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $transaction->type === 'Masuk' ? '📥 Masuk' : '📤 Keluar' }}
                    </span>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-4 mb-4 pb-4 border-b">
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Tanggal</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $transaction->date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Jumlah</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $transaction->quantity }} unit</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Kategori</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $transaction->product->category->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium">User</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $transaction->user->name }}</p>
                    </div>
                </div>

                <!-- Notes -->
                @if ($transaction->notes)
                    <div class="mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-xs text-gray-600 font-medium mb-1">Catatan:</p>
                        <p class="text-sm text-gray-700">{{ $transaction->notes }}</p>
                    </div>
                @endif

                <!-- Actions -->
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('stock-transactions.accept', $transaction->id) }}" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                            <i class="fas fa-check mr-2"></i> Terima
                        </button>
                    </form>
                    <form method="POST" action="{{ route('stock-transactions.reject', $transaction->id) }}" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                            <i class="fas fa-times mr-2"></i> Tolak
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-2 bg-white rounded-lg shadow p-12 text-center">
                <i class="fas fa-check-circle text-5xl text-green-500 mb-4 block"></i>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Semua Transaksi Diproses!</h3>
                <p class="text-gray-600">Tidak ada transaksi yang menunggu persetujuan</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
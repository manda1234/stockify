@extends('layouts.app')

@section('content')
<div x-data="reportPage()"
     class="p-8 bg-gray-50 min-h-screen">

    <!-- HEADER -->
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-gray-900">Sistem Laporan</h1>
        <p class="text-gray-500 mt-2">
            Generate dan unduh laporan stok serta transaksi gudang
        </p>
    </div>

    <!-- QUICK SELECT -->
    <div class="grid md:grid-cols-3 gap-6 mb-12">
        <!-- STOCK -->
        <div @click="setType('stock')"
             class="bg-white rounded-2xl border p-6 cursor-pointer hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         viewBox="0 0 24 24">
                        <path d="M3 7l9-4 9 4-9 4-9-4z" />
                        <path d="M3 7v10l9 4 9-4V7" />
                    </svg>
                </div>
                <span x-show="type === 'stock'"
                      class="text-xs bg-black text-white px-3 py-1 rounded-full">Selected</span>
            </div>
            <h3 class="font-semibold text-lg text-gray-800">Laporan Stok</h3>
            <p class="text-sm text-gray-500 mt-1">Data stok berdasarkan kategori</p>
        </div>

        <!-- INCOMING -->
        <div @click="setType('incoming')"
             class="bg-white rounded-2xl border p-6 cursor-pointer hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         viewBox="0 0 24 24">
                        <path d="M12 19V5" />
                        <path d="M5 12l7-7 7 7" />
                    </svg>
                </div>
                <span x-show="type === 'incoming'"
                      class="text-xs bg-black text-white px-3 py-1 rounded-full">Selected</span>
            </div>
            <h3 class="font-semibold text-lg text-gray-800">Barang Masuk</h3>
            <p class="text-sm text-gray-500 mt-1">Riwayat penerimaan barang</p>
        </div>

        <!-- OUTGOING -->
        <div @click="setType('outgoing')"
             class="bg-white rounded-2xl border p-6 cursor-pointer hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         viewBox="0 0 24 24">
                        <path d="M12 5v14" />
                        <path d="M19 12l-7 7-7-7" />
                    </svg>
                </div>
                <span x-show="type === 'outgoing'"
                      class="text-xs bg-black text-white px-3 py-1 rounded-full">Selected</span>
            </div>
            <h3 class="font-semibold text-lg text-gray-800">Barang Keluar</h3>
            <p class="text-sm text-gray-500 mt-1">Riwayat pengeluaran barang</p>
        </div>
    </div>

    <!-- FORM -->
    <div class="bg-white rounded-2xl border p-8 shadow-sm">
        <h2 class="text-xl font-semibold mb-8">Generator Laporan</h2>

        <form method="POST"
              action="{{ route('reports.generate') }}">
            @csrf
            <input type="hidden"
                   name="type"
                   x-model="type">

            <div class="grid md:grid-cols-2 gap-8 mb-8">
                <!-- Periode -->
                <div>
                    <label class="block text-sm font-medium mb-2">Periode Laporan</label>
                    <div class="flex gap-4">
                        <input type="date"
                               name="start_date"
                               class="w-full bg-gray-50 border rounded-xl px-4 py-2 text-sm">
                        <input type="date"
                               name="end_date"
                               class="w-full bg-gray-50 border rounded-xl px-4 py-2 text-sm">
                    </div>
                </div>

                <!-- Format -->
                <div>
                    <label class="block text-sm font-medium mb-2">Format Output</label>
                    <select name="format"
                            class="w-full bg-gray-50 border rounded-xl px-4 py-2 text-sm">
                        <option value="pdf">PDF</option>
                        <option value="excel">Excel</option>
                    </select>
                </div>
            </div>

            <!-- Kategori -->
            <div class="mb-8">
                <label class="block text-sm font-medium mb-2">Filter Kategori</label>
                <select name="category_id"
                        class="w-full bg-gray-50 border rounded-xl px-4 py-2 text-sm">
                    <option value="">Semua Kategori</option>
                    @isset($categories)
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                    @endisset
                </select>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="bg-black text-white px-8 py-3 rounded-xl text-sm font-medium hover:opacity-90 transition">Generate
                    & Download</button>
            </div>
        </form>
    </div>

</div>

<!-- Alpine.js Lokal -->
<script src="{{ asset('vendor/alpinejs/alpine.min.js') }}"
        defer></script>
<script>
    function reportPage() {
        return {
            type: '',
            setType(value) {
                this.type = value;
                window.scrollTo({ top: 500, behavior: 'smooth' });
            }
        }
    }
</script>
@endsection

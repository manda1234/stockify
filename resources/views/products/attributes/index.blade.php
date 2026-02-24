@extends('layouts.app')

@section('title', 'Daftar Atribut Produk')

@section('content')
<div class="max-w-6xl mx-auto p-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Atribut Produk
            </h1>
            <p class="text-sm text-gray-500">
                Produk: <span class="font-semibold">{{ $product->name }}</span>
            </p>
        </div>

        <a href="{{ route('products.index') }}"
           class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-sm">
            Kembali
        </a>
    </div>

    {{-- TABLE --}}
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">

            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        No
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Nama Attribute
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        Nilai
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($product->attributes as $index => $attribute)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $index + 1 }}
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-800">
                        {{ $attribute->name }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $attribute->value }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3"
                        class="px-6 py-6 text-center text-gray-400">
                        Belum ada attribute untuk produk ini.
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>
@endsection

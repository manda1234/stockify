@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-2xl mx-auto p-4 md:p-6">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">➕ Tambah Kategori Baru</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST"
              action="{{ route('categories.store') }}"
              class="space-y-4">
            @csrf

            <!-- Nama Kategori -->
            <div>
                <label for="name"
                       class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Elektronik"
                       required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description"
                       class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          placeholder="Deskripsi kategori..."
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-1.5 px-4 rounded-lg transition text-center">
                    💾 Simpan
                </button>
                <a href="{{ route('categories.index') }}"
                   class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-semibold text-sm py-1.5 px-4 rounded-lg transition text-center">
                    ❌ Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

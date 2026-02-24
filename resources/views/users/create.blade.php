@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="flex justify-center px-4">
    <div class="w-full max-w-lg bg-white p-6 rounded-xl shadow-md">

        <h2 class="text-2xl font-bold mb-6 text-center">
            Tambah Pengguna
        </h2>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <!-- Nama -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Nama Lengkap</label>
                <input type="text" name="name"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" name="password"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required>
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-4">
                <label class="block mb-1 font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required>
            </div>

            <!-- Role -->
            <div class="mb-6">
                <label class="block mb-1 font-medium">Role</label>
                <select name="role"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    required>
                    <option value="">-- Pilih Role --</option>
                    <option value="Admin">Admin</option>
                    <option value="Manajer Gudang">Manajer Gudang</option>
                     <option value="Staff Gudang">Staff Gudang</option>
                </select>
            </div>

            <!-- Button Section Responsive -->
            <div class="flex flex-col sm:flex-row sm:justify-end gap-3">

                <!-- Tombol Simpan -->
                <button type="submit"
                    class="w-full sm:w-auto px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow-md 
                           hover:bg-blue-700 transition duration-200">
                    Simpan
                </button>

                <!-- Tombol Batal -->
                <a href="{{ route('users.index') }}"
                    class="w-full sm:w-auto px-6 py-2 bg-gray-300 text-gray-800 font-semibold rounded-lg 
                           text-center hover:bg-gray-400 transition duration-200">
                    Batal
                </a>

            </div>

        </form>
    </div>
</div>
@endsection

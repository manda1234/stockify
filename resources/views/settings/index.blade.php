@extends('layouts.app')

@section('content')
<div class="p-8 bg-gray-50 min-h-screen">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pengaturan</h1>
        <p class="text-gray-500">Konfigurasi sistem dan preferensi</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-8">

        <h2 class="text-lg font-semibold mb-6">Pengaturan Umum</h2>

        <form action="{{ route('settings.update') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <!-- Logo -->
            <div class="mb-6">
                <label class="block font-medium mb-2">Logo Aplikasi</label>

                <div class="border-2 border-dashed rounded-xl p-10 text-center bg-gray-50">
                    @if($setting->logo)
                    <img src="{{ asset('storage/'.$setting->logo) }}"
                         class="mx-auto h-20 mb-4">
                    @endif

                    <input type="file"
                           name="logo"
                           class="mx-auto block">
                    <p class="text-sm text-gray-400 mt-2">
                        PNG, JPG (MAX. 2MB)
                    </p>
                </div>
            </div>

            <!-- Row 1 -->
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block font-medium mb-2">Nama Aplikasi</label>
                    <input type="text"
                           name="app_name"
                           value="{{ $setting->app_name }}"
                           class="w-full rounded-xl bg-gray-100 border-none">
                </div>

                <div>
                    <label class="block font-medium mb-2">Nama Perusahaan</label>
                    <input type="text"
                           name="company_name"
                           value="{{ $setting->company_name }}"
                           class="w-full rounded-xl bg-gray-100 border-none">
                </div>
            </div>

            <!-- Address -->
            <div class="mb-6">
                <label class="block font-medium mb-2">Alamat</label>
                <textarea name="address"
                          class="w-full rounded-xl bg-gray-100 border-none">{{ $setting->address }}</textarea>
            </div>

            <!-- Row 2 -->
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block font-medium mb-2">Telepon</label>
                    <input type="text"
                           name="phone"
                           value="{{ $setting->phone }}"
                           class="w-full rounded-xl bg-gray-100 border-none">
                </div>

                <div>
                    <label class="block font-medium mb-2">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ $setting->email }}"
                           class="w-full rounded-xl bg-gray-100 border-none">
                </div>
            </div>

            <!-- Button -->
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl shadow">
                    💾 Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection

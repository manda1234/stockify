<x-guest-layout>
    <div class="min-h-screen w-full flex items-center justify-center bg-gray-50 p-6">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 sm:p-12">

            <div class="text-center mb-10">
                <img src="{{ asset('storage/logos/logo.png') }}"
                     class="w-20 mx-auto"
                     alt="Logo" />

                <h2 class="mt-6 text-2xl font-extrabold text-gray-800 tracking-tight uppercase">
                    Create Account
                </h2>
                <p class="text-gray-400 mt-2 text-sm italic">Daftar sekarang untuk memulai manajemen stok Anda.</p>
            </div>

            <form method="POST"
                  action="{{ route('register') }}"
                  class="space-y-5">
                @csrf

                <div class="border-b-2 border-gray-100 focus-within:border-green-500 transition duration-300 py-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Full Name</label>
                    <input id="name"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           class="w-full border-none focus:ring-0 p-0 text-gray-700 placeholder-gray-300 bg-transparent"
                           placeholder="Nama Lengkap">
                    <x-input-error :messages="$errors->get('name')"
                                   class="mt-1" />
                </div>

                <div class="border-b-2 border-gray-100 focus-within:border-green-500 transition duration-300 py-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Email Address</label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           class="w-full border-none focus:ring-0 p-0 text-gray-700 placeholder-gray-300 bg-transparent"
                           placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')"
                                   class="mt-1" />
                </div>

                <div class="border-b-2 border-gray-100 focus-within:border-green-500 transition duration-300 py-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Password</label>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           class="w-full border-none focus:ring-0 p-0 text-gray-700 placeholder-gray-300 bg-transparent"
                           placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')"
                                   class="mt-1" />
                </div>

                <div class="border-b-2 border-gray-100 focus-within:border-green-500 transition duration-300 py-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Confirm
                        Password</label>
                    <input id="password_confirmation"
                           type="password"
                           name="password_confirmation"
                           required
                           class="w-full border-none focus:ring-0 p-0 text-gray-700 placeholder-gray-300 bg-transparent"
                           placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password_confirmation')"
                                   class="mt-1" />
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-green-600 transition duration-300 shadow-lg uppercase tracking-widest text-xs">
                        Register
                    </button>
                </div>
            </form>

            <div class="mt-10 text-center">
                <p class="text-xs text-gray-400 font-bold uppercase">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                       class="text-green-600 hover:text-green-700">Masuk Sekarang</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>

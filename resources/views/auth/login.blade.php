<x-guest-layout>
    <div class="flex flex-col lg:flex-row min-h-screen w-full">

        <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-8 sm:p-16">
            <div class="w-full max-w-sm">
                <div class="text-center lg:text-left mb-10">
                    <img src="{{ asset('storage/logos/logo.png') }}"
                         class="w-20 mx-auto lg:mx-0"
                         alt="Logo" />

                    <h2 class="mt-6 text-3xl font-extrabold text-gray-800 tracking-tight">
                        STOCKIFY
                    </h2>
                    <p class="text-gray-400 mt-2 text-sm italic">Selamat datang kembali, silakan masuk.</p>
                </div>

                <x-auth-session-status class="mb-4"
                                       :status="session('status')" />

                <form method="POST"
                      action="{{ route('login') }}"
                      class="space-y-6">
                    @csrf

                    <div class="border-b-2 border-gray-100 focus-within:border-green-500 transition duration-300 py-2">
                        <label class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Email
                            Address</label>
                        <input id="email"
                               type="email"
                               name="email"
                               :value="old('email')"
                               required
                               autofocus
                               class="w-full border-none focus:ring-0 p-0 text-gray-700 placeholder-gray-300 bg-transparent"
                               placeholder="nama@email.com">
                        <x-input-error :messages="$errors->get('email')"
                                       class="mt-1" />
                    </div>

                    <div class="border-b-2 border-gray-100 focus-within:border-green-500 transition duration-300 py-2">
                        <div class="flex justify-between items-center">
                            <label
                                   class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Password</label>
                            @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-[10px] text-green-600 font-bold uppercase hover:underline">Lupa?</a>
                            @endif
                        </div>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               class="w-full border-none focus:ring-0 p-0 text-gray-700 placeholder-gray-300 bg-transparent"
                               placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')"
                                       class="mt-1" />
                    </div>



                    <button type="submit"
                            class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-green-600 transition duration-300 shadow-lg uppercase tracking-widest text-xs">
                        Log In
                    </button>
                </form>

                <div class="mt-10 text-center">
                    <p class="text-xs text-gray-400 font-bold uppercase">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                           class="text-green-600 hover:text-green-700">Daftar Sekarang</a>
                    </p>
                </div>
            </div>
        </div>

        <div class="hidden lg:flex lg:w-1/2 relative bg-gray-100 overflow-hidden">
            <div class="absolute inset-0 bg-black/10 z-10"></div>

            <div class="w-full h-full bg-cover bg-center transition-transform duration-700 hover:scale-105"
                 style="background-image: url('{{ asset('img/stok barang.png') }}');">
            </div>

            <div class="absolute bottom-12 left-12 z-20 text-white drop-shadow-lg">
                <h3 class="text-4xl font-bold leading-tight">
                    Optimalkan <br> Inventaris Anda.
                </h3>
                <p class="mt-2 text-lg text-gray-100 opacity-80 font-medium">Mudah, Cepat, dan Akurat.</p>
            </div>
        </div>

    </div>
</x-guest-layout>

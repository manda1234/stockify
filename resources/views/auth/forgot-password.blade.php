<x-guest-layout>
    <div class="min-h-screen w-full flex items-center justify-center bg-gray-50 p-6">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 sm:p-12">

            <div class="text-center mb-8">
                <img src="{{ asset('storage/logos/logo.png') }}"
                     class="w-20 mx-auto"
                     alt="Logo" />

                <h2 class="mt-6 text-2xl font-extrabold text-gray-800 tracking-tight uppercase">
                    Reset Password
                </h2>
                <p class="text-gray-400 mt-3 text-sm leading-relaxed px-2">
                    {{ __('Lupa password? Jangan khawatir. Masukkan alamat email Anda dan kami akan mengirimkan tautan
                    reset password.') }}
                </p>
            </div>

            <x-auth-session-status class="mb-4 text-center font-medium text-sm text-green-600 bg-green-50 p-3 rounded-lg"
                                   :status="session('status')" />

            <form method="POST"
                  action="{{ route('password.email') }}"
                  class="space-y-6">
                @csrf

                <div class="border-b-2 border-gray-100 focus-within:border-green-500 transition duration-300 py-2">
                    <label class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Email Address</label>
                    <input id="email"
                           type="email"
                           name="email"
                           :value="old('email')"
                           required
                           autofocus
                           class="w-full border-none focus:ring-0 p-0 text-gray-700 placeholder-gray-300 bg-transparent"
                           placeholder="Masukkan email terdaftar">
                    <x-input-error :messages="$errors->get('email')"
                                   class="mt-1" />
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-green-600 transition duration-300 shadow-lg uppercase tracking-widest text-xs">
                        {{ __('Send Reset Link') }}
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <a href="{{ route('login') }}"
                   class="text-xs text-gray-400 font-bold uppercase hover:text-green-600 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-3 w-3"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Login
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>

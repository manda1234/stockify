<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }"
      x-data="data()"
      lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Dashboard')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">
    <link rel="stylesheet"
          href="{{ asset('assets/css/tailwind.output.css') }}" />

    <script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"
            defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
            defer></script>

    <script src="//unpkg.com/alpinejs"
            defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
            defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>

<body class="flex h-screen bg-gray-50 dark:bg-gray-900"
      :class="{ 'overflow-hidden': isSideMenuOpen }">

    @php $role = auth()->user()->role; @endphp

    @include('layouts.sidebar', ['role' => $role])

    <div class="flex flex-col flex-1 w-full">
        <header class="z-10 py-4 bg-white shadow-md dark:bg-gray-800">
            <div
                 class="container flex items-center justify-between h-full px-6 mx-auto text-purple-600 dark:text-purple-300">

                <button class="p-1 mr-5 -ml-1 rounded-md md:hidden focus:outline-none focus:shadow-outline-purple"
                        @click="toggleSideMenu"
                        aria-label="Menu">
                    <svg class="w-6 h-6"
                         fill="currentColor"
                         viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>

                <div class="flex justify-center flex-1 lg:mr-32">
                    <div class="relative w-full max-w-xl mr-6 focus-within:text-purple-500">
                        <div class="absolute inset-y-0 flex items-center pl-2">
                            <svg class="w-4 h-4"
                                 fill="currentColor"
                                 viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input class="w-full pl-8 pr-2 text-sm text-gray-700 placeholder-gray-600 bg-gray-100 border-0 rounded-md dark:placeholder-gray-500 dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:bg-white"
                               type="text"
                               placeholder="Search..."
                               aria-label="Search" />
                    </div>
                </div>

                <ul class="flex items-center flex-shrink-0 space-x-6">
                    <li class="flex">
                        <button class="rounded-md focus:outline-none"
                                @click="toggleTheme">
                            <template x-if="!dark">
                                <svg class="w-5 h-5"
                                     fill="currentColor"
                                     viewBox="0 0 20 20">
                                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                                </svg>
                            </template>
                            <template x-if="dark">
                                <svg class="w-5 h-5"
                                     fill="currentColor"
                                     viewBox="0 0 20 20">
                                    <path
                                          d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                            </template>
                        </button>
                    </li>

                    <li class="relative"
                        x-data="{ open: false }">
                        <button @click="open = !open"
                                @click.outside="open = false"
                                class="align-middle rounded-full focus:outline-none">
                            <img class="object-cover w-8 h-8 rounded-full"
                                 src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&color=7F9CF5&background=EBF4FF"
                                 alt="Profile" />
                        </button>
                        <div x-show="open"
                             x-transition
                             class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-md shadow-lg z-50">
                            <a href="#"
                               class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">Profile</a>
                            <form method="POST"
                                  action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">Log
                                    out</button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">

            {{-- ================= ALERT GLOBAL ================= --}}
            <div class="fixed top-5 right-5 z-50 space-y-3">

                {{-- SUCCESS --}}
                @if (session('success'))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-show="show"
                     x-transition
                     class="flex items-center px-4 py-3 text-white bg-green-500 rounded-lg shadow-lg min-w-[250px]">
                    <span class="flex-1 text-sm font-medium">
                        {{ session('success') }}
                    </span>
                    <button @click="show = false"
                            class="ml-3 font-bold">✕</button>
                </div>
                @endif

                {{-- ERROR --}}
                @if (session('error'))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-show="show"
                     x-transition
                     class="flex items-center px-4 py-3 text-white bg-red-500 rounded-lg shadow-lg min-w-[250px]">
                    <span class="flex-1 text-sm font-medium">
                        {{ session('error') }}
                    </span>
                    <button @click="show = false"
                            class="ml-3 font-bold">✕</button>
                </div>
                @endif

                {{-- WARNING --}}
                @if (session('warning'))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-show="show"
                     x-transition
                     class="flex items-center px-4 py-3 text-white bg-yellow-500 rounded-lg shadow-lg min-w-[250px]">
                    <span class="flex-1 text-sm font-medium">
                        {{ session('warning') }}
                    </span>
                    <button @click="show = false"
                            class="ml-3 font-bold">✕</button>
                </div>
                @endif

            </div>
            {{-- ================= END ALERT ================= --}}


            {{-- ================= GLOBAL ALERT ================= --}}
            <div class="fixed top-5 right-5 z-50 space-y-3 w-80">

                {{-- SUCCESS --}}
                @if (session('success'))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 3000)"
                     x-show="show"
                     x-transition
                     class="bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false"
                            class="ml-4 font-bold">✕</button>
                </div>
                @endif

                {{-- ERROR --}}
                @if (session('error'))
                <div x-data="{ show: true }"
                     x-init="setTimeout(() => show = false, 4000)"
                     x-show="show"
                     x-transition
                     class="bg-red-500 text-white px-4 py-3 rounded-lg shadow-lg flex justify-between items-center">
                    <span>{{ session('error') }}</span>
                    <button @click="show = false"
                            class="ml-4 font-bold">✕</button>
                </div>
                @endif

            </div>




            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
    </div>

    <script>
        function data() {
            return {
                dark: localStorage.getItem('dark') === 'true',
                isSideMenuOpen: false,
                toggleSideMenu() {
                    this.isSideMenuOpen = !this.isSideMenuOpen
                },
                toggleTheme() {
                    this.dark = !this.dark;
                    localStorage.setItem('dark', this.dark);
                },
            }
        }
    </script>
</body>

</html>

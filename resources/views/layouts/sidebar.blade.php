<aside class="z-30 hidden w-64 overflow-y-auto bg-white dark:bg-gray-800 md:block transition-all duration-300">
    <div class="py-4 text-gray-500 dark:text-gray-400">

        @php
        $setting = \App\Models\Setting::first();
        @endphp

        <a class="ml-6 flex items-center text-lg font-bold text-gray-800 dark:text-gray-200"
           href="{{ route('dashboard') }}">

            @if ($setting && $setting->logo)
            <img src="{{ asset('storage/' . $setting->logo) }}"
                 class="h-10 w-auto mr-2 object-contain">
            @endif

            {{ $setting->app_name ?? 'Stockify' }}
        </a>

        <!-- Dashboard -->
        <ul class="mt-6">
            <li class="relative px-6 py-3">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center w-full text-sm font-semibold text-gray-800 dark:text-gray-100 hover:text-gray-800 dark:hover:text-gray-200 transition-colors">
                    <i class="bi bi-speedometer2 mr-3 text-base"></i>
                    Dashboard
                </a>
            </li>
        </ul>


        <!-- Produk Dropdown -->
        @if ($role === 'Admin' || $role === 'Manajer Gudang')
        <ul x-data="{ produk: false }"
            class="mt-2">
            <li>
                <button @click="produk = !produk"
                        class="w-full flex items-center justify-between px-6 py-3 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                    <span class="flex items-center">
                        <i class="bi bi-box mr-3"></i> Produk
                    </span>
                    <i :class="{ 'rotate-180': produk }"
                       class="bi bi-chevron-down text-xs transition-transform duration-200"></i>
                </button>

                <div x-show="produk"
                     x-collapse
                     x-cloak
                     class="bg-gray-100 dark:bg-gray-700 rounded-lg mt-1 overflow-hidden">
                    <a href="{{ route('products.index') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-grid mr-2"></i> Data Produk
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-tags mr-2"></i> Kategori
                    </a>
                </div>
            </li>
        </ul>
        @endif

        {{-- ================= STAFF & MANAGER GUDANG MENU ================= --}}
        @if ($role === 'Staff Gudang' || $role === 'Manajer Gudang')
        <ul x-data="{ stok: false }"
            class="mt-2">
            <li>

                <button @click="stok = !stok"
                        class="w-full flex items-center justify-between px-6 py-3 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">

                    <span class="flex items-center text-sm font-semibold">
                        <i class="bi bi-box-seam mr-3"></i>
                        Stok
                    </span>

                    <i :class="{ 'rotate-180': stok }"
                       class="bi bi-chevron-down text-xs transition-transform duration-200"></i>
                </button>

                <div x-show="stok"
                     x-collapse
                     x-cloak
                     class="bg-gray-100 dark:bg-gray-700 rounded-lg mt-1 overflow-hidden">

                    {{-- Barang Masuk --}}
                    <a href="{{ route('stock-transactions.incoming.index') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-box-arrow-in-down mr-2"></i>
                        Barang Masuk
                    </a>

                    {{-- Barang Keluar --}}
                    <a href="{{ route('stock-transactions.outgoing.index') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-box-arrow-up mr-2"></i>
                        Barang Keluar
                    </a>

                    {{-- Stok Barang (Staff Only) --}}
                    @if ($role === 'Staff Gudang')
                    <a href="{{ route('stok.index') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-clipboard-data mr-2"></i>
                        Stok Barang
                    </a>
                    @endif

                    {{-- Stock Opnames (Manager Only) --}}
                    @if ($role === 'Manajer Gudang')
                    <a href="{{ route('stock-opnames.index') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-journal-check mr-2"></i>
                        Stock Opnames
                    </a>
                    @endif

                </div>

            </li>
        </ul>
        @endif
        {{-- ============================================================= --}}
        <!-- Pengguna -->
        @if ($role === 'Admin')
        <ul x-data="{ pengguna: false }"
            class="mt-2">
            <li>
                <button @click="pengguna = !pengguna"
                        class="w-full flex items-center justify-between px-6 py-3 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                    <span class="flex items-center">
                        <i class="bi bi-people mr-3"></i> Pengguna
                    </span>
                    <i :class="{ 'rotate-180': pengguna }"
                       class="bi bi-chevron-down text-xs transition-transform duration-200"></i>
                </button>

                <div x-show="pengguna"
                     x-collapse
                     x-cloak
                     class="bg-gray-100 dark:bg-gray-700 rounded-lg mt-1 overflow-hidden">
                    <a href="{{ route('users.index') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-person-lines-fill mr-2"></i> Data Pengguna
                    </a>
                </div>
            </li>
        </ul>
        @endif

        <!-- Supplier -->
        @if ($role !== 'Staff Gudang')
        <ul class="mt-2">
            <li class="px-6 py-3">
                <a href="{{ route('suppliers.index') }}"
                   class="flex items-center w-full text-sm font-semibold hover:text-gray-800 dark:hover:text-gray-200">
                    <i class="bi bi-truck mr-3"></i> Suppliers
                </a>
            </li>
        </ul>
        @endif

        <!-- Stock Transactions -->
        <ul class="mt-2">
            <li class="px-6 py-3">
                <a href="{{ route('stock-transactions.index') }}"
                   class="flex items-center w-full text-sm font-semibold hover:text-gray-800 dark:hover:text-gray-200">
                    <i class="bi bi-arrow-left-right mr-3"></i>
                    @if ($role === 'Staff Gudang')
                    Confirm Incoming Stock
                    @else
                    Stock Transactions
                    @endif
                </a>
            </li>
        </ul>

        {{-- ================= STOCK OPNAMES MENU ================= --}}
        @if ($role === 'Admin')
        <ul class="mt-2">
            <li class="px-6 py-3">
                <a href="{{ route('stock-opnames.index') }}"
                   class="flex items-center w-full text-sm font-semibold hover:text-gray-800 dark:hover:text-gray-200">
                    <i class="bi bi-journal-check mr-3"></i> Stock Opnames
                </a>
            </li>
        </ul>
        @endif
        {{-- ======================================================= --}}

        <!-- Reports -->
        @if ($role !== 'Staff Gudang')
        <ul x-data="{ reports: false }"
            class="mt-2">
            <li>
                <!-- Menu Utama Reports -->
                <button @click="reports = !reports"
                        class="w-full flex items-center justify-between px-6 py-3 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                    <span class="flex items-center">
                        <i class="bi bi-bar-chart mr-3"></i> Reports
                    </span>
                    <i :class="{ 'rotate-180': reports }"
                       class="bi bi-chevron-down text-xs transition-transform duration-200"></i>
                </button>

                <!-- Dropdown Reports -->
                <div x-show="reports"
                     x-collapse
                     x-cloak
                     class="bg-gray-100 dark:bg-gray-700 rounded-lg mt-1 overflow-hidden">

                    {{-- Link utama Reports --}}
                    <a href="{{ route('reports.index') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-grid-1x2 mr-2"></i> Dashboard Reports
                    </a>

                    {{-- User Activity Report (Admin Only) --}}
                    @if ($role === 'Admin')
                    <a href="{{ route('reports.user-activity') }}"
                       class="flex items-center px-11 py-2 text-sm text-gray-800 dark:text-gray-200 hover:text-white hover:bg-gray-600 transition-colors">
                        <i class="bi bi-person-lines-fill mr-2"></i> User Activity Report
                    </a>
                    @endif

                </div>
            </li>
        </ul>
        @endif

        {{-- ================= PENGATURAN (ADMIN ONLY) ================= --}}
        @if ($role === 'Admin')
        <ul class="mt-2">
            <li class="px-6 py-3">
                <a href="{{ route('settings.index') }}"
                   class="flex items-center w-full text-sm font-semibold hover:text-gray-800 dark:hover:text-gray-200">
                    <i class="bi bi-gear mr-3"></i> Pengaturan
                </a>
            </li>
        </ul>
        @endif
        {{-- ============================================================= --}}

    </div>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</aside>

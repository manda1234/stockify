<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
        }

        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            background-color: #212529;
            padding-top: 20px;
        }

        .sidebar h4 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            padding: 10px 20px;
            display: block;
            color: #ddd;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #343a40;
            color: #fff;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }

        .submenu a {
            padding-left: 40px;
            font-size: 14px;
        }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar">

    <h4>Sistem Gudang</h4>

    {{-- DASHBOARD --}}
    <a href="{{ route('dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    {{-- PRODUK --}}
    <a data-bs-toggle="collapse" href="#produkMenu">
        <i class="bi bi-box"></i> Produk
    </a>
    <div class="collapse submenu" id="produkMenu">
        <a href="{{ route('products.index') }}">Data Produk</a>
        <a href="{{ route('categories.index') }}">Kategori</a>
        <a href="#">Atribut Produk</a>
        <a href="#">Import / Export</a>
    </div>

    {{-- STOK --}}
    <a data-bs-toggle="collapse" href="#stokMenu">
        <i class="bi bi-archive"></i> Stok
    </a>
    <div class="collapse submenu" id="stokMenu">
        <a href="{{ route('stock-transactions.index') }}">Riwayat Transaksi</a>
        <a href="#">Stock Opname</a>
        <a href="#">Pengaturan Stok Minimum</a>
    </div>

    {{-- SUPPLIER --}}
    <a href="{{ route('suppliers.index') }}">
        <i class="bi bi-truck"></i> Supplier
    </a>

    {{-- PENGGUNA --}}
    <a href="{{ route('users.index') }}">
        <i class="bi bi-people"></i> Pengguna
    </a>

    {{-- LAPORAN --}}
    <a data-bs-toggle="collapse" href="#laporanMenu">
        <i class="bi bi-file-earmark-text"></i> Laporan
    </a>
    <div class="collapse submenu" id="laporanMenu">
        <a href="#">Laporan Stok</a>
        <a href="#">Laporan Transaksi</a>
        <a href="#">Aktivitas Pengguna</a>
    </div>

    {{-- PENGATURAN --}}
    <a href="#">
        <i class="bi bi-gear"></i> Pengaturan
    </a>

    {{-- LOGOUT --}}
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

</div>

{{-- CONTENT --}}
<div class="content">
    @yield('content')
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')

</body>
</html>

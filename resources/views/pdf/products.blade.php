<!DOCTYPE html>
<html>

<head>
    <title>Daftar Produk</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
            font-size: 12px;
        }

        h1 {
            text-align: center;
            margin-bottom: 0;
        }

        .date {
            text-align: right;
            font-size: 12px;
            margin-top: -5px;
        }

        .logo {
            width: 80px;
        }

    </style>
</head>

<body>
    <div style="text-align: center;">
        <img src="{{ public_path('images/stockify-logo.png') }}"
             class="logo"
             alt="Logo">
    </div>

    <h1>Daftar Produk</h1>
    <p class="date">Tanggal: {{ date('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>SKU</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->category->name ?? '-' }}</td>
                <td>{{ $p->supplier->name ?? '-' }}</td>
                <td>{{ $p->sku }}</td>
                <td>{{ number_format($p->purchase_price, 0, ',', '.') }}</td>
                <td>{{ number_format($p->selling_price, 0, ',', '.') }}</td>
                <td>{{ $p->stock }}</td>
                <td>{{ $p->minimum_stock }}</td>
                <td>{{ $p->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>

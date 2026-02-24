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
        }

        h1 {
            text-align: center;
        }

        .date {
            text-align: right;
            font-size: 12px;
            margin-top: -10px;
        }

    </style>
</head>

<body>
    <img src="{{ public_path('images/stockify-logo.png') }}"
         width="100"
         alt="Logo">
    <h1>Daftar Produk</h1>
    <p class="date">Tanggal: {{ date('d-m-Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->stock }}</td>
                <td>{{ $p->category->name ?? '-' }}</td>
                <td>{{ $p->supplier->name ?? '-' }}</td>
                <td>{{ $p->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>

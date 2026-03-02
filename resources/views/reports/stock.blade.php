<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Stok</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .info {
            margin-top: 5px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th {
            background-color: #f2f2f2;
            padding: 6px;
            text-align: center;
        }

        td {
            padding: 6px;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 15px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            font-size: 10px;
            text-align: right;
        }

    </style>
</head>

<body>

    <div class="header">
        <div class="title">LAPORAN STOK BARANG</div>
        <div class="info">
            Periode: {{ $start ?? '-' }} s/d {{ $end ?? '-' }} <br>
            Dicetak pada: {{ now()->format('d-m-Y H:i') }} <br>
            Dicetak oleh: {{ auth()->user()->name }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Stok Saat Ini</th>
                <th>Minimum Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php
            $totalItem = 0;
            @endphp

            @foreach($data as $index => $item)
            @php
            $totalItem += $item->current_stock;
            $status = $item->current_stock <= $item->minimum_stock ? 'Menipis' : 'Aman';
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td class="text-center">{{ $item->current_stock }}</td>
                    <td class="text-center">{{ $item->minimum_stock }}</td>
                    <td class="text-center">{{ $status }}</td>
                </tr>
                @endforeach
        </tbody>
    </table>

    <div class="summary">
        Total Item Stok: {{ $totalItem }}
    </div>

    <div class="footer">
        Stockify Inventory System
    </div>

</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 6px;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        td {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }

    </style>
</head>

<body>

    <h2>{{ $title }}</h2>

    <div class="periode">
        Periode:
        {{ $start ?? '-' }} s/d {{ $end ?? '-' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th class="text-left">Produk</th>
                <th>Jumlah</th>
                <th>User</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $trx)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-left">{{ $trx->product->name ?? '-' }}</td>
                <td>{{ $trx->quantity }}</td>
                <td>{{ $trx->user->name ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->date)->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}
    </div>

</body>

</html>

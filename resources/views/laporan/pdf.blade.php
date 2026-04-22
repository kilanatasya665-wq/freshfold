<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 5px;
            text-align: center;
        }
    </style>
</head>
<body>

<h3 style="text-align:center;">Laporan Transaksi Laundry</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Customer</th>
            <th>Service</th>
            <th>Total</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksis as $i => $t)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $t->customer->nama_customer ?? '-' }}</td>
            <td>{{ $t->service->nama_layanan ?? '-' }}</td>
            <td>Rp {{ number_format($t->total,0,',','.') }}</td>
            <td>{{ $t->created_at->format('d-m-Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Produk</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th{
            background:#e9ecef;
        }

        th, td{
            border:1px solid black;
            padding:8px;
            text-align:center;
        }

        h2{
            text-align:center;
        }

    </style>

</head>
<body>

<h2>Laporan Stok Produk</h2>

<p style="text-align:right;">
    Dicetak:
    {{ now()->format('d-m-Y H:i') }}
</p>

<table>

    <thead>

        <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Produk</th>
            <th>SKU</th>
            <th>Ukuran</th>
            <th>Warna</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Nilai Stok</th>
        </tr>

    </thead>

    <tbody>

@php
    $no = 1;
    $totalNilai = 0;
@endphp

@foreach($produk as $p)

    @foreach($p->varians as $v)

    <tr>
        <td>{{ $no++ }}</td>

        <td>{{ $p->kategori->nama_kategori }}</td>

        <td>{{ $p->nama_produk }}</td>

        <td>{{ $v->sku }}</td>

        <td>{{ $v->ukuran }}</td>

        <td>{{ $v->warna }}</td>

        <td>
            Rp{{ number_format($p->harga,0,',','.') }}
        </td>

        <td>{{ $v->stok }}</td>

        <td>
            Rp{{ number_format($p->harga * $v->stok,0,',','.') }}
        </td>
    </tr>

    @php
$totalNilai += $p->harga * $v->stok;
@endphp

    @endforeach

@endforeach

    </tbody>



</table>


<h4 style="margin-top:20px; text-align:right;">
    Total Nilai Inventori :
    Rp{{ number_format($totalNilai,0,',','.') }}
</h4>

</body>
</html>
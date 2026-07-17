<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ZulfiEka Collection</title>
</head>
<body>
    <h1>Laporan Stok Barang</h1>
    <table border="1" cellpading="10">
        <tr>
            <th>No.</th>
            <th>Nama Produk</th>
            <th>Ukuran</th>
            <th>Warna</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
    
            @foreach($produk as $p)

        @foreach($p->varians as $v)

        <tr>

            <td>{{ $index + 1 }}</td>
            <td>{{ $p->nama_produk }}</td>

            <td>{{ $v->ukuran }}</td>

            <td>{{ $v->warna }}</td>

            <td>{{ $p->varians->sum('stok') }}</td>

        </tr>

        @endforeach

    @endforeach
    </table>
</body>
</html>
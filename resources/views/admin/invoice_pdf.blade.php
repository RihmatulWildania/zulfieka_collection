<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:12px;
}

h1,h2,h3{
    margin:0;
}

.header{
    text-align:center;
    margin-bottom:20px;
}

.section{
    margin-top:15px;
}

.info-table{
    width:100%;
}

.info-table td{
    padding:4px;
    vertical-align:top;
}

.product-table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

.product-table th,
.product-table td{
    border:1px solid #000;
    padding:6px;
}

.product-table th{
    background:#eee;
}

.total{
    margin-top:15px;
    width:40%;
    margin-left:auto;
}

.total td{
    padding:5px;
}

.footer{
    text-align:center;
    margin-top:30px;
}

</style>

</head>
<body>

<div class="header">

    <h2>ZULFIEKA COLLECTION</h2>

    <h3>INVOICE PESANAN</h3>

</div>

<hr>

<table class="info-table">

<tr>
    <td width="180">Kode Pesanan</td>
    <td>: {{ $order->order_code }}</td>
</tr>

<tr>
    <td><strong>Nomor Resi</strong></td>
    <td>{{ $order->nomor_resi ?? '-' }}</td>
</tr>

<tr>
    <td>Tanggal Pesanan</td>
    <td>: {{ $order->created_at->format('d-m-Y H:i') }}</td>
</tr>

</table>

<div class="section">

    <h4>DATA PEMBELI</h4>

    <table class="info-table">

        <tr>
            <td width="180">Nama Pembeli</td>
            <td>: {{ $order->nama_pembeli }}</td>
        </tr>

        <tr>
            <td>Email</td>
            <td>: {{ $order->email ?? '-' }}</td>
        </tr>

        <tr>
            <td>No HP</td>
            <td>: {{ $order->phone }}</td>
        </tr>

    </table>

</div>

<div class="section">

    <h4>ALAMAT PENGIRIMAN</h4>

    <p>
        {{ $order->alamat }}
    </p>

</div>

<div class="section">

    <h4>INFORMASI PESANAN</h4>

    <table class="info-table">

        <tr>
            <td width="180">Status Pesanan</td>
            <td>: {{ ucfirst($order->status) }}</td>
        </tr>

        <tr>
            <td>Status Pembayaran</td>
            <td>: {{ ucfirst($order->payment_status) }}</td>
        </tr>

        <tr>
            <td>Kurir</td>
            <td>: {{ $order->kurir ?? '-' }}</td>
        </tr>

        <tr>
            <td>Layanan Kurir</td>
            <td>: {{ $order->layanan_kurir ?? '-' }}</td>
        </tr>

        <tr>
            <td>Nomor Resi</td>
            <td>: {{ $order->nomor_resi ?? '-' }}</td>
        </tr>

    </table>

</div>

<div class="section">

    <h4>DETAIL ITEM PESANAN</h4>

    <table class="product-table">

        <thead>

            <tr>

                <th>Produk</th>
                <th>SKU</th>
                <th>Ukuran</th>
                <th>Warna</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>

            </tr>

        </thead>

        <tbody>

        @foreach($order->items as $item)

            <tr>

                <td>
                    {{ $item->nama_produk }}
                </td>

                <td>
                    {{ $item->sku }}
                </td>

                <td>
                    {{ $item->ukuran }}
                </td>

                <td>
                    {{ $item->warna }}
                </td>

                <td>
                    {{ $item->qty }}
                </td>

                <td>

                    Rp{{ number_format(
                        $item->harga,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

                <td>

                    Rp{{ number_format(
                        $item->subtotal,
                        0,
                        ',',
                        '.'
                    ) }}

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

<table class="total">

<tr>
    <td>Subtotal</td>
    <td>
        Rp{{ number_format($order->subtotal,0,',','.') }}
    </td>
</tr>

<tr>
    <td>Ongkir</td>
    <td>
        Rp{{ number_format($order->ongkir,0,',','.') }}
    </td>
</tr>

<tr>
    <td><strong>Total</strong></td>
    <td>
        <strong>
            Rp{{ number_format($order->total,0,',','.') }}
        </strong>
    </td>
</tr>

</table>

<div class="footer">

    <hr>

    <p>
        Terima kasih telah berbelanja di
        <strong>ZULFIEKA COLLECTION</strong>
    </p>

</div>

</body>
</html>
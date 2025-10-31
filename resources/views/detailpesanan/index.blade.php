<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan</title>
</head>
<body>
    <h1>Daftar Detail Pesanan</h1>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>ID Pesanan</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
        @foreach ($detailPesanans as $d)
        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->pesanan_id }} ({{ $d->pesanan->pelanggan->nama }})</td>
            <td>{{ $d->produk->nama_produk }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>

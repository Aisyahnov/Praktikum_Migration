<!DOCTYPE html>
<html>
<head>
    <title>Data Pesanan</title>
</head>
<body>
    <h1>Daftar Pesanan</h1>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>Tanggal Pesan</th>
            <th>Status</th>
        </tr>
        @foreach ($pesanans as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->pelanggan->nama }}</td>
            <td>{{ $p->tanggal_pesan }}</td>
            <td>{{ ucfirst($p->status) }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>

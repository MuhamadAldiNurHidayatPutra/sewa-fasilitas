<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Barang</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 6px; text-align: center; }
        th { background-color: #f0f0f0; }
        h1 { text-align: center; font-size: 18px; }
    </style>
</head>
<body>
    <h1>Laporan Peminjaman Barang</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>NIK</th>
                <th>No HP</th>
                <th>Barang Dipinjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Diterima</th>
                <th>Tanggal Kembali</th>               
                <th>Status</th>                
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->user->nik }}</td>
                    <td>{{ $item->user->no_hp }}</td>
                    <td>
                        @foreach($item->details as $d)
                            {{ $d->asset->nama }} ({{ $d->jumlah }})<br>
                        @endforeach
                    </td>
                    <td>{{ $item->tanggal_pinjam }}</td>
                    <td>{{ $item->tanggal_diterima ?? '-' }}</td>
                    <td>{{ $item->tanggal_kembali ?? '-' }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
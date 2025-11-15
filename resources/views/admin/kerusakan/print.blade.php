<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kerusakan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Kerusakan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Asset</th>
                <th>Fasilitas</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Diperbaiki Oleh</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kerusakans as $i => $k)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $k->asset->nama ?? '-' }}</td>
                    <td>{{ $k->fasilitas->nama ?? '-' }}</td>
                    <td>{{ $k->deskripsi }}</td>
                    <td>{{ ucfirst($k->status) }}</td>
                    <td>{{ $k->diperbaiki_oleh ?? '-' }}</td>
                    <td>{{ $k->created_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
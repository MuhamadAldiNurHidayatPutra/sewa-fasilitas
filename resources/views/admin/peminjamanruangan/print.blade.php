<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Ruangan</title>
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
    <h1>Laporan Peminjaman Ruangan</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Ruangan</th>
                <th>Nama Acara</th>
                <th>Kategori</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Fasilitas Tambahan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->fasilitas->nama }}</td>
                    <td>{{ $item->nama_acara }}</td>
                    <td>{{ $item->kategori?->nama ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M Y H:i') }}</td>
                    <td>{{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y H:i') : '-' }}</td>
                    <td>
                        @if($item->assets && $item->assets->count() > 0)
                            @foreach($item->assets as $asset)
                                {{ $asset->nama }} ({{ $asset->pivot->jumlah }})<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <span class="status {{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
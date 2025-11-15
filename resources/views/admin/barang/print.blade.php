<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            margin: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        table, th, td { 
            border: 1px solid #000; 
        }
        th, td { 
            padding: 8px; 
        }
        th { 
            background-color: #f2f2f2; 
            text-align: center;
        }
        td { 
            vertical-align: top;
        }
        td.center { 
            text-align: center; 
        }
    </style>
</head>
<body>
    <h2>Daftar Barang</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Tahun Pembelian</th>
                <th>Kondisi</th>
                <th>Lokasi</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $index => $b)
            <tr>
                <td class="center">{{ $index + 1 }}</td>
                <td>{{ $b->kode_barang }}</td>
                <td>{{ $b->nama }}</td>              
                <td class="center">{{ $b->jumlah }}</td>
                <td class="right">{{ number_format($b->harga, 0, ',', '.') }}</td>
                <td class="center">{{ $b->tahun_pembelian }}</td>
                <td>{{ $b->kondisi }}</td>
                <td>{{ $b->lokasi }}</td>
                <td>{{ $b->deskripsi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
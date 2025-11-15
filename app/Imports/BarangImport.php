<?php

namespace App\Imports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class BarangImport implements ToModel, WithHeadingRow, WithEvents
{
    protected $lokasi;

    // public function __construct($lokasi = null)
    // {
    //     $this->lokasi = $lokasi; 
    // }

    public function headingRow(): int
    {
        return 5; // header tabel harus ada di baris ke-5
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function(BeforeSheet $event) {
                $this->lokasi = $event->getSheet()->getTitle();
            },
        ];
    }

    public function model(array $row)
    {   
        if (empty($row['nama_barang'])) {
            return null;
        }

        $harga = $row['nilai_rp'] ?? 0;

        if ($harga instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
            $harga = $harga->getPlainText();
        }

        $harga = preg_replace('/[^0-9]/', '', $harga);
        $harga = $harga !== '' ? (int) $harga : 0;

        return new Asset([
            'kode_barang'     => $row['kode_barang'] ?? null,
            'nama'            => $row['nama_barang'],
            'merk'            => $row['merk_seri'] ?? null, 
            'deskripsi'       => $row['keterangan'] ?? null,
            'jumlah'          => $row['jumlah_unit'] ?? null,
            'stok'            => $row['jumlah_unit'] ?? null,
            'tahun_pembelian' => $row['tahun_pembelian'] ?? null,
            'harga'           => $harga,
            'lokasi'          => $this->lokasi,
            'kategori'        => $row['kategori'],
            'kondisi'         => $row['kondisi'] ?? 'baik',
            'status'          => 'tersedia', 
            'foto'            => $row['foto'] ?? null,
        ]);
    }
}
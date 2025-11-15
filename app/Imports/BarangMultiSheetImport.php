<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class BarangMultiSheetImport implements WithMultipleSheets
{
    // public function sheets(): array
    // {
    //     return [
    //         0 => new BarangImport("Bu Ani"),
    //         1 => new BarangImport("Sekretariat"),
    //         2 => new BarangImport("Area Depan Lobby"),
    //         3 => new BarangImport("Area Dalam Lobby"),
    //         4 => new BarangImport("Ruang Kelas 1"),
    //         5 => new BarangImport("Ruang Kelas 2"),
    //         6 => new BarangImport("Multimedia 1"),
    //         7 => new BarangImport("Multimedia 2"),
    //         8 => new BarangImport("Creative Corner 1"),
    //         9 => new BarangImport("Creative Corner 2"),
    //         10 => new BarangImport("Mushola Wanita"),
    //         11 => new BarangImport("Toilet Wanita Lantai 1"),
    //         12 => new BarangImport("Mushola Pria"),
    //         13 => new BarangImport("Toilet Pria Lantai 1"),
    //         14 => new BarangImport("Ruang Jaringan"),
    //         15 => new BarangImport("Area Luar Hall"),
    //         16 => new BarangImport("Convention Hall"),
    //         17 => new BarangImport("Workshop"),
    //         18 => new BarangImport("Ruang Kebersihan (basement)"),
    //         19 => new BarangImport("Ruang Kepala UPT"),
    //         20 => new BarangImport("Ruang Studio Foto"),
    //         21 => new BarangImport("Ruang Musik"),
    //         22 => new BarangImport("Aset Kamera (sekretariat)"),
    //         23 => new BarangImport("Ruang CCTV"),
    //         24 => new BarangImport("Working Space (CMS)"),
    //         25 => new BarangImport("Ruang Security"),
    //         26 => new BarangImport("Stopover"),
    //         27 => new BarangImport("Ruang Koordinator Gedung"),
    //         28 => new BarangImport("Kendaraan"),
    //         29 => new BarangImport("Community Center"),
    //     ];
    // }

    public function sheets(): array
    {
        $sheets = [];
        for ($i = 0; $i < 30; $i++) { 
            $sheets[$i] = new BarangImport();
        }
        return $sheets;
    }
}

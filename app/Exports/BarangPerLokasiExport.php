<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Models\Asset;

class BarangPerLokasiExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        $lokasis = Asset::select('lokasi')->distinct()->get()->pluck('lokasi');
        $sheets = [];

        foreach ($lokasis as $lokasi) {
            $sheets[] = new BarangExport($lokasi);
        }

        return $sheets;
    }
}

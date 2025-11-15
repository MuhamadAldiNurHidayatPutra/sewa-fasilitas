<?php

namespace App\Exports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class BarangExport implements FromCollection, WithTitle, WithMapping, WithEvents, WithCustomStartCell
{
    protected $lokasi;
    protected $no;

    public function __construct($lokasi)
    {
        $this->lokasi = $lokasi;
        $this->no = 1; 
    }

    public function collection()
    {
        return Asset::where('lokasi', $this->lokasi)->get();
    }

    public function title(): string
    {
        return substr($this->lokasi ?: 'Tanpa Lokasi', 0, 31);
    }

    public function map($asset): array
    {
        return [
            $this->no++,
            $asset->kode_barang ?? '',
            $asset->nama ?? '',
            $asset->tahun_pembelian ?? '',
            $asset->harga ?? '',
            $asset->kondisi ?? '',
            $asset->jumlah ?? '',
            $asset->deskripsi ?? '',
            $asset->kategori ?? ''
        ];
    }

    public function startCell(): string
    {
        return 'A6';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->setCellValue('A2', 'DATA INVENTARISIR BARANG CIMAHI TECHNOPARK');
                $sheet->mergeCells('A2:I2');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A2')->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A3', 'Lokasi: ' . ($this->lokasi ?: 'Tanpa Lokasi'));
                $sheet->mergeCells('A3:I3');
                $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(12);

                $lastUpdate = Asset::where('lokasi', $this->lokasi)->latest('updated_at')->first();
                $tanggal = $lastUpdate ? $lastUpdate->updated_at->format('d F Y') : '-';
                $sheet->setCellValue('A4', 'Tanggal Update: ' . $tanggal);
                $sheet->mergeCells('A4:I4');
                $sheet->getStyle('A4')->getFont()->setItalic(true)->setSize(11);

                $sheet->fromArray([
                    'NO','KODE BARANG','NAMA BARANG','TAHUN PEMBELIAN','NILAI',
                    'KONDISI','JUMLAH','KETERANGAN','KATEGORI'
                ], null, 'A5');

                $sheet->getStyle('A5:I5')->getFont()->setBold(true);
                $sheet->getStyle('A5:I5')->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                foreach(range('A','I') as $col){
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $sheet->getStyle('A5:I' . $sheet->getHighestRow())
                      ->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                      ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            },
        ];
    }
}
<?php

namespace App\Exports;

use App\Models\PeminjamanBarangDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Carbon\Carbon;

class PeminjamanBarangExport implements FromCollection, WithMapping, WithEvents, WithCustomStartCell
{
    protected $no;

    public function __construct()
    {
        $this->no = 1;
    }

    public function collection()
    {
        return PeminjamanBarangDetail::with(['asset', 'peminjaman.user'])->get();
    }

    public function map($detail): array
    {
        return [
            $this->no++,
            $detail->asset->nama ?? '',
            $detail->jumlah ?? '',
            $detail->peminjaman->tanggal_pinjam ? Carbon::parse($detail->peminjaman->tanggal_pinjam)->format('d F Y') : '',
            $detail->peminjaman->tanggal_kembali ? Carbon::parse($detail->peminjaman->tanggal_kembali)->format('d F Y') : '',
            $detail->peminjaman->user->name ?? '',
            $detail->peminjaman->status ?? ''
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

                $sheet->setCellValue('A2', 'DATA PEMINJAMAN BARANG CIMAHI TECHNOPARK');
                $sheet->mergeCells('A2:G2');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A2')->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $sheet->fromArray([
                    'NO', 'NAMA BARANG', 'JUMLAH DIPINJAM', 
                    'TANGGAL PINJAM', 'TANGGAL KEMBALI', 
                    'PEMINJAM', 'STATUS'
                ], null, 'A5');

                $sheet->getStyle('A5:G5')->getFont()->setBold(true);
                $sheet->getStyle('A5:G5')->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                foreach(range('A','G') as $col){
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $sheet->getStyle('A5:G' . $sheet->getHighestRow())
                      ->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                      ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }
        ];
    }
}
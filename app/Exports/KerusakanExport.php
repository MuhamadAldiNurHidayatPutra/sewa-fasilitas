<?php

namespace App\Exports;

use App\Models\Kerusakan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class KerusakanExport implements FromCollection, WithMapping, WithEvents, WithCustomStartCell
{
    protected $no;

    public function __construct()
    {
        $this->no = 1;
    }

    public function collection()
    {
        return Kerusakan::with(['user', 'fasilitas', 'asset'])->get();
    }

    public function map($kerusakan): array
    {
        return [
            $this->no++,
            $kerusakan->user->name ?? '',
            $kerusakan->fasilitas->nama ?? '',
            $kerusakan->asset->nama ?? '',
            $kerusakan->deskripsi ?? '',
            $kerusakan->status ?? '',
            $kerusakan->diperbaiki_oleh ?? '',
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

                $sheet->setCellValue('A2', 'DATA KERUSAKAN CIMAHI TECHNOPARK');
                $sheet->mergeCells('A2:G2');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A2')->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                      ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                $sheet->fromArray([
                    'NO', 'NAMA PELAPOR', 'FASILITAS', 'ASSET', 'DESKRIPSI', 
                    'STATUS', 'DIPERBAIKI OLEH'
                ], null, 'A5');

                $sheet->getStyle('A5:G5')->getFont()->setBold(true);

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
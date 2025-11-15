<?php

namespace App\Exports;

use App\Models\PeminjamanRuangan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Carbon\Carbon;

class PeminjamanRuanganExport implements FromCollection, WithMapping, WithEvents, WithCustomStartCell
{
    protected $no;

    public function __construct()
    {
        $this->no = 1;
    }

    public function collection()
    {
        return PeminjamanRuangan::with(['user', 'fasilitas', 'kategori', 'assets'])->get();
    }

    public function map($peminjaman): array
    {
        $fasilitasTambahan = $peminjaman->assets->map(function($asset){
            return $asset->nama . ' (' . $asset->pivot->jumlah . ')';
        })->implode(', ');

        return [
            $this->no++,
            $peminjaman->user->name ?? '',
            $peminjaman->fasilitas->nama ?? '',
            $peminjaman->nama_acara ?? '',
            $peminjaman->kategori->nama ?? '',
            $peminjaman->tanggal_mulai ? Carbon::parse($peminjaman->tanggal_mulai)->format('d F Y') : '',
            $peminjaman->tanggal_selesai ? Carbon::parse($peminjaman->tanggal_selesai)->format('d F Y') : '',
            $fasilitasTambahan,
            $peminjaman->kondisi_awal ?? '',
            $peminjaman->kondisi_akhir ?? '',
            $peminjaman->status ?? ''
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

                $sheet->setCellValue('A2', 'DATA PEMINJAMAN RUANGAN CIMAHI TECHNOPARK');
                $sheet->mergeCells('A2:K2');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A2')->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                $sheet->fromArray([
                    'NO', 'PEMINJAM', 'FASILITAS', 'NAMA ACARA', 'KATEGORI', 
                    'TANGGAL MULAI', 'TANGGAL SELESAI','FASILITAS TAMBAHAN (JUMLAH)', 'KONDISI AWAL', 'KONDISI AKHIR', 'STATUS'
                ], null, 'A5');

                $sheet->getStyle('A5:K5')->getFont()->setBold(true);
                $sheet->getStyle('A5:K5')->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

                foreach(range('A','K') as $col){
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $sheet->getStyle('A5:K' . $sheet->getHighestRow())
                      ->getAlignment()
                      ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                      ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }
        ];
    }
}
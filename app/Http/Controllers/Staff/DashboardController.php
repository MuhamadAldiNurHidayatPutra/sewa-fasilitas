<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanBarang;

class DashboardController extends Controller
{
    public function index()
    {
        $ruangan = PeminjamanRuangan::with(['user', 'fasilitas'])->get();
        $barang  = PeminjamanBarang::with(['user', 'details.asset'])->get();

        $semuaPeminjaman = $ruangan->toBase()->concat($barang->toBase());

        $statusCounts = [
            'pending'      => $semuaPeminjaman->where('status', 'pending')->count(),
            'disetujui'    => $semuaPeminjaman->where('status', 'disetujui')->count(),
            'dipinjam'     => $semuaPeminjaman->whereIn('status', ['dipinjam', 'digunakan'])->count(),
            'dikembalikan' => $semuaPeminjaman->whereIn('status', ['dikembalikan', 'selesai'])->count(),
        ];

        $riwayatRuangan = $ruangan->map(fn($p) => [
            'tipe'         => 'Ruangan',
            'nama_peminjam'=> $p->user->name ?? '-',
            'nama'         => $p->fasilitas->nama ?? '-',
            'status'       => $p->status,
            'created_at'   => $p->created_at,
        ])->toBase();

        $riwayatBarang = $barang->map(fn($p) => [
            'tipe'         => 'Barang',
            'nama_peminjam'=> $p->user->name ?? '-',
            'nama'         => $p->details->map(fn($d) => $d->asset->nama ?? '-')->join(', ') ?: '-',
            'status'       => $p->status,
            'created_at'   => $p->created_at,
        ])->toBase();

        $riwayatPeminjaman = $riwayatRuangan
            ->concat($riwayatBarang)
            ->sortByDesc('created_at')
            ->values();

        return view('staff.dashboard', compact('riwayatPeminjaman', 'statusCounts'));
    }
}
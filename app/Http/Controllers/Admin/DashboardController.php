<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanBarang;
use App\Models\Kerusakan;
use App\Models\Fasilitas;
use App\Models\Asset;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $ruangan = PeminjamanRuangan::with('user','fasilitas')->get()->map(fn($p) => [
            'tipe' => 'Ruangan',
            'nama_peminjam' => $p->user->name ?? '-',
            'nama' => $p->fasilitas->nama ?? '-',
            'status' => $p->status,
            'created_at' => $p->created_at,
        ]);

        $barang = PeminjamanBarang::with('user','details.asset')->get()->map(fn($p) => [
            'tipe' => 'Barang',
            'nama_peminjam' => $p->user->name ?? '-',
            'nama' => $p->details->pluck('asset.nama')->join(', ') ?: '-',
            'status' => $p->status,
            'created_at' => $p->created_at,
        ]);

        $riwayatPeminjaman = $ruangan
            ->concat($barang)
            ->sortByDesc('created_at')
            ->values();

        $stats = [
            'peminjaman_barang' => $barang->count(),
            'peminjaman_ruangan'=> $ruangan->count(),
            'jumlah_kerusakan' => Kerusakan::count(),
            'total_barang' => Asset::count(),
            'total_ruangan' => Fasilitas::count(),
            'total_user' => User::count(),
        ];

        return view('admin.dashboard', compact('riwayatPeminjaman', 'stats'));
    }
}
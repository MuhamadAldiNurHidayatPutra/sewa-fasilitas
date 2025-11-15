<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanBarang;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $ruangan = PeminjamanRuangan::with('fasilitas')
            ->where('user_id', Auth::id())
            ->get()
            ->map(fn($p) => [
                'tipe' => 'Ruangan',
                'nama' => $p->fasilitas->nama ?? '-',
                'acara' => $p->nama_acara,
                'tanggal_mulai' => $p->tanggal_mulai,
                'tanggal_selesai' => $p->tanggal_selesai,
                'status' => $p->status,
            ]);

        $barang = PeminjamanBarang::with('details.asset')
            ->where('user_id', Auth::id())
            ->get()
            ->map(fn($p) => [
                'tipe' => 'Barang',
                'nama' => $p->details->pluck('asset.nama')->join(', ') ?: '-', 
                'acara' => $p->nama_acara ?? '-',
                'tanggal_mulai' => $p->tanggal_pinjam,
                'tanggal_selesai' => $p->tanggal_kembali,
                'status' => $p->status,
            ]);

        $riwayat = $ruangan
            ->concat($barang)
            ->sortByDesc('created_at')
            ->values();

        $stats = [
            'total' => $ruangan->count() + $barang->count(),
            'pending' => $ruangan->where('status','pending')->count() + $barang->where('status','pending')->count(),
            'disetujui' => $ruangan->where('status','disetujui')->count() + $barang->where('status','disetujui')->count(),
            'selesai' => $ruangan->where('status','selesai')->count() + $barang->where('status','dikembalikan')->count(),
            'dikembalikan' => $ruangan->where('status','dikembalikan')->count() + $barang->where('status','dikembalikan')->count(),
            'digunakan' => $ruangan->where('status','digunakan')->count() + $barang->where('status','digunakan')->count(),
            'dipinjam' => $ruangan->where('status','dipinjam')->count() + $barang->where('status','dipinjam')->count(),
        ];
        

        return view('user.dashboard', compact('riwayat','stats'));
    }
}
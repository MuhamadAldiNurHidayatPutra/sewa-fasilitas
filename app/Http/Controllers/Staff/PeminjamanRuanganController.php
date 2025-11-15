<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeminjamanRuangan;

class PeminjamanRuanganController extends Controller
{
    public function index(Request $request)
    {
        $query = PeminjamanRuangan::with(['user','fasilitas','kategori','assets']);

        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }

        $peminjaman = $query->orderBy('tanggal_mulai', 'desc')->get();

        return view('staff.peminjamanruangan.index', compact('peminjaman'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = PeminjamanRuangan::with('assets')->findOrFail($id);
        $statusBaru = $request->status;

        if ($statusBaru === 'digunakan') {
            if ($peminjaman->status !== 'disetujui') {
                return back()->with('error', 'Peminjaman belum disetujui.');
            }

            $request->validate([
                'kondisi_awal' => 'required|in:baik,rusak',
                'foto_awal' => 'nullable|image|max:2048',
            ]);

            $peminjaman->status = 'digunakan';
            $peminjaman->kondisi_awal = $request->kondisi_awal;

            if ($request->hasFile('foto_awal')) {
                $path = $request->file('foto_awal')->store('peminjaman', 'public');
                $peminjaman->foto_awal = $path;
            }

            $peminjaman->save();

            if ($peminjaman->fasilitas) {
                $peminjaman->fasilitas->status = 'digunakan';
                $peminjaman->fasilitas->save();
            }

            // 🔁 Kurangi stok fasilitas tambahan (jika ada)
            foreach ($peminjaman->assets as $asset) {
                $jumlah = $asset->pivot->jumlah ?? 0;

                if ($jumlah > 0) {
                    if ($asset->stok < $jumlah) {
                        return back()->with('error', 'Stok ' . $asset->nama . ' tidak mencukupi (tersisa ' . $asset->stok . ')');
                    }

                    $asset->stok -= $jumlah;
                    if ($asset->stok < 0) $asset->stok = 0;
                    $asset->save();
                }
            }

            return back()->with('success', 'Peminjaman ruangan berhasil diterima dan stok fasilitas dikurangi.');
        }

        elseif ($statusBaru === 'selesai') {
            if ($peminjaman->status !== 'digunakan') {
                return back()->with('error', 'Peminjaman belum dalam status dipinjam.');
            }

            $request->validate([
                'kondisi_akhir' => 'required|in:baik,rusak',
                'foto_akhir' => 'nullable|image|max:2048',
                'keterangan' => 'nullable|string',
            ]);

            $peminjaman->status = 'selesai';
            $peminjaman->kondisi_akhir = $request->kondisi_akhir;
            $peminjaman->keterangan = $request->keterangan;

            if ($request->hasFile('foto_akhir')) {
                $path = $request->file('foto_akhir')->store('peminjaman', 'public');
                $peminjaman->foto_akhir = $path;
            }

            $peminjaman->save();

            if ($peminjaman->fasilitas) {
                $peminjaman->fasilitas->status = 'tersedia';
                $peminjaman->fasilitas->save();
            }

            // 🔁 Tambahkan stok fasilitas tambahan kembali (jika ada)
            foreach ($peminjaman->assets as $asset) {
                $jumlah = $asset->pivot->jumlah ?? 0;

                if ($jumlah > 0) {
                    $asset->stok += $jumlah;
                    if ($asset->stok > $asset->jumlah) {
                        $asset->stok = $asset->jumlah;
                    }
                    $asset->save();
                }
            }

            return back()->with('success', 'Peminjaman ruangan selesai dan stok fasilitas dikembalikan.');
        }

        // Status lain (disetujui, ditolak, dll.)
        $peminjaman->status = $statusBaru ?? $peminjaman->status;
        $peminjaman->save();

        return back()->with('success', 'Status peminjaman berhasil diperbarui.');
    }
}
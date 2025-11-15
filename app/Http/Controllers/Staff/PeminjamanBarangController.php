<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeminjamanBarang;

class PeminjamanBarangController extends Controller
{
    public function index(Request $request)
    {
        $query = PeminjamanBarang::with(['user', 'details.asset']);

        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }

        $peminjaman = $query->orderBy('tanggal_pinjam', 'desc')->get();

        $peminjamanData = $peminjaman->map(fn($p) => [
            'id' => $p->id,
            'nama_peminjam' => $p->user->name,
            'nik' => $p->user->nik,
            'no_hp' => $p->user->no_hp,
            'email' => $p->user->email,
            'alamat' => $p->user->alamat,
            'tanggal_pinjam' => $p->tanggal_pinjam,
            'tanggal_kembali' => $p->tanggal_kembali,
            'tanggal_diterima' => $p->tanggal_diterima,
            'status' => $p->status,
            'kondisi_awal' => $p->kondisi_awal,
            'kondisi_akhir' => $p->kondisi_akhir,
            'foto_awal' => $p->foto_awal,
            'foto_akhir' => $p->foto_akhir,
            'assets' => $p->details->map(fn($d) => [
                'nama' => $d->asset->nama,
                'jumlah' => $d->jumlah,
            ]),
        ]);

        return view('staff.peminjamanbarang.index', [
            'peminjaman' => $peminjaman,
            'peminjamanData' => $peminjamanData,
        ]);
    }

    public function update(Request $request, $id)
    {
        $peminjaman = PeminjamanBarang::with('details.asset')->findOrFail($id);
        $statusBaru = $request->input('status');

        if ($statusBaru === 'dipinjam') {
            if ($peminjaman->status !== 'disetujui') {
                return back()->with('error', 'Peminjaman belum disetujui.');
            }

            $request->validate([
                'kondisi_awal' => 'required|in:baik,rusak',
                'foto_awal' => 'nullable|image|max:2048',
            ]);

            $peminjaman->status = 'dipinjam';
            $peminjaman->kondisi_awal = $request->kondisi_awal;

            if ($request->hasFile('foto_awal')) {
                $peminjaman->foto_awal = $request->file('foto_awal')->store('peminjamanbarang', 'public');
            }

            $peminjaman->tanggal_diterima = now();
            $peminjaman->save();

            // 🔁 Kurangi stok setiap barang yang dipinjam
            foreach ($peminjaman->details as $detail) {
                $asset = $detail->asset;
                if (!$asset) continue;

                if ($asset->stok < $detail->jumlah) {
                    return back()->with('error', 'Stok ' . $asset->nama . ' tidak mencukupi (tersisa ' . $asset->stok . ')');
                }

                $asset->stok -= $detail->jumlah;
                if ($asset->stok < 0) $asset->stok = 0;
                $asset->save();
            }

            return back()->with('success', 'Barang berhasil diterima dan stok telah dikurangi.');
        }

        elseif ($statusBaru === 'dikembalikan') {
            if ($peminjaman->status !== 'dipinjam') {
                return back()->with('error', 'Barang belum dalam status dipinjam.');
            }

            $request->validate([
                'kondisi_akhir' => 'required|in:baik,rusak',
                'foto_akhir' => 'nullable|image|max:2048',
            ]);

            $peminjaman->status = 'dikembalikan';
            $peminjaman->kondisi_akhir = $request->kondisi_akhir;

            if ($request->hasFile('foto_akhir')) {
                $peminjaman->foto_akhir = $request->file('foto_akhir')->store('peminjamanbarang', 'public');
            }

            $peminjaman->tanggal_diterima = now();
            $peminjaman->save();

            // 🔁 Tambahkan stok kembali
            foreach ($peminjaman->details as $detail) {
                $asset = $detail->asset;
                if (!$asset) continue;

                $asset->stok += $detail->jumlah;
                if ($asset->stok > $asset->jumlah) $asset->stok = $asset->jumlah;
                $asset->save();
            }

            return back()->with('success', 'Barang berhasil dikembalikan dan stok telah diperbarui.');
        }

        // Status lainnya (misalnya disetujui, ditolak, pending)
        $peminjaman->status = $statusBaru ?? $peminjaman->status;
        $peminjaman->save();

        return back()->with('success', 'Status peminjaman diperbarui.');
    }
}
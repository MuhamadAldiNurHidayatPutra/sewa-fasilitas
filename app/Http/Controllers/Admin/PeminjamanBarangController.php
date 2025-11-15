<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeminjamanBarang;
use App\Models\Asset;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanBarangExport;

class PeminjamanBarangController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = PeminjamanBarang::with(['user','details.asset'])
            ->when($request->filled('search'), function($q) use ($request){
                $q->whereHas('user', fn($q2) => $q2->where('name','like','%'.$request->search.'%'))
                  ->orWhereHas('details.asset', fn($q2) => $q2->where('nama','like','%'.$request->search.'%'));
            })
            ->orderBy('created_at','desc')
            ->paginate(10);

        return view('admin.peminjamanbarang.index', compact('peminjaman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak,dikembalikan,dipinjam',
        ]);

        $pinjam = PeminjamanBarang::with('details.asset')->findOrFail($id);
        $oldStatus = $pinjam->status;
        $newStatus = $request->status;

        $pinjam->status = $newStatus;

        if ($newStatus === 'dikembalikan' && is_null($pinjam->tanggal_kembali)) {
            $pinjam->tanggal_kembali = now();
        }

        $pinjam->save();

        foreach ($pinjam->details as $detail) {
            $asset = $detail->asset;
            if (!$asset) continue;

            if ($oldStatus === 'disetujui' && $newStatus === 'dipinjam') {
                if ($asset->stok < $detail->jumlah) {
                    return back()->with('error', 'Stok '.$asset->nama.' tidak mencukupi! (tersisa '.$asset->stok.')');
                }
                $asset->stok -= $detail->jumlah;
            } 
            elseif ($oldStatus === 'dipinjam' && $newStatus === 'dikembalikan') {
                $asset->stok += $detail->jumlah;
            }

            if ($asset->stok < 0) $asset->stok = 0;
            if ($asset->stok > $asset->jumlah) $asset->stok = $asset->jumlah;

            $asset->save();
        }

        return back()->with('success', 'Status peminjaman berhasil diperbarui dan stok barang disesuaikan.');
    }

    public function print()
    {
        $peminjaman = PeminjamanBarang::with(['user', 'details.asset'])->get();

        $pdf = Pdf::loadView('admin.peminjamanbarang.print', compact('peminjaman'));

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="laporan-peminjaman-barang.pdf"',
            'Cache-Control' => 'public, must-revalidate, max-age=0',
            'Pragma' => 'public',
            'Expires' => '0',
        ]);
    }

    public function exportPeminjamanBarang()
    {
        return Excel::download(new PeminjamanBarangExport, 'data_peminjaman_asset.xlsx');
    }
}

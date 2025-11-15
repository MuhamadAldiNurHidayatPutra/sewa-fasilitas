<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanRuanganExport;

class PeminjamanRuanganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $peminjaman = PeminjamanRuangan::with(['user', 'fasilitas'])
            ->when($search, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.peminjamanruangan.index', compact('peminjaman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,disetujui,selesai,ditolak,digunakan',
        ]);

        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $peminjaman->status = $request->status;
        $peminjaman->save();

        return back()->with('success', 'Status peminjaman berhasil diperbarui.');
    }
    
    public function print()
    {
        $peminjaman = PeminjamanRuangan::with(['user','fasilitas','kategori','assets'])
                        ->orderBy('created_at', 'desc')
                        ->get();

        $pdf = Pdf::loadView('admin.peminjamanruangan.print', compact('peminjaman'));

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="laporan-peminjaman-ruangan.pdf"',
            'Cache-Control' => 'public, must-revalidate, max-age=0',
            'Pragma' => 'public',
            'Expires' => '0',
        ]);
    }

    public function exportPeminjamanRuangan()
    {
        return Excel::download(new PeminjamanRuanganExport, 'data_peminjaman_ruangan.xlsx');
    }
}

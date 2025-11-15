<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kerusakan;
use App\Models\Asset;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KerusakanExport;

class KerusakanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kerusakan::with(['asset', 'fasilitas']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->orWhereHas('asset', fn($q) => $q->where('nama', 'like', "%{$request->search}%"))
                  ->orWhereHas('fasilitas', fn($q) => $q->where('nama', 'like', "%{$request->search}%"))
                  ->orWhere('deskripsi', 'like', "%{$request->search}%");
            });
        }

        $kerusakans = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.kerusakan.index', compact('kerusakans'));
    }

    public function create()
    {
        $assets = Asset::all();
        $fasilitas = Fasilitas::all();
        return view('admin.kerusakan.create', compact('assets', 'fasilitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'fasilitas_id' => 'nullable|exists:fasilitas,id',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $kerusakan = new Kerusakan($request->except('foto'));

        if ($request->hasFile('foto')) {
            $kerusakan->foto = $request->file('foto')->store('kerusakan', 'public');
        }

        $kerusakan->save();

        return redirect()->route('admin.kerusakan.index')->with('success', 'Laporan kerusakan berhasil dibuat.');
    }

    public function edit(Kerusakan $kerusakan)
    {
        $assets = Asset::all();
        $fasilitas = Fasilitas::all();
        return view('admin.kerusakan.edit', compact('kerusakan', 'assets', 'fasilitas'));
    }

    public function update(Request $request, Kerusakan $kerusakan)
    {
        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'fasilitas_id' => 'nullable|exists:fasilitas,id',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $kerusakan->fill($request->except('user_id', 'foto'));

        if ($request->hasFile('foto')) {
            $kerusakan->foto = $request->file('foto')->store('kerusakan', 'public');
        }

        $kerusakan->save();

        return redirect()->route('admin.kerusakan.index')->with('success', 'Laporan kerusakan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Kerusakan $kerusakan)
    {
        try {
            $request->validate([
                'status' => 'required|string|in:diproses,diperbaiki,selesai',
                'diperbaiki_oleh' => 'nullable|string',
            ]);

            $data = ['status' => (string)$request->status];

            if ($request->status === 'diperbaiki') {
                $data['diperbaiki_oleh'] = $request->diperbaiki_oleh;
            }

            if ($request->status === 'selesai') {
                $data['diperbaiki_oleh'] = $kerusakan->diperbaiki_oleh ?? $request->diperbaiki_oleh;
            }

            $kerusakan->update($data);

            return response()->json(['message' => 'Status berhasil diperbarui']);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Kerusakan $kerusakan)
    {
        $kerusakan->delete();
        return redirect()->route('admin.kerusakan.index')->with('success', 'Laporan kerusakan berhasil dihapus.');
    }

    public function show(Kerusakan $kerusakan)
    {
        return view('admin.kerusakan.show', compact('kerusakan'));
    }

    public function print()
    {
        $kerusakans = Kerusakan::with(['asset', 'fasilitas'])->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('admin.kerusakan.print', compact('kerusakans'));

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="laporan-kerusakan.pdf"',
            'Cache-Control' => 'public, must-revalidate, max-age=0',
            'Pragma' => 'public',
            'Expires' => '0',
        ]);
    }

    public function exportKerusakan()
    {
        return Excel::download(new KerusakanExport, 'data_kerusakan_asset.xlsx');
    }
}
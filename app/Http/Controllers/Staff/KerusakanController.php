<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kerusakan;
use App\Models\Asset;
use App\Models\Fasilitas;
use Illuminate\Support\Facades\Auth;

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

        return view('staff.kerusakan.index', compact('kerusakans'));
    }

    public function create()
    {
        $assets = Asset::all();
        $fasilitas = Fasilitas::all();
        return view('staff.kerusakan.create', compact('assets', 'fasilitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'fasilitas_id' => 'nullable|exists:fasilitas,id',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $kerusakan = new Kerusakan($request->all());
        $kerusakan->user_id = Auth::id(); 

        if ($request->hasFile('foto')) {
            $kerusakan->foto = $request->file('foto')->store('kerusakan', 'public');
        }

        $kerusakan->save();

        return redirect()->route('staff.kerusakan.index')->with('success', 'Laporan kerusakan berhasil dibuat.');
    }

    public function edit(Kerusakan $kerusakan)
    {
        $assets = Asset::all();
        $fasilitas = Fasilitas::all();
        return view('staff.kerusakan.edit', compact('kerusakan', 'assets', 'fasilitas'));
    }

    public function update(Request $request, Kerusakan $kerusakan)
    {
        $request->validate([
            'asset_id' => 'nullable|exists:assets,id',
            'fasilitas_id' => 'nullable|exists:fasilitas,id',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $kerusakan->fill($request->except('user_id'));

        if ($request->hasFile('foto')) {
            $kerusakan->foto = $request->file('foto')->store('kerusakan', 'public');
        }

        $kerusakan->save();

        return redirect()->route('staff.kerusakan.index')->with('success', 'Laporan kerusakan berhasil diperbarui.');
    }

    public function destroy(Kerusakan $kerusakan)
    {
        $kerusakan->delete();
        return redirect()->route('staff.kerusakan.index')->with('success', 'Laporan kerusakan berhasil dihapus.');
    }

    public function show(Kerusakan $kerusakan)
    {
        return view('staff.kerusakan.show', compact('kerusakan'));
    }
}
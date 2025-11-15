<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeminjamanRuangan;
use App\Models\Fasilitas;
use App\Models\Asset;
use App\Models\KategoriFasilitas;
use Illuminate\Support\Facades\Auth;

class PeminjamanRuanganController extends Controller
{
    public function index()
    {
        $peminjamans = PeminjamanRuangan::with(['fasilitas', 'assets', 'kategori'])->where('user_id', Auth::id())->orderBy('created_at', 'asc')->paginate(10);
        return view('user.peminjamanruangan.index', compact('peminjamans'));
    }

    public function create()
    {
        $fasilitas = Fasilitas::where('status', 'tersedia')->get();
        $assets = Asset::whereIn('status', ['tersedia', 'dipinjam'])
                   ->where('kondisi', 'baik')
                   ->where('kategori', '!=', 'kendaraan')
                   ->get(['id', 'nama', 'jumlah', 'kategori', 'lokasi']); 
        $kategoriList = Asset::select('kategori')->distinct()->pluck('kategori');
        $kategori = KategoriFasilitas::all();

        return view('user.peminjamanruangan.create', compact('fasilitas','assets','kategori','kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fasilitas_id' => 'required|exists:fasilitas,id',
            'nama_acara' => 'required|string|max:255',
            'kategori_id' => 'nullable|exists:kategori_fasilitas,id',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'assets.*.asset_id' => 'nullable|exists:assets,id',
            'assets.*.jumlah' => 'nullable|integer|min:1|max:1',
        ]);

        $peminjaman = PeminjamanRuangan::create([
            'user_id' => Auth::id(),
            'fasilitas_id' => $validated['fasilitas_id'],
            'nama_acara' => $validated['nama_acara'],
            'kategori_id' => $validated['kategori_id'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'status' => 'pending',
        ]);

        if(isset($validated['assets'])){
            foreach($validated['assets'] as $asset){
                if(!empty($asset['asset_id'])){
                    $peminjaman->assets()->attach($asset['asset_id'], [
                        'jumlah' => $asset['jumlah'] ?? 1,
                        'user_id' => Auth::id(),
                    ]);
                }
            }
        }

        return redirect()->route('user.peminjamanruangan.index')->with('success', 'Peminjaman ruangan berhasil ditambahkan!');
    }

    public function edit(PeminjamanRuangan $peminjaman)
    {
        $peminjaman = PeminjamanRuangan::where('id', $peminjaman->id)
            ->where('user_id', Auth::id())
            ->with('assets', 'fasilitas', 'kategori')
            ->firstOrFail();

        $fasilitas = Fasilitas::where('status', 'tersedia')
            ->orWhere('id', $peminjaman->fasilitas_id)
            ->get();
            
        $assets = Asset::where(function($q) use ($peminjaman) {
                $q->where('status', 'tersedia')
                  ->where('kondisi', 'baik');
            })
            ->where('kategori', '!=', 'kendaraan')
            ->orWhereIn('id', $peminjaman->assets->pluck('id'))
            ->get(['id', 'nama', 'jumlah', 'kategori', 'lokasi']);
        $kategori = KategoriFasilitas::all();
        $kategoriList = Asset::select('kategori')->distinct()->pluck('kategori');

        return view('user.peminjamanruangan.edit', compact('peminjaman','fasilitas','assets','kategori','kategoriList'));
    }

    public function update(Request $request, PeminjamanRuangan $peminjaman)
    {
        $peminjaman = PeminjamanRuangan::where('id', $peminjaman->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'fasilitas_id' => 'required|exists:fasilitas,id',
            'nama_acara' => 'required|string|max:255',
            'kategori_id' => 'nullable|exists:kategori_fasilitas,id',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'assets.*.asset_id' => 'nullable|exists:assets,id',
            'assets.*.jumlah' => 'nullable|integer|min:1|max:1',
        ]);

        $peminjaman->update([
            'fasilitas_id' => $validated['fasilitas_id'],
            'nama_acara' => $validated['nama_acara'],
            'kategori_id' => $validated['kategori_id'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
        ]);

        $syncData = [];
        if(isset($validated['assets'])){
            foreach($validated['assets'] as $asset){
                if(!empty($asset['asset_id'])){
                    $syncData[$asset['asset_id']] = [
                        'jumlah' => $asset['jumlah'] ?? 1,
                        'user_id' => Auth::id(),
                    ];
                }
            }
        }
        $peminjaman->assets()->sync($syncData);

        return redirect()->route('user.peminjamanruangan.index')->with('success', 'Peminjaman ruangan berhasil diupdate!');
    }

    public function destroy(PeminjamanRuangan $peminjaman)
    {
        $peminjaman = PeminjamanRuangan::where('id', $peminjaman->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $peminjaman->assets()->detach();
        $peminjaman->delete();

        return redirect()->route('user.peminjamanruangan.index')->with('success', 'Peminjaman ruangan berhasil dihapus!');
    }
}
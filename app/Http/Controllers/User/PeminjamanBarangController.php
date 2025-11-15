<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanBarang;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanBarangController extends Controller
{
    public function index()
    {
        $peminjamans = PeminjamanBarang::with(['details.asset', 'user'])->where('user_id', Auth::id())->orderBy('created_at', 'asc')->paginate(10);

        return view('user.peminjamanbarang.index', compact('peminjamans'));
    }

    public function create()
    {
        $assets = Asset::whereIn('status', ['tersedia', 'dipinjam'])
            ->where('kondisi', 'baik')
            ->where('kategori', '!=', 'kendaraan')
            ->get(['id', 'nama', 'jumlah', 'kategori', 'lokasi']); 

        $kategoriList = Asset::select('kategori')->distinct()->pluck('kategori');

        return view('user.peminjamanbarang.create', compact('assets', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_pinjam'      => 'required|date',
            'tanggal_kembali'     => 'nullable|date|after_or_equal:tanggal_pinjam',
            'barangs'             => 'required|array|min:1',
            'barangs.*.asset_id'  => 'required|exists:assets,id',
            'barangs.*.jumlah'    => 'required|integer|min:1|max:1',
        ]);

        $peminjaman = PeminjamanBarang::create([
            'user_id'        => Auth::id(),
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali'=> $request->tanggal_kembali,
            'status'         => 'pending',
        ]);

        foreach ($request->barangs as $barang) {
            $peminjaman->details()->create([
                'asset_id' => $barang['asset_id'],
                'jumlah'   => $barang['jumlah'],
            ]);
        }

        return redirect()->route('user.peminjamanbarang.index')
            ->with('success', 'Peminjaman berhasil dibuat.');
    }

    public function edit($id)
    {
        $peminjaman = PeminjamanBarang::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('details.asset')
            ->firstOrFail();

        // $barangs = Asset::where('status', 'tersedia')
        //     ->where('kondisi', 'baik')
        //     ->get();

        $usedAssetIds = $peminjaman->details->pluck('asset_id');
        $barangs = Asset::where(function($q) {
                $q->where('status', 'tersedia')
                  ->where('kondisi', 'baik');
            })
            ->where('kategori', '!=', 'kendaraan')
            ->orWhereIn('id', $usedAssetIds)
            ->get(['id', 'nama', 'jumlah', 'kategori', 'lokasi']);
        $kategoriList = Asset::select('kategori')->distinct()->pluck('kategori');

        return view('user.peminjamanbarang.edit', compact('peminjaman', 'barangs', 'kategoriList'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = PeminjamanBarang::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'tanggal_pinjam'      => 'required|date',
            'tanggal_kembali'     => 'nullable|date|after_or_equal:tanggal_pinjam',
            'barangs'             => 'required|array|min:1',
            'barangs.*.asset_id'  => 'required|exists:assets,id',
            'barangs.*.jumlah'    => 'required|integer|min:1|max:1',
        ]);

        $peminjaman->update([
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
        ]);

        $peminjaman->details()->delete();
        foreach ($request->barangs as $barang) {
            $peminjaman->details()->create([
                'asset_id' => $barang['asset_id'],
                'jumlah'   => $barang['jumlah'],
            ]);
        }

        return redirect()->route('user.peminjamanbarang.index')
            ->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $peminjamanBarang = PeminjamanBarang::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $peminjamanBarang->details()->delete();
        $peminjamanBarang->delete();

        return redirect()->route('user.peminjamanbarang.index')
            ->with('success', 'Peminjaman berhasil dihapus.');
    }
}
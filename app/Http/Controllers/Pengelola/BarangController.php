<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', "%{$request->search}%");
        }

        $barangs = $query->orderBy('created_at', 'asc')->paginate(10)->withQueryString(); 
        return view('pengelola.barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('pengelola.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
            'lokasi' => 'required|string',
            'kondisi' => 'required|in:baik,rusak berat,rusak ringan,sebagian rusak,sebagian baik',
            'tahun_pembelian' => 'required|string',           
            'status' => 'required|in:tersedia,dipinjam,dikembalikan,nonaktif',
        ]);

        Asset::create($request->all());

        return redirect()->route('pengelola.barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Asset $barang)
    {
        return view('pengelola.barang.edit', compact('barang'));
    }

    public function update(Request $request, Asset $barang)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
            'lokasi' => 'required|string',
            'kondisi' => 'required|in:baik,rusak berat,rusak ringan,sebagian rusak,sebagian baik',
            'tahun_pembelian' => 'required|string',           
            'status' => 'required|in:tersedia,dipinjam,dikembalikan,nonaktif',
        ]);

        $barang->update($request->all());

        return redirect()->route('pengelola.barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy(Asset $barang)
    {
        $barang->delete();
        return redirect()->route('pengelola.barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
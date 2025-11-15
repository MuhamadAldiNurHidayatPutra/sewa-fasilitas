<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BarangImport;
use App\Exports\BarangPerLokasiExport;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', "%{$request->search}%");
        }
        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->lokasi);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $lokasiList = Asset::select('lokasi')->distinct()->pluck('lokasi');
        $kategoriList = Asset::select('kategori')->distinct()->pluck('kategori');
        $barangs = $query->with('peminjamanTerbaru')
                 ->orderBy('created_at', 'asc')
                 ->paginate(10)
                 ->withQueryString();
                 
        return view('admin.barang.index', compact('barangs', 'lokasiList', 'kategoriList'));
    }

    public function create()
    {
        $lokasi = Asset::select('lokasi')->distinct()->pluck('lokasi');
        $kategori = Asset::select('kategori')->distinct()->pluck('kategori');
        return view('admin.barang.create', compact('lokasi', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'nullable|string|max:100',
            'nama' => 'required|string|max:255',
            'merk' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'jumlah' => 'nullable|integer|min:0',
            'lokasi' => 'required|string',
            'kategori' => 'required|string',
            'kondisi' => 'required|in:baik,rusak berat,rusak ringan,sebagian rusak,sebagian baik',
            'tahun_pembelian' => 'nullable|string|max:4',
            'harga' => 'nullable|integer|min:0',
            'status' => 'required|in:tersedia,dipinjam,dikembalikan,nonaktif',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Asset::create($request->all());

        $data = $request->all();
        $data['stok'] = $request->jumlah;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename); 
            $data['foto'] = 'uploads/' . $filename; 
        }
        Asset::create($data);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Asset $barang)
    {
        $lokasi = Asset::select('lokasi')->distinct()->pluck('lokasi');
        $kategori = Asset::select('kategori')->distinct()->pluck('kategori');
        return view('admin.barang.edit', compact('barang', 'lokasi', 'kategori'));
    }

    public function update(Request $request, Asset $barang)
    {
        $request->validate([
            'kode_barang' => 'nullable|string|max:100',
            'nama' => 'required|string|max:255',
            'merk' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'jumlah' => 'nullable|integer|min:0',
            'lokasi' => 'required|string',
            'kategori' => 'required|string',
            'kondisi' => 'required|in:baik,rusak berat,rusak ringan,sebagian rusak,sebagian baik',
            'tahun_pembelian' => 'nullable|string|max:4',
            'harga' => 'nullable|integer|min:0',
            'status' => 'required|in:tersedia,tidak tersedia,dipinjam,dikembalikan,nonaktif',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if ($barang->stok == $barang->jumlah) {
            $data['stok'] = $request->jumlah;
        } elseif ($barang->jumlah == 0 && $request->jumlah > 0) {
            $data['stok'] = $request->jumlah;
            $data['status'] = 'tersedia';
        } else {
            unset($data['stok']);
        }

        if ($request->hasFile('foto')) {
            if ($barang->foto && file_exists(public_path($barang->foto))) {
                unlink(public_path($barang->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['foto'] = 'uploads/' . $filename;
        } else {
            $data['foto'] = $barang->foto;
        }

        // $barang->update($request->all());
        $barang->update($data);
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy(Asset $barang)
    {
        $barang->delete();
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus!');
    }

    public function print()
    {
        $barangs = Asset::all();

        $pdf = Pdf::loadView('admin.barang.print', compact('barangs'));

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="laporan-barang.pdf"',
            'Cache-Control' => 'public, must-revalidate, max-age=0',
            'Pragma' => 'public',
            'Expires' => '0',
        ]);
    }
    
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new BarangImport, $request->file('file'));

        return redirect()->route('admin.barang.index')->with('success', 'Data asset berhasil diimport!');
    }

    public function exportPerKategori()
    {
        return Excel::download(new BarangPerLokasiExport, 'data_aset.xlsx');
    }
}
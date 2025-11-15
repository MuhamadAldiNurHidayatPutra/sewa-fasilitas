<?php

namespace App\Http\Controllers;

use App\Models\KategoriFasilitas;
use Illuminate\Http\Request;

class KategoriFasilitasController extends Controller
{
    public function index()
    {
        $kategori = KategoriFasilitas::orderBy('id', 'asc')->paginate(10);
        return view('admin.kategori_fasilitas.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_fasilitas,nama',
        ]);

        $kategori = KategoriFasilitas::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $kategori
        ]);
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriFasilitas::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_fasilitas,nama,' . $id,
        ]);

        $kategori->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Kategori berhasil diupdate']);
        }

        return redirect()->back()->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(KategoriFasilitas $kategori_fasilita)
    {
        $kategori_fasilita->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Kategori berhasil dihapus']);
        }

        return redirect()->route('admin.kategori_fasilitas.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
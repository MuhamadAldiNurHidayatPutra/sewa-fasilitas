<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asset;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', "%{$request->search}%");
        }

        $barangs = $query->orderBy('created_at', 'asc')->paginate(10)->withQueryString(); 

        return view('pengelola.dashboard', compact('barangs'));
    }
}
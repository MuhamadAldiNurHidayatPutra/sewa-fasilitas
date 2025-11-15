<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriFasilitasController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\KerusakanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PeminjamanBarangController;
use App\Http\Controllers\Admin\PeminjamanRuanganController;

use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\PeminjamanRuanganController as StaffPeminjamanRuanganController;
use App\Http\Controllers\Staff\PeminjamanBarangController as StaffPeminjamanBarangController;
use App\Http\Controllers\Staff\KerusakanController as StaffKerusakanController;

use App\Http\Controllers\User\PeminjamanBarangController as UserPeminjamanBarangController;
use App\Http\Controllers\User\PeminjamanRuanganController as UserPeminjamanRuanganController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;

use App\Http\Controllers\Pengelola\DashboardController as PengelolaDashboardController;
use App\Http\Controllers\Pengelola\BarangController as PengelolaBarangController;

Route::get('/', fn() => view('welcome'))->name('welcome');

Route::get('/dashboard', function () {
    $user = Auth::user();

    if (!$user) abort(403);

    switch (strtolower($user->role)) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'staff':
            return redirect()->route('staff.dashboard');
        case 'pengelola':
            return redirect()->route('pengelola.dashboard');
        case 'user':
        default:
            return redirect()->route('user.dashboard');
    }
})->middleware('auth')->name('dashboard');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//admin
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori_fasilitas', KategoriFasilitasController::class);
    Route::get('kerusakan/print', [KerusakanController::class, 'print'])->name('kerusakan.print'); 
    Route::put('kerusakan/{kerusakan}/status', [KerusakanController::class, 'updateStatus'])->name('kerusakan.updateStatus'); 
    Route::get('barang/print', [BarangController::class, 'print'])->name('barang.print');
    Route::get('peminjamanbarang/print', [PeminjamanBarangController::class, 'print'])->name('peminjamanbarang.print');   
    Route::get('peminjamanruangan/print', [PeminjamanRuanganController::class, 'print'])->name('peminjamanruangan.print');  
    Route::post('barang/import', [BarangController::class, 'import'])->name('barang.import');
    Route::get('barang/export-kategori', [BarangController::class, 'exportPerKategori'])->name('barang.exportKategori');
    Route::get('peminjamanbarang/export-peminjaman', [PeminjamanBarangController::class, 'exportPeminjamanBarang'])->name('peminjamanbarang.exportPeminjamanBarang');
    Route::get('peminjamanruangan/export-peminjaman', [PeminjamanRuanganController::class, 'exportPeminjamanRuangan'])->name('peminjamanruangan.exportPeminjamanRuangan');
    Route::get('kerusakan/export-kerusakan', [KerusakanController::class, 'exportKerusakan'])->name('kerusakan.exportKerusakan');
    
    Route::resource('users', UserController::class);
    Route::resource('fasilitas', FasilitasController::class);
    Route::resource('barang', BarangController::class);
    Route::resource('peminjamanbarang', PeminjamanBarangController::class);
    Route::resource('peminjamanruangan', PeminjamanRuanganController::class);
    Route::resource('kerusakan', KerusakanController::class);  

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

//staff
Route::prefix('staff')->name('staff.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
    Route::get('/peminjamanruangan', [StaffPeminjamanRuanganController::class, 'index'])->name('peminjamanruangan.index');
    Route::put('/peminjamanruangan/{id}', [StaffPeminjamanRuanganController::class, 'update'])->name('peminjamanruangan.update');
    Route::get('peminjamanbarang', [StaffPeminjamanBarangController::class, 'index'])->name('peminjamanbarang.index');
    Route::put('peminjamanbarang/{id}', [StaffPeminjamanBarangController::class, 'update'])->name('peminjamanbarang.update');
    Route::resource('kerusakan', StaffKerusakanController::class);
});

//pengelola
Route::prefix('pengelola')->name('pengelola.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PengelolaDashboardController::class, 'index'])->name('dashboard');
    Route::resource('barang', PengelolaBarangController::class);
});

//user
Route::prefix('user')->name('user.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::resource('peminjamanbarang', UserPeminjamanBarangController::class);
    Route::resource('peminjamanruangan', UserPeminjamanRuanganController::class)->parameters(['peminjamanruangan' => 'peminjaman']);
    
});

require __DIR__.'/auth.php';
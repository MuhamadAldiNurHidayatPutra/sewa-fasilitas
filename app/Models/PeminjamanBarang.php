<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperPeminjamanBarang
 */
class PeminjamanBarang extends Model
{
    use HasFactory;

    protected $table = 'peminjamanbarang';
    protected $fillable = [
        'user_id',
        'asset_id',
        'nama_peminjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_diterima',
        'status',
        'deskripsi',
    ];

    protected $appends = ['foto_awal_url', 'foto_akhir_url'];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function barang()
    {
        return $this->belongsTo(Asset::class, 'asset_id'); 
    }

    public function details()
    {
        return $this->hasMany(PeminjamanBarangDetail::class, 'peminjamanbarang_id'); 
    }

    public function getTotalJumlahAttribute()
    {
        return $this->details->sum('jumlah');
    }

    public function getFotoAwalUrlAttribute()
    {
        return $this->foto_awal ? asset('storage/' . $this->foto_awal) : null;
    }

    public function getFotoAkhirUrlAttribute()
    {
        return $this->foto_akhir ? asset('storage/' . $this->foto_akhir) : null;
    }
}

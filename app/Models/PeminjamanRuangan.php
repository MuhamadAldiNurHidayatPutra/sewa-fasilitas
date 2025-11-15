<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin IdeHelperPeminjaman
 */
class PeminjamanRuangan extends Model
{
    use HasFactory;
    protected $table = 'peminjaman';
    protected $primaryKey = 'id'; 
    
    protected $fillable = [
        'user_id',
        'fasilitas_id',
        'nama_acara',
        'kategori_id',
        'asset_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'status',
    ];

    protected $appends = ['foto_awal_url', 'foto_akhir_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class, 'fasilitas_id');
    }

    public function assets()
    {
        return $this->belongsToMany(Asset::class, 'peminjaman_assets')->withPivot('jumlah')->withTimestamps();
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriFasilitas::class, 'kategori_id');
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
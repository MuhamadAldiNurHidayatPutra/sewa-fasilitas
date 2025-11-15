<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperFasilitas
 */
class Fasilitas extends Model
{
    use HasFactory;
    protected $table = 'fasilitas';
    protected $fillable = [
        'nama',
        'deskripsi',
        'kapasitas',
        'lokasi',
        'foto',
        'status',
        'kategori_id',
    ];

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanRuangan::class);
    }

    public function kerusakan()
    {
        return $this->hasMany(Kerusakan::class);
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriFasilitas::class, 'kategori_id');
    }
}
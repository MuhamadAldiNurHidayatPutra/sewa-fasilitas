<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperAsset
 */
class Asset extends Model
{   
    use HasFactory;
    protected $table = 'assets';
    protected $fillable = [
        'kode_barang',
        'nama',
        'merk',
        'harga',
        'deskripsi',
        'jumlah',
        'stok',
        'tahun_pembelian',
        'lokasi',
        'kategori',
        'kondisi',
        'status',
        'foto',
    ];

    public function peminjamans()
    {
        return $this->belongsToMany(PeminjamanRuangan::class, 'peminjaman_assets')->withPivot('jumlah')->withTimestamps();
    }

    public function kerusakan()
    {
        return $this->hasMany(Kerusakan::class);
    }

    protected static function booted()
    {
        static::creating(function ($asset) {
            if (is_null($asset->stok)) {
                $asset->stok = $asset->jumlah;
            }
        });

        static::saving(function ($asset) {
            if ($asset->stok <= 0) {
                $asset->stok = 0;
                $asset->status = 'tidak tersedia';
            } elseif ($asset->stok < $asset->jumlah) {
                $asset->status = 'dipinjam';
            } else {
                $asset->status = 'tersedia';
            }
        });
    }

    public function peminjamanTerbaru()
    {
        return $this->hasOne(PeminjamanBarangDetail::class, 'asset_id')->latest('id')->with('peminjaman.user')->take(3);
    }
}
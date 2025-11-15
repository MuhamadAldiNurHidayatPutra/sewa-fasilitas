<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeminjamanBarangDetail extends Model
{
    protected $table = 'peminjamanbarang_detail';
    protected $fillable = [
        'peminjamanbarang_id','asset_id','jumlah'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(PeminjamanBarang::class, 'peminjamanbarang_id');
    }
    
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id'); 
    }
}
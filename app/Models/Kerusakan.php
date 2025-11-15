<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperKerusakan
 */
class Kerusakan extends Model
{
    use HasFactory;
    protected $table = 'kerusakan';

    protected $fillable = [
        'user_id',
        'fasilitas_id',
        'asset_id',
        'deskripsi',
        'foto',
        'status',
        'diperbaiki_oleh',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}

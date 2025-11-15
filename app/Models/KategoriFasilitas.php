<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperKategoriFasilitas
 */
class KategoriFasilitas extends Model
{
    use HasFactory;

    protected $fillable = ['nama'];

    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class, 'kategori_id');
    }
}

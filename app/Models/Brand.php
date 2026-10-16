<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $fillable = [
        'nama_brand',
        'slug',
        'kategori',
        'foto',
        'deskripsi_singkat',
        'deskripsi',
    ];

    public function paketKemitraan(): HasMany
    {
        return $this->hasMany(PaketKemitraan::class);
    }
}
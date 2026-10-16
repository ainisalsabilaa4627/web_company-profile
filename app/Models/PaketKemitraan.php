<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaketKemitraan extends Model
{
    protected $table = 'paket_kemitraan';

    protected $fillable = [
        'brand_id',
        'jenis_paket',
        'label_hemat',
        'harga_normal',
        'harga_promo',
        'deskripsi_paket',
        'foto',
        'benefit',
    ];

    protected function casts(): array
    {
        return [
            'harga_normal' => 'integer',
            'harga_promo' => 'integer',
            'benefit' => 'array',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}
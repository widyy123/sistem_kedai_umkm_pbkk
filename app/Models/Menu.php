<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'nama_menu',
        'kategori',
        'gambar',
        'harga',
        'stok',
        'stok_minimum',
        'is_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
            'is_tersedia' => 'boolean',
        ];
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function isStokMenipis(): bool
    {
        return $this->stok <=$this->stok_minimum;
    }

    public function isHabis(): bool
    {
        return $this->stok <= 0;
    }
}
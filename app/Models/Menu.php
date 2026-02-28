<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Menu extends Model
{
    protected $table = 'menu'; 

    protected $fillable = [
        'nama_menu',
        'harga_menu',
        'stok_menu',
        'status_menu',  
        'gambar_menu',
        'deskripsi',
        'kategori_id'
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'menu_id');
    }

    public function riwayatStok(): HasMany
    {
        return $this->hasMany(UpdateStokHarian::class, 'menu_id');
    }
}

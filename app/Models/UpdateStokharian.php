<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpdateStokharian extends Model
{
    
    protected $table = 'update_stokharian';

    protected $fillable = [
        'menu_id',
        'jumlah_porsi',
        'tanggal_update'
    ];

   
    protected $casts = [
        'tanggal_update' => 'date',
        'jumlah_porsi' => 'integer'
    ];

    // Relasi: Data update stok ini milik satu Menu
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}

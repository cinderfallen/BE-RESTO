<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meja extends Model
{
      protected $table = 'meja'; 

    protected $fillable = [
        'no_meja',
        'status_meja',
        'kapasitas_meja'
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'meja_id');
    }
}

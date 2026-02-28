<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pegawai extends Model
{
      protected $table = 'pegawai'; 

    protected $fillable = [
        'nama_pegawai',
        'no_hp',
        'alamat_pegawai',
        'jabatan'
    ];

    public function user(): HasOne
    {
        return $this->HashOne(User::class, 'pegawai_id');
    }
}

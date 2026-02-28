<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $table = 'detail__transaksi';

    protected $fillable = [
        'transaksi_id',
        'menu_id',
        'jumlah_pesanan',
        'metode_pesanan', 
        'catatan',
        'status_detail'   
    ];

    // Balik ke Induk (Transaksi)
    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    // Ke Menu (Untuk ambil nama menu & gambar)
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
      protected $table = 'transaksi'; 

      protected $fillable = [
        'total_bayar',
        'tanggal_transaksi',
        'status_transaksi',  // 'sedang diproses', 'selesai'
        'metode_pembayaran', // 'cash', 'qris'
        'user_id',           // Kasir (Bisa NULL jika pesan sendiri/Guest)
        'meja_id',           // Relasi ke tabel meja
    ];

    // Relasi ke Kasir (User)
    public function user(): BelongsTo
    {
        // withDefault: Jika user_id kosong (Guest), tidak error saat dipanggil
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'username' => 'Guest / Mandiri'
        ]);
    }

    // Relasi ke Meja (Sesuai gambar ERD)
    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class, 'meja_id');
    }

    // Relasi ke Detail Item (1 Transaksi punya BANYAK detail)
    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }
}

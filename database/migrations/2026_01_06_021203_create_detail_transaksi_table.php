<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail__transaksi', function (Blueprint $table) {
            $table->id();
            $table->integer('jumlah_pesanan');
            $table->enum('metode_pesanan', ['TA', 'DI']);
            $table->integer('catatan');
            $table->enum('status_detail', ['dibatalkan','sedang diproses', 'selesai']);
            $table->foreignId('transaksi_id')->constrained('transaksi')->onDelete('cascade');
            $table->foreignId('menu_id')->constrained('menu')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};

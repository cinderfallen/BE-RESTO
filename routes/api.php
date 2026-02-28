<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\Detail_transaksiController;
use App\Http\Controllers\Api\Update_stokharianController;
use App\Http\Controllers\Api\PegawaiController;
use App\Http\Controllers\Api\MejaController;
use App\Http\Controllers\Api\AuthController;


Route::middleware('auth:sanctum')->group(function () {
Route::apiResource('menu', MenuController::class);
Route::apiResource('users', UserController::class);
Route::apiResource('kategori', KategoriController::class);
Route::apiResource('transaksi', TransaksiController::class);
Route::apiResource('detail-transaksi', Detail_transaksiController::class);
Route::apiResource('stokharian', Update_stokharianController::class);
Route::apiResource('pegawai', PegawaiController::class);
Route::apiResource('meja', MejaController::class);
    Route::post('auth/logout', [AuthController::class, 'logout']);
});

Route::post('/order', [TransaksiController::class, 'storeOrder']);
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/register', [AuthController::class, 'register']);
Route::get('/menu', [MenuController::class, 'index']);
Route::get('/meja', [MejaController::class, 'index']);
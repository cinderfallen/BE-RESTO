<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KasirController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


// --- AREA PUBLIK / PELANGGAN (Tanpa Login) ---
// Pelanggan scan QR Code -> Masuk ke sini
// Route::get('/', [GuestOrderController::class, 'index'])->name('menu.index'); 
// Route::post('/order', [GuestOrderController::class, 'store'])->name('menu.order'); 
// Route::get('/order/status/{kode}', [GuestOrderController::class, 'status'])->name('menu.status');


// //Route Guest 
// Route::middleware('guest')->group(function() {
//     Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
//     Route::post('/login', [AuthController::class, 'login']);
//     Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
//     Route::post('/register', [AuthController::class, 'register']);
// });
// Route::middleware('auth')->group(function(){
//     Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//     // 1. DASHBOARD ADMIN (Untuk Role: OWNER)
//     Route::middleware('role:owner')->group(function () {
//         Route::get('/admin/dashboard',[AdminController::class, 'index'])->name('dashboard.admin');
//         Route::get('/admin/menu',[AdminController::class, 'menu'])->name('menu.admin');
//         Route::get('/admin/meja',[AdminController::class, 'meja'])->name('meja.admin'); 
//         Route::get('/admin/kategori',[AdminController::class, 'kategori'])->name('kategori.admin'); 
//         Route::get('/admin/user',[AdminController::class, 'user'])->name('user.admin'); 
//         Route::get('/admin/pegawai',[AdminController::class, 'pegawai'])->name('pegawai.admin'); 
//         Route::get('/admin/transasksi',[AdminController::class, 'detailTransaksi'])->name('detailTransaksi.admin'); 
//         Route::get('/admin/stok',[AdminController::class, 'stok'])->name('stok.admin'); 
//     });

//     // 2. DASHBOARD MANAGER (Untuk Role: MANAJER)
//     Route::middleware('role:manager')->group(function () {
//         Route::get('/manager/dashboard', function () {
//             return view('manager.dashboard-manager.index');
//         })->name('dashboard.manager');
 
//     });

//     // 3. DASHBOARD USER (Untuk Role: KASIR)
//     Route::middleware('role:kasir')->group(function () {
//     Route::get('/kasir/dashboard',[KasirController::class, 'index'])->name('dashboard.kasir');
//     });
// });

// // Contoh Route
// Route::middleware(['auth', 'role:admin'])->get('/dashboard-admin', [AdminController::class, 'index']);
// Route::middleware(['auth', 'role:manager'])->get('/dashboard-manager', [ManagerController::class, 'index']);
// Route::middleware(['auth', 'role:user'])->get('/dashboard-user', [UserController::class, 'index']);


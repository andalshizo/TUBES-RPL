<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BotolController;
use App\Http\Controllers\KasirBotolController;
use App\Http\Controllers\KasirProdukController;
use App\Http\Controllers\KasirTransaksiController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ParfumController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;

// ------------------------------------------------------------
// Auth
// ------------------------------------------------------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', fn () => redirect()->route('login'));

// ------------------------------------------------------------
// Area Admin (hanya bisa diakses guard 'admin')
// ------------------------------------------------------------
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

    Route::resource('parfum', ParfumController::class)
        ->parameters(['parfum' => 'parfum'])
        ->except(['show']);

    Route::resource('botol', BotolController::class)
        ->parameters(['botol' => 'botol'])
        ->except(['show']);

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{transaksi}', [RiwayatController::class, 'show'])->name('riwayat.show');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// ------------------------------------------------------------
// Area Kasir (hanya bisa diakses guard 'kasir')
// ------------------------------------------------------------
Route::middleware('auth:kasir')->prefix('kasir')->name('kasir.')->group(function () {
    Route::view('/dashboard', 'kasir.dashboard')->name('dashboard');

    Route::get('/produk', [KasirProdukController::class, 'index'])->name('produk.index');
    Route::get('/botol', [KasirBotolController::class, 'index'])->name('botol.index');
    Route::post('/botol/{botol}/pilih', [KasirBotolController::class, 'pilih'])->name('botol.pilih');

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::post('/order', [OrderController::class, 'store'])->name('order.store');

    Route::get('/transaksi', [KasirTransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/struk/{transaksi}', [StrukController::class, 'show'])->name('struk.show');
});

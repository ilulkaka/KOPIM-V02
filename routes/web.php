<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/* LOGIN */
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

/* DASHBOARD (WAJIB LOGIN) */
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/', [PageController::class, 'index'])->name('home');
    Route::get('/dashboard', [PageController::class, 'index'])->name('dashboard');
});

Route::middleware(['web', 'auth', 'can:menu-trx'])->group(function () {
    Route::get('transaksi/trx_frm', [PageController::class, 'trxFrm'])->name('transaksi.form');
});

Route::middleware(['web', 'auth', 'can:menu-b2b'])->group(function () {
    Route::get('b2b/master_item', [PageController::class, 'masterItem'])->name('b2b.master_item');
    Route::get('b2b/purchase_order', [PageController::class, 'purchaseOrder'])->name('b2b.purchase_order');
    Route::get('b2b/po_open', [PageController::class, 'poOpen'])->name('b2b.po_open');
});

Route::middleware(['web', 'auth', 'can:menu-content-b2b'])->group(function () {
    Route::get('b2b/inv_sj', [PageController::class, 'invSj'])->name('b2b.inv_sj');
    Route::get('b2b/cetak_sj/{id}', [PageController::class, 'cetakSj'])->name('b2b.cetak_sj');
    Route::get('b2b/cetak_inv/{id}', [PageController::class, 'cetakInv'])->name('b2b.cetak_inv');
});

Route::middleware(['web', 'auth', 'can:menu-anggota'])->group(function () {
    Route::get('anggota/list', [PageController::class, 'listAnggota'])->name('anggota.list');
    Route::post('anggota/frm_print_qr', [AnggotaController::class, 'printQR'])->name('anggota.print_qr');
});

Route::middleware(['web', 'auth', 'can:menu-report'])->group(function () {
    Route::get('report/list_stock_barang', [PageController::class, 'listStockBarang'])->name('report.stock_barang');
});

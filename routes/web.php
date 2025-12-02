<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\Admin\ProdukAdminController;
use App\Http\Controllers\Admin\AuthAdminController;

// ----------------- FRONTEND -----------------
// Route::get('/', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/', [AuthAdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/', [AuthAdminController::class, 'login'])->name('admin.login.submit');
Route::get('/halaman', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk', [ProdukController::class, 'all'])->name('produk.all');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');

// ----------------- ADMIN LOGIN -----------------
Route::get('/admin/login', [AuthAdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthAdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthAdminController::class, 'logout'])->name('admin.logout');

// ----------------- ADMIN PANEL -----------------
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/produk', [ProdukAdminController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [ProdukAdminController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukAdminController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProdukAdminController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [ProdukAdminController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukAdminController::class, 'destroy'])->name('produk.destroy');
});

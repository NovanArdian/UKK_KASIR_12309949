<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PetugasProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('landing');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('products', ProductController::class)->except(['show']);
    Route::patch('products/{product}/stok', [ProductController::class, 'updateStok'])->name('products.updateStok');
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
    Route::get('pembelian/export', [PembelianController::class, 'export'])->name('pembelian.export');
});

Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'petugas'])->group(function () {
    Route::get('products', [PetugasProductController::class, 'index'])->name('products.index');
    Route::get('pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
    Route::get('pembelian/export', [PembelianController::class, 'export'])->name('pembelian.export');
    Route::get('pembelian/create', [PembelianController::class, 'create'])->name('pembelian.create');
    Route::post('pembelian/cart/add', [PembelianController::class, 'addToCart'])->name('pembelian.add-to-cart');
    Route::post('pembelian/cart/remove', [PembelianController::class, 'removeFromCart'])->name('pembelian.remove-from-cart');
    Route::post('pembelian/pembeli', [PembelianController::class, 'storePembeli'])->name('pembelian.store-pembeli');
    Route::get('pembelian/poin', [PembelianController::class, 'showPoin'])->name('pembelian.poin');
    Route::post('pembelian/store', [PembelianController::class, 'store'])->name('pembelian.store');
    Route::get('pembelian/{pembelian}/struk', [PembelianController::class, 'struk'])->name('pembelian.struk');
    Route::post('pembelian/check-member', [PembelianController::class, 'checkMember'])->name('pembelian.checkMember');
});
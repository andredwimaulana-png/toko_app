<?php

use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DuitkuCallbackController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasLaporanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrisController;
use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schedule;

// ==========================================
// HALAMAN UMUM
// ==========================================

// Halaman awal diarahkan ke login
Route::redirect('/', '/login');

// Kalau /logout dibuka lewat GET, arahkan ke login
// (logout sebenarnya tetap lewat tombol POST di routes/auth.php)
Route::redirect('/logout', '/login');

// Dashboard bawaan Breeze, dialihkan sesuai role
Route::get('/dashboard', function () {
    return redirect(match (auth()->user()->role) {
        'admin'   => '/admin',
        'petugas' => '/petugas',
        default   => '/user',
    });
})->middleware('auth')->name('dashboard');

// ==========================================
// ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Halaman (masih tampilan statis)
        Route::view('/', 'admin.dashboard');
        Route::view('/pelanggan', 'admin.pelanggan');

        // Produk (tambah, edit, hapus)
        Route::controller(ProductController::class)
            ->prefix('produk')
            ->name('produk.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::put('/{produk}', 'update')->name('update');
                Route::delete('/{produk}', 'destroy')->name('destroy');
            });

        // Laporan (data asli dari database)
        Route::controller(LaporanController::class)->group(function () {
            Route::get('/laporan', 'index')->name('laporan');
            Route::get('/laporan/pdf', 'pdf')->name('laporan.pdf');
            Route::get('/laporan/excel', 'excel')->name('laporan.excel');
        });

        // Barcode
        Route::controller(BarcodeController::class)->group(function () {
            Route::get('/barcode', 'index')->name('barcode');
            Route::get('/barcode/label', 'label')->name('barcode.label');
            Route::put('/barcode/{product}', 'update')->name('barcode.update');
        });
    });

// ==========================================
// PETUGAS (TELLER)
// ==========================================
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // Halaman (masih tampilan statis)
        Route::view('/', 'petugas.index');
        Route::view('/topup', 'petugas.topup');
        Route::view('/riwayat', 'petugas.riwayat');

        // Laporan + pembatalan/konfirmasi transaksi QRIS (data asli dari database)
        Route::controller(PetugasLaporanController::class)->group(function () {
            Route::get('/laporan', 'index')->name('laporan');
            Route::get('/laporan/pdf', 'pdf')->name('laporan.pdf');
            Route::post('/transaksi/{transaction}/konfirmasi', 'konfirmasi')->name('transaksi.konfirmasi');
            Route::post('/transaksi/{transaction}/batal', 'batal')->name('transaksi.batal');
        });
    });

// ==========================================
// USER (PELANGGAN)
// ==========================================
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user', [KatalogController::class, 'index'])->name('user.home');
    Route::get('/user/katalog', [KatalogController::class, 'index'])->name('user.katalog');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Pembayaran QRIS (lewat Duitku)
    Route::controller(QrisController::class)->group(function () {
        Route::get('/user/qris/{transaction}', 'show')->name('qris.show');
        Route::get('/user/qris/{transaction}/status', 'status')->name('qris.status');
        Route::post('/user/qris/{transaction}/batal', 'batal')->name('qris.batal');
        Route::post('/user/qris/{transaction}/simulasi', 'simulasi')->name('qris.simulasi');
    });
});

// ==========================================
// STRUK & PROFIL (semua user yang sudah login)
// ==========================================
Route::middleware('auth')->group(function () {

    // User hanya boleh melihat nota miliknya, petugas/admin boleh semua
    Route::get('/transaksi/{transaction}/struk', [StrukController::class, 'show'])
        ->name('struk.show');

    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// CALLBACK DUITKU (tanpa login; keamanan lewat pengecekan signature)
// ==========================================
Route::post('/duitku/callback', [DuitkuCallbackController::class, 'handle'])->name('duitku.callback');

// ==========================================
// JADWAL
// ==========================================
// Sinkronisasi status QRIS tiap menit. Pastikan perintah qris:sinkron ada
// (php artisan list qris). Kalau tidak ada, hapus baris ini.
Schedule::command('qris:sinkron')->everyMinute()->withoutOverlapping();

require __DIR__ . '/auth.php';
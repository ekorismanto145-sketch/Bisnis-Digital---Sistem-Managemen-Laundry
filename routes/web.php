<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Utama -> Arahkan ke Dashboard (jika login) atau Login (jika guest)
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::get('/beranda', [HomeController::class, 'index'])->name('beranda');

// 2. Autentikasi (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Terproteksi
Route::middleware('auth')->group(function () {
    // 3. Dashboard (Pelanggan / Kasir / Admin)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/reviews', [DashboardController::class, 'storeReview'])->name('reviews.store');

    // 4. POS Outlet & Booking / Transaksi Baru
    Route::get('/transaksi/pos', [TransactionController::class, 'pos'])->name('transactions.pos');
    Route::get('/transaksi/baru', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');

    // 5. Riwayat Transaksi
    Route::get('/transaksi/riwayat', [TransactionController::class, 'history'])->name('transactions.history');

    // 6. Cetak Nota Digital
    Route::get('/transaksi/{transaction}/nota', [TransactionController::class, 'nota'])->name('transactions.nota');

    // Update Status Cucian & Pembayaran (Kasir / Admin)
    Route::patch('/transaksi/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');

    // 7. Kelola Layanan, Voucher & Pengguna (Admin - Terpisah)
    Route::get('/kelola/layanan', [AdminController::class, 'servicesIndex'])->name('admin.services.index');
    Route::post('/kelola/layanan', [AdminController::class, 'storeService'])->name('admin.services.store');
    Route::put('/kelola/layanan/{service}', [AdminController::class, 'updateService'])->name('admin.services.update');
    Route::delete('/kelola/layanan/{service}', [AdminController::class, 'deleteService'])->name('admin.services.delete');

    Route::get('/kelola/voucher', [AdminController::class, 'vouchersIndex'])->name('admin.vouchers.index');
    Route::post('/kelola/voucher', [AdminController::class, 'storeVoucher'])->name('admin.vouchers.store');
    Route::put('/kelola/voucher/{voucher}', [AdminController::class, 'updateVoucher'])->name('admin.vouchers.update');
    Route::patch('/kelola/voucher/{voucher}/toggle', [AdminController::class, 'toggleVoucherStatus'])->name('admin.vouchers.toggle');
    Route::delete('/kelola/voucher/{voucher}', [AdminController::class, 'deleteVoucher'])->name('admin.vouchers.delete');

    Route::get('/kelola/pengguna', [AdminController::class, 'usersIndex'])->name('admin.users.index');
    Route::post('/kelola/staf', [AdminController::class, 'storeStaff'])->name('admin.staff.store');
    Route::patch('/kelola/user/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');

    // 8. Laporan Keuangan & Rekapitulasi (Admin)
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/laporan/export-csv', [AdminController::class, 'exportCsv'])->name('admin.laporan.csv');

    // 9. Profil Pengguna (Semua Role)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil/foto', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

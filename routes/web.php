<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(Auth::check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/riwayat/export', [HistoryController::class, 'export'])->name('history.export');

    Route::post('/pembayaran', [PaymentController::class, 'store'])->name('payments.store');
    Route::delete('/pembayaran/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    Route::get('/bukti/{file}', [UploadController::class, 'show'])
        ->where('file', '[A-Za-z0-9._-]+')
        ->name('uploads.show');

    Route::get('/akun', [AccountController::class, 'index'])->name('account.index');
    Route::put('/akun', [AccountController::class, 'update'])->name('account.update');
    Route::put('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/anggota', [MemberController::class, 'index'])->name('members.index');
    Route::post('/anggota', [MemberController::class, 'store'])->name('members.store');
    Route::get('/anggota/{user}', [MemberController::class, 'show'])->name('members.show');
    Route::put('/anggota/{user}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/anggota/{user}', [MemberController::class, 'destroy'])->name('members.destroy');

    Route::patch('/pembayaran/{payment}/verifikasi', [PaymentController::class, 'verify'])->name('payments.verify');

    Route::get('/pengaturan', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/pengaturan', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/pengaturan/periode', [SettingsController::class, 'upsertPeriod'])->name('settings.period');
    Route::post('/pengaturan/pengeluaran', [SettingsController::class, 'storeExpense'])->name('settings.expense.store');
    Route::delete('/pengaturan/pengeluaran/{expense}', [SettingsController::class, 'destroyExpense'])->name('settings.expense.destroy');
});

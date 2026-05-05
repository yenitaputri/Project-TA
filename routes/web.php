<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\DokumenKontrakController;
use App\Http\Controllers\ReminderContractController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dokumen kontrak
    Route::post('/dokumen-kontrak/store', [DokumenKontrakController::class, 'store'])
        ->name('dokumen_kontrak.store');

    Route::get('/dokumen-kontrak/{dokumen}/review', [DokumenKontrakController::class, 'review'])
        ->name('dokumen_kontrak.review');

    Route::post('/dokumen-kontrak/{dokumen}/confirm', [PelangganController::class, 'storeFromDokumen'])
        ->name('pelanggan.storeFromDokumen');

    // Pelanggan
    Route::prefix('pelanggan')->group(function () {
        Route::get('/', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::get('/{pelanggan}', [PelangganController::class, 'show'])->name('pelanggan.show');
        Route::get('/{pelanggan}/download-kontrak', [PelangganController::class, 'downloadKontrak'])->name('pelanggan.download');
    });

    // Reminder kontrak
    Route::get('/reminder-kontrak', [ReminderContractController::class, 'index'])
        ->name('reminder-kontrak.index');

    Route::get('/reminder-kontrak/generate-logs', [ReminderContractController::class, 'generateLogs'])
        ->name('reminder-kontrak.generate-logs');

        Route::get('/reminder-kontrak/send-pending-emails', [ReminderContractController::class, 'sendPendingEmails'])
        ->name('reminder-kontrak.send-pending-emails');
});

require __DIR__ . '/auth.php';
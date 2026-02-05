<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Bidan\ArtikelKesehatanController;
use App\Http\Controllers\Bidan\DashboardController as BidanDashboard;
use App\Http\Controllers\Desa\AnakController;
use App\Http\Controllers\Desa\DashboardController as DesaDashboard;
use App\Http\Controllers\Desa\WargaController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\ChatbotController;
use App\Http\Controllers\Desa\JadwalPosyanduController;
use App\Http\Controllers\Desa\KehadiranPosyanduController;
use App\Http\Controllers\KmsAnakController;
use App\Http\Controllers\KmsIbuController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ====================== BIDAN ROUTES ======================
Route::middleware(['auth', 'role:bidan'])->group(function () {
    Route::get('/bidan/dashboard', [BidanDashboard::class, 'index'])
        ->name('bidan.dashboard');

    Route::resource('kms-ibu', KmsIbuController::class);
    Route::resource('kms-anak', KmsAnakController::class);

    Route::resource('warga', WargaController::class)->names('bidan.warga');
    Route::resource('anak', AnakController::class)->names('bidan.anak');

    Route::get('/bidan/anak', [AnakController::class, 'index'])->name('bidan.anak.index');
    Route::resource('artikel', ArtikelKesehatanController::class);

    // Fitur Cetak & Grafik Bidan
    Route::prefix('bidan')->name('bidan.')->group(function () {
        Route::get('/anak/{anak}/grafik', [AnakController::class, 'grafik'])->name('anak.grafik');
        Route::get('/anak/{anak}/cetak', [AnakController::class, 'cetak'])->name('anak.cetak');
        Route::get('/warga/{warga}/grafik', [WargaController::class, 'grafik'])->name('warga.grafik');
    });
});

// ====================== PETUGAS DESA ROUTES ======================
Route::middleware(['auth', 'role:petugas_desa,bidan'])
    ->prefix('desa')
    ->name('desa.')
    ->group(function () {

        Route::get('/dashboard', [DesaDashboard::class, 'index'])->name('dashboard');

        // Master Data
        Route::resource('/warga', WargaController::class);
        Route::resource('/anak', AnakController::class);

        // Jadwal Posyandu & Kehadiran
        Route::resource('jadwal-posyandu', JadwalPosyanduController::class);
        Route::get('jadwal-posyandu-rekap', [KehadiranPosyanduController::class, 'rekapBulanan'])->name('jadwal-posyandu.rekap');
        Route::post('jadwal-posyandu/{jadwal}/kehadiran', [KehadiranPosyanduController::class, 'store'])->name('jadwal-posyandu.kehadiran.store');

        // Grafik & Cetak (Akses Petugas)
        Route::get('/anak/{anak}/grafik', [AnakController::class, 'grafik'])->name('anak.grafik');
        Route::get('/anak/{anak}/cetak', [AnakController::class, 'cetak'])->name('anak.cetak');
        Route::get('/warga/{warga}/grafik', [WargaController::class, 'grafik'])->name('warga.grafik');
    });
// ====================== USER ROUTES (WARGA) ======================
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Dashboard & Jadwal
        Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
        Route::get('/jadwal', [UserDashboard::class, 'jadwalIndex'])->name('jadwal.index');

        // Artikel Kesehatan
        Route::prefix('artikel')->name('artikel.')->group(function () {
            Route::get('/', [UserDashboard::class, 'artikelIndex'])->name('index');
            Route::get('/{id}', [UserDashboard::class, 'show'])->name('show');
        });

        // Grafik Kesehatan (Sistem Pencarian/Lookup)
        Route::prefix('grafik')->name('grafik.')->group(function () {

            // 1. Grafik Anak
            Route::get('/anak', [UserDashboard::class, 'daftarAnak'])->name('anak.list');
            Route::get('/anak/{id}', [UserDashboard::class, 'grafikAnakShow'])->name('anak.show');

            // 2. Grafik Ibu (INI YANG HILANG/SALAH SEBELUMNYA)
            // Pastikan nama route-nya 'ibu.list' agar sesuai dengan dashboard
            Route::get('/ibu', [UserDashboard::class, 'daftarIbu'])->name('ibu.list'); // <<< PERBAIKAN PENTING
            Route::get('/ibu/{id}', [UserDashboard::class, 'grafikIbuShow'])->name('ibu.show');
        });

        // Layanan Chatbot AI
        Route::prefix('chatbot')->name('chatbot.')->group(function () {
            Route::post('/send', [ChatbotController::class, 'sendMessage'])->name('send');
            Route::get('/history', [ChatbotController::class, 'getHistory'])->name('history');
            Route::delete('/history', [ChatbotController::class, 'clearHistory'])->name('clear');
        });
    });
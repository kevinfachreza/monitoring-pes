<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnalisaController;
use App\Http\Controllers\AnalisaKehadiranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormMonitoringController;
use App\Http\Controllers\Pengaturan\KawasanController as PengaturanKawasanController;
use App\Http\Controllers\Pengaturan\NegaraController as PengaturanNegaraController;
use App\Http\Controllers\Pengaturan\TargetBulananController as PengaturanTargetBulananController;
use App\Http\Controllers\Pengaturan\TargetTahunanController as PengaturanTargetTahunanController;
use App\Http\Controllers\Pengaturan\TargetTriwulanController as PengaturanTargetTriwulanController;
use App\Http\Controllers\Pengaturan\UserController as PengaturanUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/analisa', AnalisaController::class)->name('analisa.index');
    Route::get('/analisa-kehadiran', AnalisaKehadiranController::class)->name('analisa-kehadiran.index');

    Route::get('/form', [FormMonitoringController::class, 'index'])->name('form.index');
    Route::get('/form/create', [FormMonitoringController::class, 'create'])->name('form.create');
    Route::post('/form', [FormMonitoringController::class, 'store'])->name('form.store');
    Route::get('/form/{form}/edit', [FormMonitoringController::class, 'edit'])->name('form.edit');
    Route::put('/form/{form}', [FormMonitoringController::class, 'update'])->name('form.update');
    Route::delete('/form/{form}', [FormMonitoringController::class, 'destroy'])->name('form.destroy');
    Route::get('/form/{form}/file', [FormMonitoringController::class, 'download'])->name('form.file');

    Route::get('/pengaturan', function () {
        return redirect()->route('pengaturan.pengguna');
    })->name('pengaturan.index');

    Route::get('/pengaturan/pengguna', [PengaturanUserController::class, 'index'])->name('pengaturan.pengguna');
    Route::get('/pengaturan/pengguna/create', [PengaturanUserController::class, 'create'])->name('pengaturan.pengguna.create');
    Route::post('/pengaturan/pengguna', [PengaturanUserController::class, 'store'])->name('pengaturan.pengguna.store');
    Route::get('/pengaturan/pengguna/{user}/edit', [PengaturanUserController::class, 'edit'])->name('pengaturan.pengguna.edit');
    Route::put('/pengaturan/pengguna/{user}', [PengaturanUserController::class, 'update'])->name('pengaturan.pengguna.update');
    Route::post('/pengaturan/pengguna/{user}/reset-password', [PengaturanUserController::class, 'resetPassword'])->name('pengaturan.pengguna.reset-password');

    Route::get('/pengaturan/negara', [PengaturanNegaraController::class, 'index'])->name('pengaturan.negara');
    Route::get('/pengaturan/negara/create', [PengaturanNegaraController::class, 'create'])->name('pengaturan.negara.create');
    Route::post('/pengaturan/negara', [PengaturanNegaraController::class, 'store'])->name('pengaturan.negara.store');
    Route::get('/pengaturan/negara/{negara}/edit', [PengaturanNegaraController::class, 'edit'])->name('pengaturan.negara.edit');
    Route::put('/pengaturan/negara/{negara}', [PengaturanNegaraController::class, 'update'])->name('pengaturan.negara.update');
    Route::delete('/pengaturan/negara/{negara}', [PengaturanNegaraController::class, 'destroy'])->name('pengaturan.negara.destroy');

    Route::get('/pengaturan/kawasan', [PengaturanKawasanController::class, 'index'])->name('pengaturan.kawasan');
    Route::get('/pengaturan/kawasan/create', [PengaturanKawasanController::class, 'create'])->name('pengaturan.kawasan.create');
    Route::post('/pengaturan/kawasan', [PengaturanKawasanController::class, 'store'])->name('pengaturan.kawasan.store');
    Route::get('/pengaturan/kawasan/{kawasan}/edit', [PengaturanKawasanController::class, 'edit'])->name('pengaturan.kawasan.edit');
    Route::put('/pengaturan/kawasan/{kawasan}', [PengaturanKawasanController::class, 'update'])->name('pengaturan.kawasan.update');
    Route::delete('/pengaturan/kawasan/{kawasan}', [PengaturanKawasanController::class, 'destroy'])->name('pengaturan.kawasan.destroy');

    Route::get('/pengaturan/target', [PengaturanTargetBulananController::class, 'index'])->name('pengaturan.target');
    Route::post('/pengaturan/target', [PengaturanTargetBulananController::class, 'update'])->name('pengaturan.target.update');
    Route::get('/pengaturan/target-triwulan', [PengaturanTargetTriwulanController::class, 'index'])->name('pengaturan.target-triwulan');
    Route::post('/pengaturan/target-triwulan', [PengaturanTargetTriwulanController::class, 'update'])->name('pengaturan.target-triwulan.update');
    Route::get('/pengaturan/target-tahunan', [PengaturanTargetTahunanController::class, 'index'])->name('pengaturan.target-tahunan');
    Route::post('/pengaturan/target-tahunan', [PengaturanTargetTahunanController::class, 'update'])->name('pengaturan.target-tahunan.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

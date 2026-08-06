<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
})->name('welcome');

// Auth routes
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

// Group routes yang harus login
Route::middleware('checkLogin')->group(function () {

    // Dashboard (Bisa diakses Admin & Karyawan)
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ROUTE KHUSUS ADMIN
    Route::middleware('checkRole:Admin')->group(function () {
        // User Management
        Route::get('user', [UserController::class, 'index'])->name('user');
        Route::get('user/create', [UserController::class, 'create'])->name('userCreate');
        Route::post('user/store', [UserController::class, 'store'])->name('userStore');
        Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('userEdit');
        Route::post('user/update/{id}', [UserController::class, 'update'])->name('userUpdate');
        Route::delete('user/destroy/{id}', [UserController::class, 'destroy'])->name('userDestroy');

        // Buat, Edit & Hapus Tugas
        Route::get('tugas/create', [TugasController::class, 'create'])->name('tugasCreate');
        Route::post('tugas/store', [TugasController::class, 'store'])->name('tugasStore');
        Route::get('tugas/edit/{id}', [TugasController::class, 'edit'])->name('tugasEdit');
        Route::post('tugas/update/{id}', [TugasController::class, 'update'])->name('tugasUpdate');
        Route::delete('tugas/destroy/{id}', [TugasController::class, 'destroy'])->name('tugasDestroy');
    });

    // ROUTE AKSES BERSAMA (Admin & Karyawan)
    Route::get('tugas', [TugasController::class, 'index'])->name('tugas');
    Route::get('tugas/kanban', [TugasController::class, 'kanban'])->name('tugasKanban');
    Route::get('tugas/show/{id}', [TugasController::class, 'show'])->name('tugasShow');
    Route::post('tugas/status/{id}', [TugasController::class, 'updateStatus'])->name('tugasUpdateStatus');
    Route::post('tugas/komentar/{id}', [TugasController::class, 'storeKomentar'])->name('tugasStoreKomentar');

    // Export Laporan
    Route::get('tugas/export/pdf', [TugasController::class, 'exportPdf'])->name('tugasExportPdf');
    Route::get('tugas/export/excel', [TugasController::class, 'exportExcel'])->name('tugasExportExcel');
});

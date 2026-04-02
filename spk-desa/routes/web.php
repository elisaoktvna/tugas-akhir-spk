<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerbandinganController;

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
    return view('landing-page.index');
});

// mulaiiii bismillah
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

// Auth: Hanya bisa diakses jika sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Admin
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])
        ->middleware('checkRole:admin')
        ->name('admin.dashboard');

    // Dashboard Verifikator
    Route::get('/verifikator/dashboard', [DashboardController::class, 'verifikatorDashboard'])
        ->middleware('checkRole:verifikator')
        ->name('verifikator.dashboard');
});

Route::middleware(['auth', 'checkRole:admin'])->group(function () {
    // user
    Route::resource('users', UserController::class);

    // kriteria
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
    Route::get('/kriteria/{id}/edit', [KriteriaController::class, 'edit'])->name('kriteria.edit');
    Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');

    // warga
    // (Resource)
    // Ini mencakup:
    // GET /warga (index)
    // GET /warga/create (create)
    // POST /warga (store)
    // GET /warga/{id}/edit (edit)
    // PUT /warga/{id} (update)
    // DELETE /warga/{id} (destroy)
    // Route::resource('warga', WargaController::class);

    // Rute Perbandingan Fuzzy AHP
    Route::get('/perbandingan', [PerbandinganController::class, 'index'])->name('perbandingan.index');
    Route::post('/perbandingan/hitung', [PerbandinganController::class, 'hitung'])->name('perbandingan.hitung');
    Route::get('/perbandingan/detail', [PerbandinganController::class, 'detail'])->name('perbandingan.detail');
    Route::post('/perhitungan/hapus-pakar', [PerbandinganController::class, 'hapusPakar'])->name('perbandingan.hapus_pakar');

    // Route::get('/perangkingan', [RankingController::class, 'index'])->name('perangkingan.index');
    // Route::get('/perankingan/pdf', [RankingController::class, 'exportPdf'])->name('ranking.pdf');
    // Route::get('/perankingan/excel', [RankingController::class, 'exportExcel'])->name('ranking.excel');
    // Route::get('/perankingan/{id}/detail', [RankingController::class, 'show'])->name('ranking.show');
});

Route::middleware(['auth', 'checkRole:admin,verifikator'])->group(function () {
    // warga
    // (Resource)
    // Ini mencakup:
    // GET /warga (index)
    // GET /warga/create (create)
    // POST /warga (store)
    // GET /warga/{id}/edit (edit)
    // PUT /warga/{id} (update)
    // DELETE /warga/{id} (destroy)
    Route::resource('warga', WargaController::class);

    Route::get('/perangkingan', [RankingController::class, 'index'])->name('perangkingan.index');
    Route::get('/perankingan/pdf', [RankingController::class, 'exportPdf'])->name('ranking.pdf');
    Route::get('/perankingan/excel', [RankingController::class, 'exportExcel'])->name('ranking.excel');
    Route::get('/perankingan/{id}/detail', [RankingController::class, 'show'])->name('ranking.show');

});

Route::middleware(['auth', 'checkRole:verifikator'])->group(function () {
    Route::get('/verifikasi', [WargaController::class, 'verifikasiIndex'])->name('verifikasi.index');
    Route::get('/verifikasi/{id}', [WargaController::class, 'verifikasiShow'])->name('verifikasi.show');
    Route::post('/verifikasi/{id}/proses', [WargaController::class, 'verifikasiProses'])->name('verifikasi.proses');
});

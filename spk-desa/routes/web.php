<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/admin', function () {
    return view('admin.admin');
});

Route::get('/kriteria', function () {
    return view('kriteria.kriteria');
});

Route::get('/warga', function () {
    return view('warga.warga');
});

Route::get('/perhitungan', function () {
    return view('perhitungan.perhitungan');
});

Route::get('/perangkingan', function () {
    return view('perangkingan.perangkingan');
});

Route::get('/riwayat', function () {
    return view('riwayat.riwayat');
});

Route::get('/verifikasi', function () {
    return view('verifikasi.verifikasidokumen');
});

Route::get('/login', [UserController::class, 'formLogin']);
Route::post('/prosesLogin', [UserController::class, 'login']);
Route::get('/register', [UserController::class, 'formRegister']);
Route::post('/prosesRegister', [UserController::class, 'register']);

<?php

use App\Http\Controllers\AuthSessionController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\InventoriController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\RegistrasiAkunController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('main')
        : redirect()->route('login');
})->name('root');

Route::middleware('guest')->group(function () {
    Route::get('/signin', [AuthSessionController::class, 'formSignIn'])->name('login');
    Route::post('/signin', [AuthSessionController::class, 'prosesSignIn'])->name('signin.aksi');

    Route::get('/signup', [RegistrasiAkunController::class, 'formSignUp'])->name('signup');
    Route::post('/signup', [RegistrasiAkunController::class, 'simpanSignUp'])->name('signup.simpan');
});

Route::middleware('auth')->group(function () {
    Route::get('/main', [AuthSessionController::class, 'berandaMain'])->name('main');
    Route::post('/signout', [AuthSessionController::class, 'prosesSignOut'])->name('signout');

    Route::resource('inventori', InventoriController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('dosen', DosenController::class);
});

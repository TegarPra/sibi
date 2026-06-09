<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserSettingsController;


// login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// register
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.process');

// bagian admin
Route::prefix('admin')->middleware('auth')->group(function(){

    Route::get('dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');

    Route::get('add', [AdminController::class,'create'])->name('admin.add');
    Route::post('store', [AdminController::class,'store'])->name('admin.store');

    Route::post('delete/{user}', [AdminController::class,'destroy'])->name('admin.user.delete');
});

// dashboard user
Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->name('user.dashboard')->middleware('auth');


// bagian deteksi 
Route::get('/detect', function () {
    return view('user.detect'); // halaman deteksi terpisah
})->name('user.detect');

//kamus
Route::get('/kamus', function() {
    return view('user.kamus');
})->name('user.kamus');


// penagutran user
Route::get('/user/settings', [UserSettingsController::class, 'index'])
     ->middleware('auth')   // pastikan hanya user login
     ->name('user.settings');

//bagian login default (jangan ddi utak atik)
Route::get('/', function () {
    return view('auth.login');
})->name('login');
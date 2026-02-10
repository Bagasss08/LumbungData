<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\InfoDesaController;
use App\Http\Controllers\Admin\RumahTanggaController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\PenggunaController;

/*
|--------------------------------------------------------------------------
| ROOT / FRONTEND
|--------------------------------------------------------------------------
| Akses utama website
*/
Route::get('/', function () {

    // pastikan tabel users ada
    if (!DB::getSchemaBuilder()->hasTable('users')) {
        abort(500, 'Tabel users belum ada.');
    }

    // jika belum ada user → setup admin
    if (DB::table('users')->count() === 0) {
        return redirect()->route('register');
    }

    // jika user sudah ada → frontend
    return view('frontend.home');
})->name('frontend.home');


/*
|--------------------------------------------------------------------------
| AUTH (ADMIN ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // login admin
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // register admin pertama (setup awal)
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
        ->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    

    Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/info-desa/wilayah-administratif', [
            InfoDesaController::class,
            'wilayahAdministratif'
        ])->name('info-desa.wilayah-administratif');

    });

    Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/rumah-tangga', [
            RumahTanggaController::class,
            'index'
        ])->name('rumah-tangga.index');

    });

    Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/artikel', [
            ArtikelController::class,
            'index'
        ])->name('artikel.index');

    });

    Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/pengguna', [
            PenggunaController::class,
            'index'
        ])->name('pengguna.index');

    });
    
});

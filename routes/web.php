<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PribadiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProgdiController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home.index');

// Pribadi
Route::prefix('pribadi')->group(function(){
    Route::get('/', [PribadiController::class, 'index'])->name('pribadi.index');
    Route::get('/create', [PribadiController::class, 'create'])->name('pribadi.create');
    Route::post('/store', [PribadiController::class, 'store'])->name('pribadi.store');
    Route::get('/edit/{id}', [PribadiController::class, 'edit'])->name('pribadi.edit');
    Route::put('/update/{id}', [PribadiController::class, 'update'])->name('pribadi.update');
    Route::delete('/delete/{id}', [PribadiController::class, 'destroy'])->name('pribadi.destroy');
});

// Progdi
Route::resource('progdi', ProgdiController::class);

// Mahasiswa
Route::prefix('mahasiswa')->group(function() {
    Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/daftar/{id}', [MahasiswaController::class, 'daftar'])->name('mahasiswa.daftar');
    Route::post('/store', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
    Route::get('/search', [MahasiswaController::class, 'search'])->name('search');
});

// Resource routes (optional, sudah ada prefix di atas, tapi bisa tetap)
Route::resource('pribadi', PribadiController::class);
Route::resource('mahasiswa', MahasiswaController::class);

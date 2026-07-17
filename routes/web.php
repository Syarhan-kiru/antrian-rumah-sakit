<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\LoketController;
use App\Http\Controllers\DisplayController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/ambil-antrian', [AntrianController::class, 'index'])
    ->name('antrian.index');

Route::post('/ambil-antrian', [AntrianController::class, 'store'])
    ->name('antrian.store');

Route::get('/antrian/{antrian}/tiket', [AntrianController::class, 'tiket'])
    ->name('antrian.tiket');

Route::get('/display', [DisplayController::class, 'index'])
    ->name('display.index');

Route::get('/display/data', [DisplayController::class, 'data'])
    ->name('display.data');

Route::get('/loket/{loket}', [LoketController::class, 'index'])
    ->whereNumber('loket')
    ->name('loket.index');

Route::get('/loket/{loket}/data', [LoketController::class, 'data'])
    ->whereNumber('loket')
    ->name('loket.data');

Route::post('/loket/{loket}/panggil', [LoketController::class, 'panggil'])
    ->whereNumber('loket')
    ->name('loket.panggil');

Route::post('/loket/{loket}/berikutnya', [LoketController::class, 'berikutnya'])
    ->whereNumber('loket')
    ->name('loket.berikutnya');

Route::post('/loket/{loket}/selesai-utama', [LoketController::class, 'selesaiUtama'])
    ->whereNumber('loket')
    ->name('loket.selesai-utama');

Route::post('/loket/{loket}/skipped/{antrian}/panggil', [LoketController::class, 'panggilSkipped'])
    ->whereNumber('loket')
    ->name('loket.skipped.panggil');

Route::post('/loket/{loket}/skipped/{antrian}/selesai', [LoketController::class, 'selesaiSkipped'])
    ->whereNumber('loket')
    ->name('loket.skipped.selesai');
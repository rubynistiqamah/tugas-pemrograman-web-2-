<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\LaguController;
use App\Http\Controllers\PenyanyiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return to_route('lagu.index');
});

Route::get('/lagu', [LaguController::class, 'index'])->name('lagu.index');
Route::get('/lagu/create', [LaguController::class, 'create'])->name('lagu.create');
Route::get('/lagu/{lagu}', [LaguController::class, 'show'])->name('lagu.show');
Route::post('/lagu', [LaguController::class, 'store'])->name('lagu.store');
Route::get('/lagu/{lagu}/edit', [LaguController::class, 'edit'])->name('lagu.edit');
Route::put('/lagu/{lagu}/edit', [LaguController::class, 'update'])->name('lagu.update');
Route::delete('/lagu/{lagu}/edit', [LaguController::class, 'destroy'])->name('lagu.destroy');

Route::get('/penyanyi', [PenyanyiController::class, 'index'])->name('penyanyi.index');
Route::get('/penyanyi/create', [PenyanyiController::class, 'create'])->name('penyanyi.create');
Route::post('/penyanyi', [PenyanyiController::class, 'store'])->name('penyanyi.store');
Route::get('/penyanyi/{penyanyi}/edit', [PenyanyiController::class, 'edit'])->name('penyanyi.edit');
Route::get('/penyanyi/{penyanyi}', [PenyanyiController::class, 'show'])->name('penyanyi.show');
Route::delete('/penyanyi/{penyanyi}', [PenyanyiController::class, 'destroy'])->name('penyanyi.destroy');
Route::put('/penyanyi/{penyanyi}', [PenyanyiController::class, 'update'])->name('penyanyi.update');

Route::get('/album', [AlbumController::class, 'index'])->name('album.index');
Route::get('/album/create', [AlbumController::class, 'create'])->name('album.create');
Route::post('/album', [AlbumController::class, 'store'])->name('album.store');
Route::get('/album/{album}/edit', [AlbumController::class, 'edit'])->name('album.edit');
Route::put('/album/{album}', [AlbumController::class, 'update'])->name('album.update');
Route::delete('/album/{album}', [AlbumController::class, 'destroy'])->name('album.destroy');
Route::get('/album/{album}', [AlbumController::class, 'show'])->name('album.show');
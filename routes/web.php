<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImagenController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('imagenes.index');
});

Route::get('/imagenes', [ImagenController::class, 'index'])->name('imagenes.index');
Route::get('/imagenes/create', [ImagenController::class, 'create'])->name('imagenes.create');
Route::post('/imagenes', [ImagenController::class, 'store'])->name('imagenes.store');

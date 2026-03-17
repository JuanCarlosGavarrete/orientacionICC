<?php
// routes/web.php

use App\Http\Controllers\EncuestaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EncuestaController::class, 'index'])->name('encuesta.index');
Route::post('/encuesta', [EncuestaController::class, 'store'])->name('encuesta.store');
Route::get('/encuesta/resultado/{id}', [EncuestaController::class, 'resultado'])->name('encuesta.resultado');
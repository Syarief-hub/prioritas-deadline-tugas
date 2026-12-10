<?php

use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TugasController::class, 'index'])->name('tugas.index');
Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
Route::patch('/tugas/{tugas}/selesai', [TugasController::class, 'selesai'])->name('tugas.selesai');
Route::delete('/tugas/{tugas}', [TugasController::class, 'destroy'])->name('tugas.destroy');

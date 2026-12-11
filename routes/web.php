<?php

use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TugasController::class, 'index'])->name('tugas.index');
Route::post('/tugas', [TugasController::class, 'store'])->name('tugas.store');
Route::post('/tugas/contoh', [TugasController::class, 'contoh'])->name('tugas.contoh');
Route::get('/tugas/{tugas}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
Route::put('/tugas/{tugas}', [TugasController::class, 'update'])->name('tugas.update');
Route::delete('/tugas/{tugas}', [TugasController::class, 'destroy'])->name('tugas.destroy');
Route::patch('/tugas/{tugas}/selesai', [TugasController::class, 'selesaikan'])->name('tugas.selesai');
Route::patch('/tugas/{tugas}/batal', [TugasController::class, 'batalkan'])->name('tugas.batal');

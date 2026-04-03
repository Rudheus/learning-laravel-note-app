<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TugasController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tugas', [TugasController::class, 'index']);
Route::patch('/tugas/{tugas}/selesai', [TugasController::class, 'selesai']);
Route::delete('/tugas/{tugas}', [TugasController::class, 'hapus']);
Route::post('/tugas', [TugasController::class, 'store']);
Route::resource('tugas', TugasController::class);
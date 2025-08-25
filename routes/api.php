<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PesertaController;
use App\Http\Controllers\Api\SesiController;
use App\Http\Controllers\Api\AbsensiController;

Route::post('/peserta', [PesertaController::class, 'store']);
Route::get('/peserta/{id}/riwayat', [PesertaController::class, 'riwayat']);
Route::post('/sesi', [SesiController::class, 'store']);
Route::get('/sesi', [SesiController::class, 'index']);
Route::post('/absen', [AbsensiController::class, 'absen']);

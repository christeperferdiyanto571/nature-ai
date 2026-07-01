<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;

// 1. Pastikan alamat utama (/) mengarah ke fungsi 'index'
Route::get('/', [AIController::class, 'index']);

// 2. Pastikan alamat (/predict) untuk kirim data
Route::post('/predict', [AIController::class, 'predict'])->name('predict');

// 3. Jalur pengaman jika user refresh halaman hasil
Route::get('/predict', function () {
    return redirect('/');
});
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KinerjaController;
use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\HelloWorldController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Untuk manajemen API Provinsi
Route::get('/lihat-provinsi', [ProvinceController::class, 'lihatdataAPI']);
Route::post('/save-provinsi', [ProvinceController::class, 'saveToDatabase']);

Route::get('/provinsi', [ProvinceController::class, 'index']);
Route::get('/provinsi/{id}', [ProvinceController::class, 'show']);
Route::post('/create-provinsi', [ProvinceController::class, 'store']);
Route::put('/update-provinsi/{id}', [ProvinceController::class, 'update']);
Route::delete('/delete-provinsi/{id}', [ProvinceController::class, 'destroy']);

// Route untuk Kinerja
Route::post('/predikat-kinerja', [KinerjaController::class, 'hitung']);

// Route untuk HelloWorld
Route::post('/helloworld', [HelloWorldController::class, 'helloworld']);
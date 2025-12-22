<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ItemController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini tempat mendaftarkan API routes untuk aplikasi.
| Routes ini otomatis pakai prefix "api".
|
*/

// API Public (Bisa diakses tanpa login)
Route::get('/items', [ItemController::class, 'index']); // Ambil semua data
Route::get('/items/{id}', [ItemController::class, 'show']); // Ambil 1 data

// API User (Bawaan Laravel, biarkan saja)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
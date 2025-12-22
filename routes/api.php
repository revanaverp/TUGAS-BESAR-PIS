<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ItemController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route Default (Bawaan Laravel untuk cek user login)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --- API KAMPUSFINDS ---

// 1. Ambil Semua Data Barang (GET http://127.0.0.1:8000/api/items)
Route::get('/items', [ItemController::class, 'index']);

// 2. Ambil Detail 1 Barang (GET http://127.0.0.1:8000/api/items/1)
Route::get('/items/{id}', [ItemController::class, 'show']);
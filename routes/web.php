<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AdminController; 
use App\Models\Item; 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN LANDING PAGE (Root URL)
Route::get('/', function () {
    return view('landing');
})->name('home');

// 2. HALAMAN LIST PENCARIAN BARANG (Public)
Route::get('/items', [ItemController::class, 'index'])->name('items.index');

// 3. GROUP KHUSUS USER LOGIN (Mahasiswa/Dosen/Admin pun bisa akses ini untuk profilnya)
Route::middleware('auth')->group(function () {
    
    // --- DASHBOARD USER BIASA ---
    Route::get('/dashboard', function () {
        $userId = Auth::id();
        
        // Ambil barang user (Active & Resolved)
        $activeItems = Item::where('user_id', $userId)->where('status', 'active')->latest()->get();
        $historyItems = Item::where('user_id', $userId)->where('status', 'resolved')->latest()->get();

        return view('dashboard', compact('activeItems', 'historyItems'));
    })->middleware(['verified'])->name('dashboard');

    // --- PROFIL USER ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- CRUD ITEMS (User Biasa) ---
    // index & show dikecualikan karena sudah ada rute public-nya
    Route::resource('items', ItemController::class)->except(['index', 'show']);

    // Rute: Tandai Selesai
    Route::patch('/items/{item}/complete', [ItemController::class, 'complete'])->name('items.complete');
});

// 4. GROUP KHUSUS ADMIN (Hanya Role 'admin')
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Admin Hapus Laporan & User
    Route::delete('/items/{item}', [AdminController::class, 'destroyItem'])->name('admin.items.destroy');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    // Admin Edit Item
    Route::get('/items/{item}/edit', [AdminController::class, 'editItem'])->name('admin.items.edit');
    Route::put('/items/{item}', [AdminController::class, 'updateItem'])->name('admin.items.update');

    // --- FITUR BARU: ADMIN TAMBAH USER ---
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create'); // Menampilkan Form
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store'); // Proses Simpan
});

// 5. HALAMAN DETAIL BARANG (Wajib di paling bawah)
// Agar URL seperti '/items/create' tidak dianggap sebagai ID 'create'
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

require __DIR__.'/auth.php';
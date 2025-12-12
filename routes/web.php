<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AdminController; // Pastikan ini ada
use App\Models\Item; 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; 

// 1. HALAMAN DEPAN (Wajib paling atas)
Route::get('/', [ItemController::class, 'index'])->name('items.index');

// 2. HALAMAN KHUSUS USER LOGIN (Mahasiswa/Dosen)
Route::middleware('auth')->group(function () {
    
    // --- DASHBOARD USER BIASA (Mahasiswa) ---
    Route::get('/dashboard', function () {
        $userId = Auth::id();
        
        // Ambil barang yang masih AKTIF (status = active) milik user ini
        $activeItems = Item::where('user_id', $userId)
                            ->where('status', 'active')
                            ->latest()
                            ->get();

        // Ambil barang yang sudah SELESAI (status = resolved) milik user ini
        $historyItems = Item::where('user_id', $userId)
                             ->where('status', 'resolved')
                             ->latest()
                             ->get();

        // Kirim dua data tersebut ke tampilan dashboard
        return view('dashboard', compact('activeItems', 'historyItems'));
    })->middleware(['verified'])->name('dashboard');
    // -------------------------------------

    // Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Items (Create, Store, Edit, Update, Destroy)
    Route::resource('items', ItemController::class)->except(['index', 'show']);

    // Rute: Tandai Selesai (Untuk User Biasa)
    Route::patch('/items/{item}/complete', [ItemController::class, 'complete'])->name('items.complete');
});

// 3. GROUP KHUSUS ADMIN (Hanya bisa diakses oleh role 'admin')
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Admin Hapus Laporan & User
    Route::delete('/items/{item}', [AdminController::class, 'destroyItem'])->name('admin.items.destroy');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    // --- FITUR BARU: ADMIN EDIT ITEM ---
    Route::get('/items/{item}/edit', [AdminController::class, 'editItem'])->name('admin.items.edit');
    Route::put('/items/{item}', [AdminController::class, 'updateItem'])->name('admin.items.update');
});

// 4. HALAMAN DETAIL BARANG (Wajib ditaruh di paling BAWAH)
// Agar '/items/create' atau '/admin/...' tidak dianggap sebagai '/items/{id}'
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

require __DIR__.'/auth.php';
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\User; // Import Model User
use Illuminate\Support\Facades\Hash; // Import Hash untuk enkripsi password
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     * Menampilkan statistik dan daftar data
     */
    public function index()
    {
        // 1. Ambil Statistik
        $reports_count = Item::count();
        $users_count = User::count(); // Menghitung total semua user terdaftar

        // 2. Ambil Data untuk Tabel
        $items = Item::latest()->get(); // Data Barang
        $users = User::latest()->get(); // Data User

        // 3. Kirim ke View
        return view('admin.dashboard', compact('items', 'users', 'reports_count', 'users_count'));
    }

    /**
     * Hapus Barang (Item)
     */
    public function destroyItem($id)
    {
        $item = Item::findOrFail($id);
        
        // Hapus gambar jika ada (opsional, praktik yang baik agar storage tidak penuh)
        if ($item->image_path && file_exists(storage_path('app/public/' . $item->image_path))) {
            unlink(storage_path('app/public/' . $item->image_path));
        }

        $item->delete();

        return redirect()->back()->with('success', 'Laporan barang berhasil dihapus.');
    }

    /**
     * Hapus User
     */
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        
        // Mencegah Admin menghapus dirinya sendiri
        if ($user->id == auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    /**
     * Edit Barang (Tampilkan Form)
     */
    public function editItem($id)
    {
        $item = Item::findOrFail($id);
        return view('admin.items.edit', compact('item'));
    }

    /**
     * Update Barang (Proses Simpan Perubahan)
     */
    public function updateItem(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'status' => 'required|in:active,resolved',
        ]);

        $item->update([
            'title' => $request->title,
            'category' => $request->category,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data barang berhasil diperbarui.');
    }

    // --- FITUR BARU: TAMBAH USER ---

    /**
     * Tampilkan Form Tambah User
     */
    public function createUser()
    {
        return view('admin.users.create');
    }

    /**
     * Proses Simpan User Baru
     */
    public function storeUser(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'], // Wajib konfirmasi password
            'usertype' => ['required', 'in:user,admin'], // Pilihan role
        ]);

        // 2. Simpan ke Database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Enkripsi password
            'usertype' => $request->usertype,
            'email_verified_at' => now(), // Otomatis verifikasi email agar bisa langsung login
        ]);

        // 3. Kembali ke Dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'User baru berhasil ditambahkan!');
    }
}
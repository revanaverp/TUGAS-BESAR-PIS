<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Menampilkan Dashboard Admin (Statistik & Data)
     */
    public function index()
    {
        // Hitung total data untuk statistik
        $totalItems = Item::count();
        // Hitung user yang role-nya student saja
        $totalUsers = User::where('role', 'student')->count();
        
        // Ambil SEMUA data barang (terbaru di atas)
        $allItems = Item::with('user')->latest()->get();
        
        // Ambil SEMUA data user (kecuali admin sendiri)
        $allUsers = User::where('role', '!=', 'admin')->get();

        return view('admin.dashboard', compact('totalItems', 'totalUsers', 'allItems', 'allUsers'));
    }

    /**
     * Admin menghapus barang (Bisa hapus punya siapa saja)
     */
    public function destroyItem(Item $item)
    {
        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }
        
        $item->delete();
        
        return redirect()->back()->with('success', 'Admin: Laporan berhasil dihapus.');
    }

    /**
     * Admin menghapus user (Banned mahasiswa)
     */
    public function destroyUser(User $user)
    {
        // Hapus user (Data barang miliknya juga akan terhapus jika setting database cascade, 
        // atau tetap ada tapi tanpa pemilik)
        $user->delete();
        
        return redirect()->back()->with('success', 'Admin: User berhasil dihapus.');
    }

    /**
     * [BARU] Menampilkan Form Edit khusus Admin
     */
    public function editItem(Item $item)
    {
        return view('admin.edit', compact('item'));
    }

    /**
     * [BARU] Menyimpan Perubahan Data dari Admin
     */
    public function updateItem(Request $request, Item $item)
    {
        // Validasi input
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'type' => 'required',
            'status' => 'required', // Admin berhak mengubah status (active/resolved)
            'image' => 'nullable|image|max:10240', // Max 10MB
        ]);

        // Ambil semua data input kecuali gambar
        $data = $request->except('image');

        // Jika Admin mengupload gambar baru
        if ($request->hasFile('image')) {
            // 1. Hapus gambar lama jika ada
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }
            // 2. Simpan gambar baru
            $path = $request->file('image')->store('items_images', 'public');
            $data['image_path'] = $path;
        }

        // Update database
        $item->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Admin: Data laporan berhasil diperbarui!');
    }
}
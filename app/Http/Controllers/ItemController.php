<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Menampilkan daftar semua barang (Halaman Utama)
     */
    public function index(Request $request)
    {
        // Mulai query, hanya ambil yang statusnya aktif
        $query = Item::query()->where('status', 'active');

        // 1. Filter Pencarian Teks (Judul atau Lokasi)
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        // 2. Filter Kategori (Fitur Baru)
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Ambil data terbaru dari database
        $items = $query->latest()->get();

        // Kirim data ke tampilan
        return view('items.index', compact('items'));
    }

    /**
     * Menampilkan formulir untuk melapor barang (Hanya User Login)
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Menyimpan data laporan baru ke Database
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required',
            'type' => 'required|in:lost,found',
            'description' => 'required',
            'date_event' => 'required|date',
            'location' => 'required',
            'contact_info' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240', // Max 10MB
        ]);

        $data = $request->except('image');
        $data['user_id'] = Auth::id(); // Ambil ID user yang sedang login
        $data['status'] = 'active'; // Default status
        
        // --- LOGIKA BARU: PEMBERSIHAN NOMOR KONTAK UNTUK WA ---
        // Hapus semua karakter non-digit (seperti spasi, strip, dll.)
        $cleaned_contact = preg_replace('/[^0-9]/', '', $request->contact_info);
        
        // Jika nomor diawali 0, biarkan saja sbg 08xxxx. Jika tidak, simpan apa adanya.
        // Konversi ke +62 akan dilakukan di View (Blade)
        if (substr($cleaned_contact, 0, 1) === '0' || substr($cleaned_contact, 0, 2) === '62') {
             $data['contact_info'] = $cleaned_contact;
        } else {
             // Jika input bukan nomor HP (misalnya ID Line), simpan input aslinya.
             $data['contact_info'] = $request->contact_info; 
        }
        // ------------------------------------------------------

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('items_images', 'public');
            $data['image_path'] = $path;
        }

        // Simpan ke database
        Item::create($data);

        return redirect()->route('items.index')->with('success', 'Laporan berhasil dibuat!');
    }

    /**
     * Menampilkan detail satu barang
     */
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    /**
     * Menampilkan form edit (Hanya Pemilik Postingan)
     */
    public function edit(Item $item)
    {
        // Cek kepemilikan
        if ($item->user_id !== Auth::id()) {
            abort(403, 'Anda tidak punya izin mengedit postingan ini.');
        }
        return view('items.edit', compact('item'));
    }

    /**
     * Memperbarui data di Database
     */
    public function update(Request $request, Item $item)
    {
        // Cek kepemilikan
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required',
            'category' => 'required', // <--- Wajib diisi saat edit
            'type' => 'required',
            'image' => 'nullable|image|max:10240', // Max 10MB
        ]);
        
        $data = $request->except('image');
        
        // --- PEMBERSIHAN NOMOR SAAT UPDATE (Wajib) ---
        $cleaned_contact = preg_replace('/[^0-9]/', '', $request->contact_info);
        if (substr($cleaned_contact, 0, 1) === '0' || substr($cleaned_contact, 0, 2) === '62') {
             $data['contact_info'] = $cleaned_contact;
        } else {
             $data['contact_info'] = $request->contact_info; 
        }
        // ---------------------------------------------

        if ($request->hasFile('image')) {
            // Hapus gambar lama agar hemat penyimpanan
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }
            $path = $request->file('image')->store('items_images', 'public');
            $data['image_path'] = $path;
        }

        $item->update($data);

        return redirect()->route('items.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Menghapus laporan
     */
    public function destroy(Item $item)
    {
        // Cek kepemilikan
        if ($item->user_id !== Auth::id()) {
            abort(403);
        }

        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
    }

    /**
     * Menandai barang sudah ditemukan/selesai
     */
    public function complete(Item $item)
    {
        if ($item->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak');
        }

        $item->update(['status' => 'resolved']);

        return redirect()->route('dashboard')->with('success', 'Alhamdulillah! Barang berhasil ditandai selesai.');
    }
}
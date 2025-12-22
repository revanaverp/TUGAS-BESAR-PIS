<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; // Wajib import ini untuk fitur foto
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman edit profil.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui informasi profil user (termasuk Foto Profil).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // 1. Isi data text (Nama & Email) dari validasi
        $request->user()->fill($request->validated());

        // 2. Jika email berubah, reset status verifikasi
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // 3. --- LOGIKA UPLOAD FOTO ---
        if ($request->hasFile('photo')) {
            
            // Validasi: Pastikan file adalah gambar & max 2MB
            $request->validate([
                'photo' => ['nullable', 'image', 'max:2048'], 
            ]);

            // Hapus foto lama jika user sudah punya foto sebelumnya
            // Agar penyimpanan server tidak penuh sampah file lama
            if ($request->user()->profile_photo_path) {
                Storage::disk('public')->delete($request->user()->profile_photo_path);
            }

            // Simpan foto baru ke folder 'profile-photos' di disk 'public'
            // Fungsi store() otomatis membuat nama file unik
            $path = $request->file('photo')->store('profile-photos', 'public');
            
            // Masukkan path/alamat file baru ke database user
            $request->user()->profile_photo_path = $path;
        }
        // -----------------------------

        // 4. Simpan semua perubahan ke database
        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Menghapus akun user.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        // Hapus foto profil juga saat akun dihapus (Opsional, untuk kebersihan)
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
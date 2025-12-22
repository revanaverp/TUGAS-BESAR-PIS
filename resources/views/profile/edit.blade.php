<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - KampusFinds</title>
    
    <link rel="icon" type="image/png" href="{{ asset('logo_telyu_new.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        html, body { font-family: 'Poppins', sans-serif; }
        .text-telyu-red { color: #B01E18; }
        .bg-telyu-red { background-color: #B01E18; }
        
        /* Dark Mode Override */
        .dark body { background-color: #121212; color: #e5e7eb; }
        .dark .bg-white { background-color: #1e1e1e; border-color: #333; color: #e5e7eb; }
        .dark .text-gray-900 { color: #ffffff; }
        .dark .text-gray-700 { color: #d1d5db; }
        .dark input { background-color: #2d2d2d; border-color: #444; color: white; }
    </style>
</head>
<body class="bg-[#F8F9FD] text-gray-800 antialiased transition-colors duration-300 min-h-screen">

    <nav class="bg-white sticky top-0 z-50 border-b border-gray-100 h-16 flex items-center shadow-sm">
        <div class="max-w-5xl w-full mx-auto px-4 flex justify-between items-center">
            <a href="{{ route('items.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-telyu-red transition font-medium text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Home
            </a>
            <span class="font-bold text-lg text-telyu-red">Pengaturan Akun</span>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
        
        @if (session('status') === 'profile-updated')
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2 shadow-sm animate-pulse">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>Profil berhasil diperbarui!</span>
            </div>
        @endif

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-r from-[#B01E18] to-[#7F1D1D]"></div>
            
            <div class="relative z-10 -mt-12">
                <div class="w-32 h-32 rounded-full border-[4px] border-white shadow-lg overflow-hidden bg-gray-100 mx-auto">
                    <img id="sidebar-avatar" 
                         src="{{ $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) . '?v=' . time() : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=B01E18&background=FEE2E2' }}" 
                         class="w-full h-full object-cover">
                </div>

                <div class="mt-4">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500 mt-1">{{ $user->email }}</p>
                    <div class="mt-3">
                        <span class="px-4 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-600 border border-blue-100">
                            {{ $user->role === 'admin' ? 'Administrator' : 'Mahasiswa' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3 w-full md:w-auto">
                <div class="p-2 bg-gray-100 rounded-lg dark:bg-gray-700 text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900">Mode Gelap</h4>
                    <p class="text-xs text-gray-500">Ubah tampilan aplikasi</p>
                </div>
                <button id="themeToggle" class="ml-auto md:ml-4 relative inline-flex h-6 w-11 items-center rounded-full bg-gray-200 transition-colors focus:outline-none">
                    <span id="themeToggleCircle" class="translate-x-1 inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200 shadow-sm"></span>
                </button>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="w-full md:w-auto">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 text-red-600 font-bold px-6 py-2 rounded-lg hover:bg-red-50 transition text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar Aplikasi
                </button>
            </form>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                <svg class="w-5 h-5 text-telyu-red" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <h3 class="text-lg font-bold text-gray-900">Edit Informasi Pribadi</h3>
            </div>
            
            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('patch')

                <div class="flex items-center gap-4 p-4 border border-gray-100 rounded-xl bg-gray-50">
                    <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-white shadow-sm flex-shrink-0">
                        <img id="form-avatar" 
                             src="{{ $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) . '?v=' . time() : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&color=B01E18&background=FEE2E2' }}" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex-grow">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ganti Foto Profil</label>
                        <input type="file" name="photo" accept="image/*" onchange="previewImage(event)"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-red-100 file:text-red-700 hover:file:bg-red-200 cursor-pointer">
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG. Maks 2MB.</p>
                        @error('photo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white text-gray-800" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Email Universitas</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white text-gray-800" required>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-6 mt-2">
                    <h4 class="text-sm font-bold text-telyu-red mb-4 flex items-center gap-2">Data Akademik</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Fakultas</label>
                            <input type="text" name="fakultas" value="{{ old('fakultas', $user->fakultas) }}" placeholder="Fakultas..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white text-gray-800">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Program Studi</label>
                            <input type="text" name="prodi" value="{{ old('prodi', $user->prodi) }}" placeholder="Prodi..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white text-gray-800">
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-6 mt-2">
                    <h4 class="text-sm font-bold text-telyu-red mb-4 flex items-center gap-2">Data Kontak & Pribadi</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white text-gray-800">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white text-gray-800">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nomor WhatsApp</label>
                            <input type="text" name="no_wa" value="{{ old('no_wa', $user->no_wa) }}" placeholder="08..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white text-gray-800">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Alamat Domisili</label>
                            <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition bg-white text-gray-800">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-8 border-t border-gray-100">
                    <button type="submit" class="bg-telyu-red hover:bg-[#8f120c] text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Ganti Kata Sandi</h3>
                    <p class="text-sm text-gray-500">Pastikan menggunakan password yang kuat.</p>
                </div>
            </div>

            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                @method('put')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Password Saat Ini</label>
                        <input type="password" name="current_password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-gray-50 focus:bg-white" placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                        <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-gray-50 focus:bg-white" placeholder="••••••••">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition bg-gray-50 focus:bg-white" placeholder="••••••••">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-gray-800 text-white rounded-lg font-bold hover:bg-gray-900 transition shadow-md">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-red-50 p-8 rounded-2xl border border-red-100 opacity-80 hover:opacity-100 transition">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-red-700">Hapus Akun Permanen</h3>
                    <p class="text-sm text-red-600/80">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin hapus akun?');">
                    @csrf
                    @method('delete')
                    <input type="hidden" name="password" value="password_dummy_untuk_bypass_jika_perlu"> 
                    <button type="submit" class="px-5 py-2 bg-red-200 text-red-800 rounded-lg font-bold hover:bg-red-300 transition text-sm">
                        Hapus Akun
                    </button>
                </form>
            </div>
        </div>

    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const outputForm = document.getElementById('form-avatar');
                outputForm.src = reader.result;
                const outputSidebar = document.getElementById('sidebar-avatar');
                if(outputSidebar) outputSidebar.src = reader.result;
            }
            if(event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        const themeToggle = document.getElementById('themeToggle');
        const themeToggleCircle = document.getElementById('themeToggleCircle');
        const html = document.documentElement;

        if (localStorage.getItem('theme') === 'dark') {
            html.classList.add('dark');
            updateToggleUI(true);
        }

        function updateToggleUI(isDark) {
            if (isDark) {
                themeToggle.classList.replace('bg-gray-200', 'bg-telyu-red');
                themeToggleCircle.classList.replace('translate-x-1', 'translate-x-6');
            } else {
                themeToggle.classList.replace('bg-telyu-red', 'bg-gray-200');
                themeToggleCircle.classList.replace('translate-x-6', 'translate-x-1');
            }
        }

        themeToggle.addEventListener('click', () => {
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                updateToggleUI(false);
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                updateToggleUI(true);
            }
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Baru - KampusFinds</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        html, body { font-family: 'Poppins', sans-serif; }
        .text-telyu-red { color: #B01E18; }
        .bg-telyu-red { background-color: #B01E18; }
    </style>
</head>
<body class="bg-[#F8F9FD] text-gray-800 antialiased">

    <nav class="bg-white sticky top-0 z-50 border-b border-gray-100 h-16 flex items-center shadow-sm">
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <a href="{{ route('items.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('logo_telyu_new.png') }}" alt="Logo" class="h-8 w-auto">
                <span class="text-xl font-bold text-telyu-red">KampusFinds</span>
            </a>
            
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-semibold">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-8">
                <a href="{{ route('items.index') }}" class="text-gray-500 hover:text-telyu-red transition text-sm font-medium mb-4 inline-flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Daftar Barang
                </a>
                <h1 class="text-3xl font-extrabold text-gray-900 border-b pb-2">Buat Laporan Baru</h1>
                <p class="text-gray-500 mt-2">Isi formulir di bawah dengan detail yang jelas dan akurat.</p>
            </div>
            
            <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
                <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-5">
                        <label for="title" class="block text-gray-700 text-sm font-semibold mb-2">Nama Barang</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-telyu-red focus:border-telyu-red transition" 
                                placeholder="Contoh: Dompet Kulit Coklat" required>
                        @error('title') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="mb-5">
                        <label for="category" class="block text-gray-700 text-sm font-semibold mb-2">Kategori Barang</label>
                        <select id="category" name="category" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-telyu-red focus:border-telyu-red transition" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Elektronik" {{ old('category') == 'Elektronik' ? 'selected' : '' }}>📱 Elektronik</option>
                            <option value="Dokumen" {{ old('category') == 'Dokumen' ? 'selected' : '' }}>🪪 Dokumen (KTM/Dompet)</option>
                            <option value="Kunci" {{ old('category') == 'Kunci' ? 'selected' : '' }}>🔑 Kunci</option>
                            <option value="Pakaian" {{ old('category') == 'Pakaian' ? 'selected' : '' }}>🎒 Pakaian/Tas</option>
                            <option value="Aksesoris" {{ old('category') == 'Aksesoris' ? 'selected' : '' }}>🕶️ Aksesoris</option>
                            <option value="Lain-lain" {{ old('category') == 'Lain-lain' ? 'selected' : '' }}>📦 Lain-lain</option>
                        </select>
                        @error('category') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-5">
                        <label for="type" class="block text-gray-700 text-sm font-semibold mb-2">Jenis Laporan</label>
                        <select id="type" name="type" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-telyu-red focus:border-telyu-red transition" required>
                            <option value="lost" {{ old('type') == 'lost' ? 'selected' : '' }}>Saya Kehilangan Barang</option>
                            <option value="found" {{ old('type') == 'found' ? 'selected' : '' }}>Saya Menemukan Barang</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                        <div>
                            <label for="date_event" class="block text-gray-700 text-sm font-semibold mb-2">Tanggal Kejadian</label>
                            <input type="date" id="date_event" name="date_event" value="{{ old('date_event') }}" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-telyu-red focus:border-telyu-red transition" required>
                            @error('date_event') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label for="location" class="block text-gray-700 text-sm font-semibold mb-2">Lokasi Kejadian</label>
                            <input type="text" id="location" name="location" value="{{ old('location') }}" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-telyu-red focus:border-telyu-red transition" 
                                    placeholder="Contoh: Kantin Gedung A" required>
                            @error('location') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mb-5">
                        <label for="description" class="block text-gray-700 text-sm font-semibold mb-2">Deskripsi Detail</label>
                        <textarea id="description" name="description" rows="4" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-telyu-red focus:border-telyu-red transition" 
                                    placeholder="Jelaskan ciri-ciri barang, warna, merek, dan detail penting lainnya..." required>{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-5">
                        <label for="contact_info" class="block text-gray-700 text-sm font-semibold mb-2">Kontak yang bisa dihubungi</label>
                        <input type="text" id="contact_info" name="contact_info" value="{{ old('contact_info') }}" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-telyu-red focus:border-telyu-red transition" 
                                placeholder="No WA / ID Line / Email" required>
                        <p class="text-xs text-gray-500 mt-1">Pastikan ini adalah kontak WhatsApp yang valid (contoh: 08123456789).</p>
                        @error('contact_info') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-8 p-4 border-2 border-dashed border-gray-200 rounded-xl bg-gray-50">
                        <label for="image" class="block text-gray-700 text-sm font-semibold mb-3">Foto Barang (Opsional)</label>
                        <input type="file" id="image" name="image" 
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-600 hover:file:bg-red-100 transition">
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, Maksimal 10MB.</p>
                        @error('image') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-4 border-t pt-6">
                        
                        <a href="{{ route('items.index') }}" 
                            class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 bg-white rounded-lg font-bold hover:bg-gray-100 transition shadow-sm">
                            Batal & Kembali
                        </a>

                        <button type="submit" 
                            class="inline-flex items-center gap-2 px-8 py-3 bg-telyu-red text-white rounded-lg font-bold hover:bg-[#8f120c] shadow-md transition transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-100 mt-auto">
        <div class="max-w-7xl mx-auto py-6 px-4 text-center">
            <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} KampusFinds Project.</p>
        </div>
    </footer>

</body>
</html>
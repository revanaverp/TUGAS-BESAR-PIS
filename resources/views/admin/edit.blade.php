<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan (Admin Mode) - KampusFinds</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-800">

    <nav class="bg-white shadow-md border-b-4 border-red-700 mb-8 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo_telyu_new.png') }}" class="h-10 w-auto" alt="Logo">
                    <div class="flex flex-col">
                        <span class="text-xl font-bold text-red-700 leading-tight">ADMIN EDIT</span>
                        <span class="text-xs text-gray-500">Mode Perbaikan Data</span>
                    </div>
                </div>
                <div class="flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-red-700 font-bold flex items-center gap-2 transition">
                        &larr; Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-200">
                <div class="p-8 text-gray-900">
                    
                    <div class="mb-6 border-b pb-4 flex justify-between items-center">
                        <h2 class="text-2xl font-bold text-gray-800">Edit Data Barang</h2>
                        <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded font-bold">Admin Privileges</span>
                    </div>

                    <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Judul / Nama Barang</label>
                            <input type="text" name="title" value="{{ old('title', $item->title) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition" required>
                        </div>

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                            <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-white focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
                                <option value="Elektronik" {{ $item->category == 'Elektronik' ? 'selected' : '' }}>📱 Elektronik</option>
                                <option value="Dokumen" {{ $item->category == 'Dokumen' ? 'selected' : '' }}>🪪 Dokumen</option>
                                <option value="Kunci" {{ $item->category == 'Kunci' ? 'selected' : '' }}>🔑 Kunci</option>
                                <option value="Pakaian" {{ $item->category == 'Pakaian' ? 'selected' : '' }}>🎒 Pakaian/Tas</option>
                                <option value="Aksesoris" {{ $item->category == 'Aksesoris' ? 'selected' : '' }}>🕶️ Aksesoris</option>
                                <option value="Lain-lain" {{ $item->category == 'Lain-lain' ? 'selected' : '' }}>📦 Lain-lain</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Tipe Laporan</label>
                                <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
                                    <option value="lost" {{ $item->type == 'lost' ? 'selected' : '' }}>Kehilangan</option>
                                    <option value="found" {{ $item->type == 'found' ? 'selected' : '' }}>Penemuan</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Status Laporan</label>
                                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-yellow-50 focus:outline-none focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition font-semibold text-gray-700">
                                    <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>🟢 Aktif (Masih Dicari)</option>
                                    <option value="resolved" {{ $item->status == 'resolved' ? 'selected' : '' }}>✅ Selesai (Sudah Ketemu)</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Ubah ke "Selesai" jika barang sudah dikembalikan.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Lokasi Kejadian</label>
                                <input type="text" name="location" value="{{ old('location', $item->location) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Kejadian</label>
                                <input type="date" name="date_event" value="{{ old('date_event', $item->date_event) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Detail</label>
                            <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">{{ old('description', $item->description) }}</textarea>
                        </div>

                        <div class="mb-8 p-4 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                            <label class="block text-gray-700 text-sm font-bold mb-3">Update Foto (Opsional)</label>
                            
                            @if($item->image_path)
                                <div class="mb-3 flex items-center gap-4">
                                    <img src="{{ asset('storage/' . $item->image_path) }}" class="h-24 w-24 object-cover rounded border shadow-sm">
                                    <span class="text-xs text-gray-500 italic">Foto saat ini</span>
                                </div>
                            @endif
                            
                            <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition">
                            <p class="text-xs text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah foto.</p>
                        </div>

                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg font-bold hover:bg-gray-300 transition">
                                Batal
                            </a>
                            <button type="submit" class="px-8 py-2 bg-red-700 text-white rounded-lg font-bold hover:bg-red-800 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
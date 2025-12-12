<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang</label>
                            <input type="text" name="title" value="{{ old('title', $item->title) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori Barang</label>
                            <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 bg-white" required>
                                <option value="Elektronik" {{ $item->category == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                                <option value="Dokumen" {{ $item->category == 'Dokumen' ? 'selected' : '' }}>Dokumen</option>
                                <option value="Kunci" {{ $item->category == 'Kunci' ? 'selected' : '' }}>Kunci</option>
                                <option value="Pakaian" {{ $item->category == 'Pakaian' ? 'selected' : '' }}>Pakaian/Tas</option>
                                <option value="Aksesoris" {{ $item->category == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                                <option value="Lain-lain" {{ $item->category == 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Laporan</label>
                            <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 bg-white">
                                <option value="lost" {{ $item->type == 'lost' ? 'selected' : '' }}>Saya Kehilangan Barang</option>
                                <option value="found" {{ $item->type == 'found' ? 'selected' : '' }}>Saya Menemukan Barang</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tanggal Kejadian</label>
                            <input type="date" name="date_event" value="{{ old('date_event', $item->date_event) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" required>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Lokasi</label>
                                <input type="text" name="location" value="{{ old('location', $item->location) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" required>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Kontak</label>
                                <input type="text" name="contact_info" value="{{ old('contact_info', $item->contact_info) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                            <textarea name="description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500">{{ old('description', $item->description) }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Ganti Foto (Biarkan kosong jika tidak ingin mengganti)</label>
                            @if($item->image_path)
                                <div class="mb-2">
                                    <p class="text-xs text-gray-500 mb-1">Foto Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $item->image_path) }}" class="h-20 w-auto rounded border">
                                </div>
                            @endif
                            <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition">
                        </div>

                        <div class="flex justify-end gap-2">
                            <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-700 font-bold py-2 px-6 rounded-lg hover:bg-gray-300">Batal</a>
                            <button type="submit" class="bg-red-700 text-white font-bold py-2 px-6 rounded-lg hover:bg-red-800 transition">Simpan Perubahan</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
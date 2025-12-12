<?php
    // --- LOGIKA KONVERSI WHATSAPP DI SINI ---
    // Fungsi konversi nomor HP (08xx -> +628xx) untuk link WhatsApp
    function createWhatsAppLink($contact) {
        // Hapus semua karakter non-digit
        $number = preg_replace('/[^0-9]/', '', $contact);
        
        // Cek jika dimulai dengan '0' (Contoh: 08123...)
        if (substr($number, 0, 1) === '0' && strlen($number) > 5) {
            $number = '62' . substr($number, 1); // Ganti 0 menjadi 62
        } 
        // Cek jika sudah dimulai dengan '62'
        elseif (substr($number, 0, 2) === '62') {
            // Sudah benar, tidak perlu diubah
        } else {
            // Jika format tidak dikenali sebagai nomor HP Indonesia (mungkin ID Line/Email/Nomor kantor)
            return null; 
        }
        
        // Minimal 8 digit (untuk menghindari nomor aneh)
        if (strlen($number) < 8) {
             return null;
        }

        return 'https://wa.me/' . $number;
    }

    $waLink = createWhatsAppLink($item->contact_info);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->title }} - Detail</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">

    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('items.index') }}" class="text-red-700 hover:underline mb-4 inline-block font-semibold">&larr; Kembali ke Daftar Barang</a>

        <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
            @if($item->image_path)
                <div class="w-full h-96 bg-gray-100 flex items-center justify-center">
                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-contain">
                </div>
            @endif

            <div class="p-8">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $item->title }}</h1>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $item->type == 'lost' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            {{ $item->type == 'lost' ? 'Barang Hilang' : 'Barang Temuan' }}
                        </span>
                        <span class="ml-2 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-300">
                            {{ $item->category }}
                        </span>
                    </div>
                    
                    @if(Auth::check() && Auth::id() === $item->user_id)
                        <div class="flex space-x-2">
                            <a href="{{ route('items.edit', $item) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm font-bold shadow-md">Edit</a>
                            <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-sm font-bold shadow-md">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-700 border-b pb-2 mb-4">Deskripsi Lengkap</h3>
                        <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $item->description }}</p>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg shadow-inner">
                        <h3 class="text-xl font-bold text-gray-700 border-b pb-2 mb-4">Informasi Kontak & Detail</h3>
                        <ul class="space-y-4 text-sm text-gray-700">
                            <li class="flex justify-between items-center border-b border-gray-200 pb-2">
                                <span>👤 Pelapor/Penemu:</span>
                                <span class="font-bold text-gray-900">{{ $item->user->name }}</span>
                            </li>
                            <li class="flex justify-between items-center border-b border-gray-200 pb-2">
                                <span>📅 Tanggal:</span>
                                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($item->date_event)->format('d F Y') }}</span>
                            </li>
                            <li class="flex justify-between items-center border-b border-gray-200 pb-2">
                                <span>📍 Lokasi:</span>
                                <span class="font-medium text-red-600 font-bold">{{ $item->location }}</span>
                            </li>
                            <li class="flex justify-between items-center">
                                <span>📞 Kontak Pelapor:</span>
                                <span class="font-bold text-red-700">{{ $item->contact_info }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-10 p-6 bg-green-50 border border-green-300 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-green-700 mb-3 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-2.81A7.002 7.002 0 0012 5a7.002 7.002 0 00-6.595 9.19L4 17h5m-2 4h10m-7-2h4"></path></svg>
                        Apakah Ini Barang Milik Anda?
                    </h3>
                    <p class="text-gray-700 mb-5">Jika Anda yakin ini adalah barang Anda, segera hubungi kontak di atas. Kami menyediakan tombol cepat untuk WhatsApp:</p>

                    <div class="flex flex-col md:flex-row gap-4">
                        @if ($waLink)
                            <a href="{{ $waLink }}" target="_blank" 
                               class="flex-grow text-center bg-green-600 text-white font-bold py-3 px-6 rounded-xl hover:bg-green-700 transition shadow-lg transform hover:scale-[1.02]">
                                ✅ Ya, Hubungi Penemu! (WA)
                            </a>
                        @else
                            <button title="Nomor kontak tidak valid untuk WhatsApp Link (Hanya nomor 08xx/628xx)"
                                    class="flex-grow text-center bg-gray-400 text-white font-bold py-3 px-6 rounded-xl cursor-not-allowed shadow-inner">
                                📞 Kontak Tidak Dikenal (Lihat di atas)
                            </button>
                        @endif

                        <a href="{{ route('items.index') }}" 
                           class="flex-grow text-center bg-gray-200 text-gray-700 font-bold py-3 px-6 rounded-xl hover:bg-gray-300 transition shadow-md">
                            ❌ Ini Bukan Barang Saya
                        </a>
                    </div>
                    
                    <p class="text-xs text-red-700 mt-4 text-center">*) Kami tidak bertanggung jawab atas transaksi atau kesepakatan pengembalian barang. Harap pastikan keaslian barang sebelum bertemu.</p>
                </div>
                </div>
        </div>
    </div>

</body>
</html>
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Pengguna') }}
            </h2>
            <a href="{{ route('items.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-red-100 hover:text-red-700 font-bold transition text-sm flex items-center gap-2">
                &larr; Kembali ke Pencarian
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-red-600">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold text-red-700 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                        Laporan Aktif Saya
                    </h3>
                    
                    @if($activeItems->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3">Foto</th>
                                        <th class="px-6 py-3">Nama Barang</th>
                                        <th class="px-6 py-3">Tanggal</th>
                                        <th class="px-6 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeItems as $item)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            @if($item->image_path)
                                                <img src="{{ asset('storage/' . $item->image_path) }}" class="w-12 h-12 object-cover rounded">
                                            @else
                                                <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center text-xs">No img</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $item->title }}
                                            <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ $item->type == 'lost' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                                {{ $item->type == 'lost' ? 'Hilang' : 'Temuan' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">{{ $item->date_event }}</td>
                                        <td class="px-6 py-4 flex gap-2">
                                            <a href="{{ route('items.edit', $item) }}" class="text-yellow-600 hover:underline">Edit</a>
                                            <span class="text-gray-300">|</span>
                                            <form action="{{ route('items.complete', $item) }}" method="POST" onsubmit="return confirm('Apakah barang ini sudah selesai urusannya? Akan dipindah ke riwayat.');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-green-600 hover:text-green-900 font-bold">
                                                    ✅ Tandai Selesai
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 italic">Tidak ada laporan yang sedang aktif.</p>
                    @endif
                </div>
            </div>

            <div class="bg-gray-50 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold text-gray-600 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Riwayat (Sudah Selesai)
                    </h3>

                    @if($historyItems->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 opacity-75">
                            @foreach($historyItems as $item)
                                <div class="bg-white p-4 rounded shadow border border-gray-200 flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-200 rounded overflow-hidden flex-shrink-0 grayscale">
                                        @if($item->image_path)
                                            <img src="{{ asset('storage/' . $item->image_path) }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-700">{{ $item->title }}</h4>
                                        <p class="text-xs text-gray-500">{{ $item->date_event }}</p>
                                        <span class="inline-block mt-1 px-2 py-0.5 text-xs bg-gray-200 text-gray-600 rounded">Status: Selesai</span>
                                        
                                        <form action="{{ route('items.destroy', $item) }}" method="POST" class="mt-2" onsubmit="return confirm('Hapus permanen dari riwayat?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 text-xs hover:underline">Hapus Permanen</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-400 text-sm">Belum ada riwayat barang yang selesai.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
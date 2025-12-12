<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - KampusFinds</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-800">

    <nav class="bg-white shadow-md border-b-4 border-red-700 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo_telyu_new.png') }}" class="h-10 w-auto" alt="Logo">
                    <div class="flex flex-col">
                        <span class="text-xl font-bold text-red-700 leading-tight">ADMIN PANEL</span>
                        <span class="text-xs text-gray-500">KampusFinds Management</span>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <span class="text-sm font-medium text-gray-600">Halo, Admin {{ Auth::user()->name }}</span>
                    
                    <a href="{{ route('items.index') }}" class="text-sm text-red-600 hover:text-red-800 font-semibold hover:underline">
                        Lihat Website Utama &rarr;
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded-full hover:bg-red-800 text-sm font-semibold transition shadow">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm uppercase tracking-wider font-semibold">Total Laporan Masuk</p>
                    <p class="text-4xl font-extrabold text-red-700 mt-2">{{ $totalItems }}</p>
                </div>
                <div class="p-3 bg-red-50 rounded-full">
                    <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm uppercase tracking-wider font-semibold">User Terdaftar</p>
                    <p class="text-4xl font-extrabold text-gray-800 mt-2">{{ $totalUsers }}</p>
                </div>
                <div class="p-3 bg-gray-100 rounded-full">
                    <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-10">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 text-lg">Semua Laporan Barang</h3>
                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full font-bold">Semua Data</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-3">Foto</th>
                            <th class="px-6 py-3">Judul Barang</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Pelapor</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($allItems as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                @if($item->image_path)
                                    <img src="{{ asset('storage/' . $item->image_path) }}" class="w-10 h-10 rounded object-cover border border-gray-300">
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">No Pic</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $item->title }}
                                <div class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($item->date_event)->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-red-600">{{ $item->category }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $item->user->name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-bold {{ $item->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                    {{ $item->status == 'active' ? 'Aktif' : 'Selesai' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('admin.items.edit', $item) }}" class="text-yellow-600 hover:text-yellow-800 font-bold bg-yellow-100 px-3 py-1 rounded transition text-xs">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus postingan ini?');" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:text-red-900 font-bold bg-red-100 px-3 py-1 rounded transition text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="font-bold text-gray-800 text-lg">Daftar User (Mahasiswa/Dosen)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-bold tracking-wider">
                        <tr>
                            <th class="px-6 py-3">Nama Lengkap</th>
                            <th class="px-6 py-3">Email Universitas</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($allUsers as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('HATI-HATI! Menghapus user ini akan menghapus semua laporan yang pernah dia buat. Lanjutkan?');">
                                    @csrf @method('DELETE')
                                    <button class="bg-red-100 text-red-700 px-3 py-1 rounded hover:bg-red-200 font-bold text-xs transition">
                                        Banned User
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </main>
    <footer class="bg-gray-900 text-white mt-12 py-6 text-center text-sm">
        <p>&copy; {{ date('Y') }} Admin Panel - KampusFinds Telkom University.</p>
    </footer>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KampusFinds - Telkom University</title>
    
    <link rel="icon" type="image/png" href="{{ asset('logo_telyu_new.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-800">

    <nav class="bg-white shadow-md border-b-4 border-red-700 mb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo_telyu_new.png') }}" class="h-10 w-auto" alt="Logo">
                    <a href="{{ route('items.index') }}" class="text-2xl font-bold text-red-700 tracking-tight">KampusFinds</a>
                </div>
                <div class="flex items-center space-x-6">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-red-600 font-bold hover:underline">Admin Panel</a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-red-700 font-medium transition">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full hover:bg-red-100 hover:text-red-700 text-sm font-semibold transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-red-700 font-medium transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-red-700 text-white px-5 py-2 rounded-full hover:bg-red-800 shadow-md transition font-medium">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 shadow-sm rounded-r mb-6 flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4 border-b pb-6">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-900">Lost & Found</h1>
                <p class="text-gray-500 mt-2 text-lg">Platform pencarian barang hilang civitas akademika <span class="text-red-700 font-bold">Telkom University</span>.</p>
            </div>
            
            <a href="{{ route('items.create') }}" class="bg-red-700 text-white px-6 py-3 rounded-lg hover:bg-red-800 shadow-lg hover:shadow-xl font-semibold transition transform hover:-translate-y-1 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Laporan Baru
            </a>
        </div>

        <form action="{{ route('items.index') }}" method="GET" class="mb-10 bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex flex-col md:flex-row gap-4 items-center">
            
            <div class="relative flex-grow w-full">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang atau lokasi... (Tekan Enter)" class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring focus:ring-red-200 focus:ring-opacity-50 transition">
            </div>

            <div class="w-full md:w-1/3 lg:w-1/4">
                <select name="category" onchange="this.form.submit()" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring focus:ring-red-200 transition cursor-pointer text-gray-700 bg-gray-50 hover:bg-white">
                    <option value="">📂 Semua Kategori</option>
                    <option value="Elektronik" {{ request('category') == 'Elektronik' ? 'selected' : '' }}>📱 Elektronik</option>
                    <option value="Dokumen" {{ request('category') == 'Dokumen' ? 'selected' : '' }}>🪪 Dokumen (KTM/Dompet)</option>
                    <option value="Kunci" {{ request('category') == 'Kunci' ? 'selected' : '' }}>🔑 Kunci</option>
                    <option value="Pakaian" {{ request('category') == 'Pakaian' ? 'selected' : '' }}>🎒 Pakaian/Tas</option>
                    <option value="Aksesoris" {{ request('category') == 'Aksesoris' ? 'selected' : '' }}>🕶️ Aksesoris</option>
                    <option value="Lain-lain" {{ request('category') == 'Lain-lain' ? 'selected' : '' }}>📦 Lain-lain</option>
                </select>
            </div>
            
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($items as $item)
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 group overflow-hidden flex flex-col h-full">
                    <div class="relative h-56 bg-gray-100 overflow-hidden flex-shrink-0">
                        <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity z-10"></div>
                        
                        <span class="absolute top-4 right-4 px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-md text-white shadow-sm z-20 {{ $item->type == 'lost' ? 'bg-red-600' : 'bg-green-600' }}">
                            {{ $item->type == 'lost' ? 'Kehilangan' : 'Ditemukan' }}
                        </span>
                        
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="flex flex-col items-center justify-center h-full text-gray-400">
                                <svg class="w-16 h-16 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-sm font-medium">No Image</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 flex flex-col flex-grow">
                        <div class="mb-2">
                            <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded border border-red-100">
                                {{ $item->category }}
                            </span>
                        </div>

                        <div class="mb-4 flex-grow">
                            <h2 class="text-xl font-bold text-gray-900 mb-1 truncate group-hover:text-red-700 transition-colors">{{ $item->title }}</h2>
                            <p class="text-gray-500 text-sm line-clamp-2">{{ $item->description }}</p>
                        </div>
                        
                        <div class="flex items-center justify-between text-sm text-gray-500 border-t border-gray-100 pt-4 mt-auto">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="truncate max-w-[120px]">{{ $item->location }}</span>
                            </div>
                            <div class="text-gray-400 text-xs whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->date_event)->diffForHumans() }}
                            </div>
                        </div>
                        
                        <a href="{{ route('items.show', $item) }}" class="mt-4 block w-full text-center bg-gray-50 text-gray-700 py-2 rounded-lg hover:bg-red-50 hover:text-red-700 font-semibold text-sm transition border border-gray-200">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 flex flex-col items-center justify-center py-20 text-center">
                    <div class="bg-gray-100 p-6 rounded-full mb-4">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Belum ada barang dilaporkan</h3>
                    <p class="text-gray-500 mt-2 max-w-sm mx-auto">Atau belum ada yang cocok dengan kategori/pencarian ini.</p>
                </div>
            @endforelse
        </div>
    </main>
    
    <footer class="bg-gray-800 text-white mt-20 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} KampusFinds - Telkom University Project.</p>
        </div>
    </footer>
</body>
</html>
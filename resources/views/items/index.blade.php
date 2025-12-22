<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="mt-8 mb-8 py-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                
                <div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight">Lost & Found</h1>
                    <p class="mt-3 text-base md:text-lg text-gray-600 max-w-2xl leading-relaxed">Platform pencarian barang hilang civitas akademika <span class="text-red-600 font-semibold">Telkom University</span>. Temukan atau laporkan barang dengan cepat.</p>
                    
                    <div class="mt-6 flex items-center gap-3 flex-wrap">
                        <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 bg-red-600 text-white px-5 h-12 rounded-lg shadow hover:bg-red-700 transition font-semibold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Buat Laporan
                        </a>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-white border border-gray-200 px-5 h-12 rounded-lg shadow-sm hover:shadow transition text-gray-700 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3z"></path></svg>
                            Dashboard
                        </a>
                    </div>
                </div>

                <div>
                    <form action="{{ route('items.index') }}" method="GET" class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang, lokasi, atau kata kunci..." class="w-full rounded-full border border-gray-200 h-12 pl-5 pr-28 shadow-sm focus:ring-2 focus:ring-red-200 focus:border-red-400 text-sm transition" />
                        <button type="submit" class="absolute right-1 top-1/2 -translate-y-1/2 bg-red-600 text-white px-6 h-10 rounded-full hover:bg-red-700 shadow font-medium transition">Cari</button>
                    </form>
                    
                    <div class="mt-4 flex items-center gap-3">
                        <form action="{{ route('items.index') }}" method="GET" class="w-full">
                            <select name="category" onchange="this.form.submit()" class="w-full rounded-lg border border-gray-200 h-10 px-3 bg-white text-sm shadow-sm cursor-pointer hover:border-gray-300 focus:ring-red-200 focus:border-red-400">
                                <option value="">📂 Semua Kategori</option>
                                <option value="Elektronik" {{ request('category') == 'Elektronik' ? 'selected' : '' }}>📱 Elektronik</option>
                                <option value="Dokumen" {{ request('category') == 'Dokumen' ? 'selected' : '' }}>🪪 Dokumen</option>
                                <option value="Kunci" {{ request('category') == 'Kunci' ? 'selected' : '' }}>🔑 Kunci</option>
                                <option value="Pakaian" {{ request('category') == 'Pakaian' ? 'selected' : '' }}>🎒 Pakaian/Tas</option>
                                <option value="Aksesoris" {{ request('category') == 'Aksesoris' ? 'selected' : '' }}>🕶️ Aksesoris</option>
                                <option value="Lain-lain" {{ request('category') == 'Lain-lain' ? 'selected' : '' }}>📦 Lain-lain</option>
                            </select>
                        </form>
                        
                        <div class="hidden sm:flex items-center gap-2">
                            <button class="px-3 h-10 rounded-lg border border-gray-200 bg-white text-sm text-gray-600 hover:bg-gray-50">Filter</button>
                        </div>
                    </div>
                </div>
                
            </div>
        </header>

        @if(session('success'))
            <div class="mb-8 p-4 rounded-xl bg-green-50 border-l-4 border-green-500 text-green-800 flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <section class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 pb-20">
            @forelse($items as $item)
                <article class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 flex flex-col hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="relative h-48 bg-gray-100 overflow-hidden group">
                        @if($item->image_path)
                            <img loading="lazy" src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300 bg-gray-50">
                                <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider text-white shadow-sm {{ $item->type == 'lost' ? 'bg-red-600' : 'bg-emerald-600' }}">
                            {{ $item->type == 'lost' ? 'Kehilangan' : 'Ditemukan' }}
                        </span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/90 text-gray-700 backdrop-blur-sm shadow-sm">
                            {{ $item->category }}
                        </span>
                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="text-lg font-bold text-gray-900 mb-1 leading-snug line-clamp-1 hover:text-red-600 transition-colors">
                            <a href="{{ route('items.show', $item) }}">{{ $item->title }}</a>
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed mb-4 line-clamp-2">{{ $item->description }}</p>

                        <div class="mt-auto flex items-center justify-between text-xs text-gray-400 border-t border-gray-50 pt-3 mb-4">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <svg class="w-3.5 h-3.5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="truncate max-w-[120px]">{{ $item->location }}</span>
                            </div>
                            <div class="whitespace-nowrap">{{ \Carbon\Carbon::parse($item->date_event)->diffForHumans() }}</div>
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('items.show', $item) }}" class="flex-1 flex items-center justify-center h-9 rounded-lg border border-gray-200 bg-gray-50 text-xs font-bold text-gray-600 hover:bg-white hover:border-gray-300 transition">
                                Detail
                            </a>
                            <a href="{{ route('items.show', $item) }}#contact" class="px-4 flex items-center justify-center h-9 rounded-lg bg-red-600 text-white text-xs font-bold hover:bg-red-700 shadow-sm hover:shadow transition">
                                Hubungi
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-24 h-24 rounded-full bg-gray-50 flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Belum ada barang dilaporkan</h3>
                    <p class="text-gray-500 mt-2 text-sm max-w-sm mx-auto">Coba ubah kata kunci pencarian atau filter kategori, atau jadilah yang pertama melaporkan.</p>
                </div>
            @endforelse
        </section>
    </div>

    <footer class="mt-auto py-10 border-t border-gray-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm text-gray-400 font-medium">&copy; {{ date('Y') }} <span class="text-red-600 font-bold">KampusFinds</span>. Telkom University Project.</p>
        </div>
    </footer>
</x-app-layout>
<x-app-layout>
    <div class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo_telyu_new.png') }}" class="h-8 w-auto" alt="Logo">
                    <div class="flex flex-col">
                        <span class="text-lg font-bold text-red-700 leading-none tracking-tight">ADMIN PANEL</span>
                        <span class="text-[10px] text-gray-500 font-medium tracking-wider">KampusFinds Management</span>
                    </div>
                </div>
                
                <div class="flex items-center gap-6">
                    <span class="text-sm font-medium text-gray-600 hidden sm:block">
                        Halo, <span class="text-gray-900 font-bold">{{ Auth::user()->name }}</span>
                    </span>
                    <a href="{{ route('home') }}" class="text-sm text-red-600 hover:text-red-800 font-medium hover:underline">
                        Lihat Website Utama &rarr;
                    </a>
                    
                    </div>
            </div>
        </div>
    </div>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 relative group hover:border-red-100 transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Laporan Masuk</div>
                            <div class="text-4xl font-extrabold text-red-600">{{ $reports_count ?? 0 }}</div>
                        </div>
                        <div class="p-3 bg-red-50 rounded-full text-red-500">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 relative group hover:border-blue-100 transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">User Terdaftar</div>
                            <div class="text-4xl font-extrabold text-gray-800">{{ $users_count ?? 0 }}</div>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-full text-gray-400 group-hover:bg-blue-50 group-hover:text-blue-500 transition">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                    
                    <a href="{{ route('admin.users.create') }}" class="absolute bottom-4 right-4 inline-flex items-center gap-1 bg-red-600 text-white px-3 py-1.5 rounded-md text-xs font-bold hover:bg-red-700 transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah
                    </a>
                </div>

            </div>

            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm flex justify-between items-center animate-fade-in-up">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-green-700 font-medium text-sm">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 text-lg">Semua Laporan Barang</h3>
                    <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs font-bold">Latest Data</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 text-gray-500 uppercase font-bold text-xs">
                            <tr>
                                <th class="px-6 py-4">Foto</th>
                                <th class="px-6 py-4">Judul Barang</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Pelapor</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($items as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="h-12 w-12 rounded-lg bg-gray-100 overflow-hidden border border-gray-200">
                                        @if($item->image_path)
                                            <img src="{{ asset('storage/' . $item->image_path) }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center text-gray-400 text-xs">No Pic</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">{{ $item->title }}</div>
                                    <div class="text-xs text-gray-400">{{ $item->created_at->format('d M Y') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-red-600 font-medium">{{ $item->category }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="h-6 w-6 rounded-full bg-gray-200 overflow-hidden">
                                            @if($item->user && $item->user->profile_photo_path)
                                                <img src="{{ asset('storage/' . $item->user->profile_photo_path) }}" class="h-full w-full object-cover">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($item->user->name ?? 'User') }}" class="h-full w-full object-cover">
                                            @endif
                                        </div>
                                        <span>{{ $item->user->name ?? 'Unknown' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($item->status == 'active')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-100">Aktif</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200">Selesai</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.items.edit', $item->id) }}" class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-md text-xs font-bold hover:bg-yellow-200 transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-50 text-red-600 rounded-md text-xs font-bold hover:bg-red-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                    Belum ada data laporan masuk.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 text-lg">Daftar Pengguna (User)</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead class="bg-gray-50 text-gray-500 uppercase font-bold text-xs">
                            <tr>
                                <th class="px-6 py-4">Nama</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4 text-center">Role</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $user->name }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($user->usertype == 'admin')
                                        <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs font-bold">ADMIN</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs font-bold">USER</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($user->id != Auth::id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini beserta semua laporannya?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-xs underline">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Akun Saya</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                                    Belum ada user.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
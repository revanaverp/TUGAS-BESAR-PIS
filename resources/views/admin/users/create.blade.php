<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Tambah Pengguna Baru
                </h2>
                <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-red-600 transition">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 p-8">
                
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" required placeholder="Contoh: Budi Santoso">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Telkom University</label>
                        <input type="email" name="email" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" required placeholder="budi@student.telkomuniversity.ac.id">
                        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role / Peran</label>
                        <select name="usertype" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                            <option value="user">User Biasa (Mahasiswa/Dosen)</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <input type="password" name="password" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" required placeholder="********">
                            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" required placeholder="********">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 border-t pt-6 border-gray-100">
                        <button type="reset" class="px-5 py-2.5 rounded-lg text-gray-600 hover:bg-gray-100 font-medium transition">
                            Reset
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-red-600 text-white font-bold hover:bg-red-700 shadow-lg shadow-red-500/30 transition transform hover:-translate-y-0.5">
                            Simpan User
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
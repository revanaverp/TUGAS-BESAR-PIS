<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KampusFinds - Telkom University</title>
    <link rel="icon" type="image/png" href="{{ asset('logo_telyu_new.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* WARNA MANUAL (Anti-Gagal / Pasti Kelihatan) */
        .text-black-hard { color: #000000 !important; }
        .text-grey-hard { color: #555555 !important; } /* Abu tua untuk deskripsi */
        .border-black-hard { border-color: #000000 !important; }
        
        .text-telyu-red { color: #B01E18; }
        .bg-telyu-red { background-color: #B01E18; }

        /* Mode Gelap */
        .dark body { background-color: #0f0f0f; color: #ffffff; }
        .dark nav { background-color: rgba(15, 15, 15, 0.95); border-color: #222; }
        .dark .text-black-hard { color: #ffffff !important; }
        .dark .text-grey-hard { color: #aaaaaa !important; }
        .dark .border-black-hard { border-color: #ffffff !important; }
    </style>
</head>
<body class="bg-white text-black-hard antialiased transition-colors duration-300 overflow-x-hidden">

    <nav class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-200 transition-colors duration-300 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo_telyu_new.png') }}" class="h-9 w-auto" alt="Logo">
                <span class="text-xl font-extrabold text-telyu-red tracking-tighter">KampusFinds</span>
            </div>

            <div class="flex items-center gap-3">
                
                <button id="themeToggle" class="p-2.5 rounded-full bg-gray-100 text-black hover:bg-gray-200 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700 transition focus:outline-none mr-2">
                    <svg id="sunIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <svg id="moonIcon" class="w-5 h-5 block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="hidden sm:block text-sm font-bold text-black-hard hover:text-telyu-red transition border border-gray-300 rounded-full px-4 py-2 dark:border-gray-600">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-gray-200 text-black px-4 py-2 rounded-full text-sm font-bold hover:bg-gray-300 transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-black-hard hover:text-telyu-red px-4 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-telyu-red text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg hover:bg-[#8f120c] transition transform hover:-translate-y-0.5">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="min-h-screen pt-24 pb-12 flex items-center relative">
        <div class="max-w-7xl mx-auto px-6 w-full">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                
                <div class="flex flex-col items-start text-left order-2 md:order-1">
                    
                    <div class="flex items-center gap-2 mb-6">
                        <span class="text-sm font-bold tracking-[0.15em] uppercase text-grey-hard dark:text-gray-400">
                            LOST AND FOUND PLATFORM
                        </span>
                        <span class="text-telyu-red text-2xl font-extrabold tracking-wider leading-none">
                            TUS
                        </span>
                    </div>
                    
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold leading-[1.1] text-black-hard mb-6">
                        Barang Hilang? <br>
                        <span class="text-telyu-red">Temukan</span> Segera.
                    </h1>
                    
                    <p class="text-lg text-grey-hard mb-10 leading-relaxed max-w-lg font-medium">
                        Platform resmi civitas akademika Telkom University Surabaya untuk melaporkan dan menemukan barang secara aman.
                    </p>

                    <div class="flex flex-row flex-wrap gap-4 w-full">
                        <a href="{{ route('items.index') }}" class="bg-telyu-red text-white px-8 py-4 rounded-full font-bold text-base shadow-xl hover:bg-[#961914] transition-all transform hover:-translate-y-1 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Cari Barang
                        </a>
                        
                        <a href="{{ route('items.create') }}" class="bg-transparent border-2 border-black-hard text-black-hard px-8 py-4 rounded-full font-bold text-base hover:bg-gray-100 transition-all transform hover:-translate-y-1 flex items-center gap-2 dark:hover:bg-gray-800">
                            <span>+</span> Lapor Kehilangan
                        </a>
                    </div>
                </div>

                <div class="flex justify-center md:justify-end relative order-1 md:order-2">
                    <div class="absolute inset-0 bg-red-500/10 rounded-full blur-3xl transform scale-90 -z-10"></div>
                    
                    <div class="relative w-full max-w-lg">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1000&auto=format&fit=crop" 
                             class="rounded-[2rem] shadow-2xl border-4 border-white dark:border-[#222] object-cover w-full h-auto aspect-[4/3] transform hover:scale-[1.02] transition duration-500"
                             alt="Mahasiswa">
                             
                        <div class="absolute -bottom-6 -left-4 bg-white dark:bg-[#1a1a1a] p-4 rounded-xl shadow-lg border border-gray-100 dark:border-[#333] flex items-center gap-3 animate-bounce" style="animation-duration: 4s;">
                            <div class="bg-green-100 dark:bg-green-900/30 p-2 rounded-full text-green-600 dark:text-green-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider dark:text-gray-500">Status Live</p>
                                <p class="text-sm font-bold text-black-hard">120+ Ditemukan</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        const themeToggle = document.getElementById('themeToggle');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        const html = document.documentElement;

        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            html.classList.add('dark');
            sunIcon.classList.remove('hidden');
            moonIcon.classList.add('hidden');
        } else {
            html.classList.remove('dark');
            sunIcon.classList.add('hidden');
            moonIcon.classList.remove('hidden');
        }

        themeToggle.addEventListener('click', () => {
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            }
        });
    </script>
</body>
</html>
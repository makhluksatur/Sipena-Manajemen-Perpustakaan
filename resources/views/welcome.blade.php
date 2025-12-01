<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPENA - Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        html { scroll-behavior: smooth; }
        #sidebar { transition: margin-left 0.3s ease-in-out, transform 0.3s ease-in-out; }
    </style>
</head>

<body class="bg-[#F8F9FD] text-gray-800 h-screen flex overflow-hidden">

    <div class="fixed top-0 w-full bg-[#1E293B] text-white z-50 flex justify-between items-center p-4 md:hidden shadow-md">
        <div class="font-bold text-xl tracking-wider flex items-center gap-2">
            <span class="bg-blue-600 text-white rounded p-0.5 text-sm">S</span> SIPENA
        </div>
        <button id="mobile-menu-btn" class="text-white focus:outline-none">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1E293B] text-gray-400 flex flex-col transform -translate-x-full md:translate-x-0 md:relative border-r border-gray-700">
        <div class="p-6 border-b border-gray-700 bg-[#1E293B]">
            @auth
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg border-2 border-gray-600">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <h4 class="text-white font-bold text-sm truncate w-32">{{ Auth::user()->name }}</h4>
                        <a href="{{ route('dashboard') }}" class="text-[10px] text-blue-400 uppercase font-semibold hover:text-blue-300">Dashboard</a>
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-gray-700 flex items-center justify-center text-gray-400 border-2 border-gray-600 mb-2">G</div>
                    <a href="{{ route('portal') }}" class="text-sm font-bold text-yellow-500 hover:text-yellow-400">Masuk / Daftar</a>
                </div>
            @endauth
        </div>

        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-6 no-scrollbar">
            <div>
                <p class="text-[10px] font-bold tracking-widest text-gray-500 uppercase mb-3 px-2">Menu Utama</p>
                <ul class="space-y-1">
                    
                    <li>
                        <a href="#" onclick="scrollToTop(); return false;" class="flex items-center gap-3 px-3 py-2 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 transition cursor-pointer">
                            <span class="text-sm font-medium">Beranda</span>
                        </a>
                    </li>
                    
                    @auth
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 hover:bg-gray-800 hover:text-white rounded-lg transition text-blue-400" onclick="handleMenuClick()">
                            <span class="text-sm font-medium">My Dashboard</span>
                        </a>
                    </li>
                    @endauth

                    <li class="py-2"><hr class="border-gray-700/50"></li>

                    <li>
                        <a href="#section-populer" class="flex items-center gap-3 px-3 py-2 hover:bg-gray-800 hover:text-white rounded-lg transition" onclick="handleMenuClick()">
                            <span class="text-sm font-medium">Buku Populer</span>
                        </a>
                    </li>

                    <li>
                        <a href="#section-terbaru" class="flex items-center gap-3 px-3 py-2 hover:bg-gray-800 hover:text-white rounded-lg transition" onclick="handleMenuClick()">
                            <span class="text-sm font-medium">Buku Terbaru</span>
                        </a>
                    </li>

                    
                    <li>
                        <a href="#section-semuabuku" class="flex items-center gap-3 px-3 py-2 hover:bg-gray-800 hover:text-white rounded-lg transition" onclick="handleMenuClick()">
                            <span class="text-sm font-medium">Katalog Buku</span>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
        
        @auth
        <div class="p-4 border-t border-gray-700/50">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 text-red-400 hover:text-red-300 w-full px-2 py-2 hover:bg-gray-800 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="text-sm font-bold">Keluar Akun</span>
                </button>
            </form>
        </div>
        @endauth
    </aside>

    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden transition-opacity duration-300"></div>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-[#F8F9FD] relative transition-all duration-300">
        
    <header class="h-24 flex items-center justify-between px-8 bg-[#F8F9FD] flex-shrink-0 z-20">
        <div class="flex items-center gap-4 w-full max-w-5xl">
            <button id="desktop-sidebar-toggle" class="p-2 text-gray-600 hover:bg-gray-100 rounded-full focus:outline-none transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
            </button>

        <div class="relative w-full max-w-md">
            <span class="absolute left-4 top-3.5 text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </span>
            <form action="{{ route('katalog') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, atau tahun..." class="w-full pl-12 pr-4 py-3 bg-white border-none rounded-xl text-sm shadow-sm focus:ring-2 focus:ring-blue-100 outline-none placeholder-gray-400 text-gray-600 transition" autocomplete="off">
            </form>
        </div>
        </div>
    </header>

    <div id="filter-panel" class="absolute top-24 left-0 right-0 bg-white p-6 shadow-xl z-10 hidden transition-all duration-300">
        <div class="max-w-5xl mx-auto">
            <form action="{{ route('katalog') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
            
                <div>
                    <label for="category_filter" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select id="category_filter" name="category" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="year_filter" class="block text-sm font-medium text-gray-700 mb-2">Tahun Terbit</label>
                    <select id="year_filter" name="year" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 text-sm">
                        <option value="">Semua Tahun</option>
                        @php
                            $currentYear = date('Y');
                            for ($year = $currentYear; $year >= 1990; $year--):
                        @endphp
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @php endfor; @endphp
                    </select>
                </div>

            <div>
                <label for="rating_filter" class="block text-sm font-medium text-gray-700 mb-2">Rating Minimum</label>
                <select id="rating_filter" name="rating" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 text-sm">
                    <option value="">Semua Rating</option>
                    <option value="4.5" {{ request('rating') == '4.5' ? 'selected' : '' }}>4.5 Bintang ke atas</option>
                    <option value="4.0" {{ request('rating') == '4.0' ? 'selected' : '' }}>4.0 Bintang ke atas</option>
                    <option value="3.0" {{ request('rating') == '3.0' ? 'selected' : '' }}>3.0 Bintang ke atas</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="w-full p-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">
                    Terapkan
                </button>
                <a href="{{ route('katalog') }}" class="p-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition flex items-center justify-center" title="Hapus Filter">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            </div>
            
        </form>
    </div>
</div>
        <div id="main-scroll" class="flex-1 overflow-y-auto p-8 no-scrollbar pb-20 scroll-smooth">
            
            <div id="section-populer" class="mb-12 scroll-mt-24">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center gap-2">Buku Populer</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($books->sortByDesc('average_rating')->take(3) as $book)
                    <div class="relative h-64 rounded-3xl overflow-hidden shadow-xl group cursor-pointer hover:-translate-y-1 transition-all duration-300" onclick="window.location.href='{{ route('books.show', $book->id) }}'">
                        <img src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://placehold.co/600x400?text=' . urlencode($book->judul) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-blue-600/30"></div>
                        <div class="absolute inset-0 p-6 flex flex-col justify-end text-white">
                            <h3 class="text-2xl font-bold leading-tight mb-2 line-clamp-2">{{ $book->judul }}</h3>
                            <p class="text-sm font-medium opacity-90">{{ $book->penulis }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div id="section-terbaru" class="mb-12 scroll-mt-24">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 tracking-tight flex items-center gap-2">Buku Terbaru</h2>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                    @foreach($books->sortByDesc('created_at')->take(6) as $book)
                    <div class="group cursor-pointer" onclick="window.location.href='{{ route('books.show', $book->id) }}'">
                        <div class="relative aspect-[2/3] rounded-2xl overflow-hidden shadow-md mb-3 bg-gray-200">
                            <img src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://placehold.co/300x450?text=' . urlencode($book->judul) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <div class="absolute top-2 left-2 bg-blue-600 text-white text-[10px] font-bold px-2 py-1 rounded-full shadow-sm">NEW</div>
                        </div>
                        <h4 class="font-bold text-gray-800 text-sm truncate">{{ $book->judul }}</h4>
                    </div>
                    @endforeach
                </div>
            </div>

            <div id="section-semuabuku" class="scroll-mt-24">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">Katalog Buku</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                    @foreach($books->shuffle()->take(12) as $book)
                    <div class="group cursor-pointer" onclick="window.location.href='{{ route('books.show', $book->id) }}'">
                        <div class="relative aspect-[2/3] rounded-2xl overflow-hidden shadow-md mb-3 bg-gray-200">
                            <img src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://placehold.co/300x450?text=' . urlencode($book->judul) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <h4 class="font-bold text-gray-800 text-sm truncate">{{ $book->judul }}</h4>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </main>

    <script>
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const desktopBtn = document.getElementById('desktop-sidebar-toggle');
        const mainScroll = document.getElementById('main-scroll');

        function handleMenuClick() {
            if (window.innerWidth < 768) {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            } else {
                sidebar.classList.add('md:-ml-64');
            }
        }

        function scrollToTop() {
            mainScroll.scrollTo({ top: 0, behavior: 'smooth' });
            handleMenuClick();
        }

        function openMobileSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        }

        mobileBtn.addEventListener('click', openMobileSidebar);
        overlay.addEventListener('click', handleMenuClick);
        desktopBtn.addEventListener('click', () => {
            sidebar.classList.toggle('md:-ml-64');
        });
    </script>
</body>
</html>
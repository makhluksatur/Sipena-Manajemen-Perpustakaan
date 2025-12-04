<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPENA - Digital Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> 
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        html { scroll-behavior: smooth; }
    </style>
</head>

<body class="bg-[#F8F9FD] text-gray-800 overflow-x-hidden"> 

    <nav class="sticky top-0 border-b border-gray-200 bg-white/95 backdrop-blur-md z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20">
            <div class="flex items-center gap-4">

                <a href="{{ route('katalog') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-md">
                        S
                    </div>
                    <span class="font-bold text-xl text-black">Sipena<span class="text-blue-500">Library</span></span>
                </a>
            </div>

            <div class="hidden md:flex items-center gap-2 lg:gap-4">
                <a href="{{ route('katalog') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Beranda</a>
                @auth
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">My Dashboard</a>
                @endauth
                <a href="{{ route('katalog') }}#section-populer" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Buku Populer</a>
                <a href="{{ route('katalog') }}#section-terbaru" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Buku Terbaru</a>
                <a href="{{ route('katalog') }}#section-semuabuku" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Katalog Buku</a>
            </div>
            
            <div class="flex items-center gap-4">
                @auth
                <div class="relative" x-data="{ openProfile: false }">
                    <div class="flex items-center gap-2 cursor-pointer" @click="openProfile = !openProfile">
                        <button class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </button>
                    </div>
                    <div x-show="openProfile" @click.outside="openProfile = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-gray-100 py-2 z-50 origin-top-right"
                         style="display: none;">
                        <div class="px-4 py-2 text-sm font-semibold text-gray-800 border-b mb-1">{{ Auth::user()->name }}</div>
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">Dashboard</a>
                        <a href="{{ route('katalog') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">Beranda</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-100 transition">Keluar Akun</button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('portal') }}" class="px-3 py-2 rounded-lg text-sm font-bold text-blue-600 hover:text-blue-700 hover:bg-blue-50 transition">Masuk / Daftar</a>
                @endauth
                
                <button id="mobile-menu-toggle" class="md:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-full focus:outline-none transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu-dropdown" class="md:hidden px-4 pb-4 hidden">
            <div class="flex flex-col space-y-1">
                <a href="{{ route('katalog') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-white bg-blue-600 shadow transition">Beranda</a>
                @auth
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">My Dashboard</a>
                @endauth
                <a href="{{ route('katalog') }}#section-populer" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Buku Populer</a>
                <a href="{{ route('katalog') }}#section-terbaru" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Buku Terbaru</a>
                <a href="{{ route('katalog') }}#section-semuabuku" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Katalog Buku</a>
            </div>
        </div>
    </nav>

    <main class="flex flex-col bg-[#F8F9FD] transition-all duration-300">

        <header class="h-24 flex items-center justify-between px-8 bg-[#F8F9FD] flex-shrink-0 relative z-20">
            <div class="flex items-center gap-4 w-full max-w-7xl mx-auto">
                
                <div class="relative w-full flex items-center gap-3">
                    
                    <div class="relative flex-grow"> 
                        <span class="absolute left-4 top-3.5 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <form id="search-form" action="{{ route('katalog') }}" method="GET">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ request('search') }}" 
                                placeholder="Cari judul, penulis, atau tahun..." 
                                class="w-full pl-12 pr-4 py-3 bg-white border-none rounded-xl text-sm shadow-md hover:shadow-lg focus:ring-2 focus:ring-blue-100 outline-none placeholder-gray-400 text-gray-600 transition" 
                                autocomplete="off"
                            >
                        </form>
                    </div>
                    
                    <button id="filter-toggle-btn" class="p-3 bg-white border border-gray-300 rounded-xl text-gray-600 hover:bg-gray-50 hover:shadow-lg transition duration-300" title="Buka Filter Lanjut">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4h-3m3 4h3M5.636 18.364A9 9 0 013 12h2M18.364 5.636A9 9 0 0121 12h-2"></path>
                        </svg>
                    </button>
                </div>
                
            </div>
        </header>

        <div id="filter-panel" class="w-full bg-white p-6 shadow-xl z-10 hidden md:block transition-all duration-300">
            <div class="max-w-7xl mx-auto">
                <form id="filter-form" action="{{ route('katalog') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                    
                    <div>
                        <label for="category_filter" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select id="category_filter" name="category" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 text-sm">
                            <option value="">Semua Kategori</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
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
                        <button type="submit" class="w-full p-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                            Terapkan
                        </button>
                        <a href="{{ route('katalog') }}" class="clear-filter p-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition flex items-center justify-center" title="Hapus Filter">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </a>
                    </div>
                    
                </form>
            </div>
        </div>

        <div id="main-scroll" class="w-full max-w-7xl mx-auto overflow-y-auto p-8 no-scrollbar pb-20 scroll-smooth">
            
            @if(request('search') || request('category') || request('year') || request('rating'))
                <div id="section-hasil" class="scroll-mt-24">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        Hasil Pencarian
                        @if(request('search'))
                            untuk "{{ request('search') }}"
                        @endif
                    </h2>
                    
                    @if($books->count() > 0)
                        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                            @foreach($books as $book)
                            <div class="group cursor-pointer" onclick="window.location.href='{{ route('books.show', $book->id) }}'">
                                <div class="relative aspect-[2/3] rounded-2xl overflow-hidden shadow-md mb-3 bg-gray-200">
                                    <img src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://placehold.co/300x450?text=' . urlencode($book->judul) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                </div>
                                <h4 class="font-bold text-gray-800 text-sm truncate">{{ $book->judul }}</h4>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500 text-lg">Tidak ada buku yang ditemukan.</p>
                        </div>
                    @endif
                </div>
            
            @else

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
            
            @endif

        </div>
    </main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.getElementById('search-form');
        const filterForm = document.getElementById('filter-form');
        const filterPanel = document.getElementById('filter-panel');
        const filterToggleBtn = document.getElementById('filter-toggle-btn');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle'); // BARU
        const mobileMenuDropdown = document.getElementById('mobile-menu-dropdown'); // BARU
        
        function toggleFilterPanel() {
            if (window.matchMedia('(min-width: 768px)').matches) { 
                filterPanel?.classList.toggle('hidden');
            
                if (filterPanel.classList.contains('hidden')) {
                    filterPanel.classList.remove('md:block');
                } else {
                    filterPanel.classList.add('md:block');
                }

            } else {
                filterPanel?.classList.toggle('hidden');
            }
        }

        function toggleMobileMenu() {
            mobileMenuDropdown?.classList.toggle('hidden');
        }

        function handleSearchAndFilter(event) {
            event.preventDefault(); 
            
            filterPanel?.classList.add('hidden'); 
            filterPanel?.classList.remove('md:block'); 


            let params = new URLSearchParams();
            
            const searchInput = searchForm?.querySelector('input[name="search"]');
            if (searchInput && searchInput.value.trim() !== '') {
                params.set('search', searchInput.value.trim());
            }

            if (filterForm) {
                const filterData = new FormData(filterForm);
                filterData.forEach((value, key) => {
                    if (value && value.trim() !== '') {
                        if (key !== 'search') { 
                            params.set(key, value.trim());
                        }
                    }
                });
            }

            const actionUrl = searchForm?.getAttribute('action') || '/katalog';
            window.location.href = `${actionUrl}?${params.toString()}`;
        }

        if (mobileMenuToggle) mobileMenuToggle.addEventListener('click', toggleMobileMenu);

        if (filterToggleBtn) filterToggleBtn.addEventListener('click', toggleFilterPanel); 

        if (searchForm) searchForm.addEventListener('submit', handleSearchAndFilter); 

        if (filterForm) filterForm.addEventListener('submit', handleSearchAndFilter); 
        
        const mobileLinks = document.querySelectorAll('#mobile-menu-dropdown a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenuDropdown.classList.add('hidden');
            });
        });

        if (window.location.hash) {
            const hash = window.location.hash;
            const targetElement = document.querySelector(hash);
            
            if (targetElement) {
                setTimeout(() => {
                    targetElement.scrollIntoView({ behavior: 'smooth' });
                }, 100);
            }
        }
    });
</script>
</body>
</html>
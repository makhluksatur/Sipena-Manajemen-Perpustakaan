@php
    $unreadCount = \App\Models\Notification::where('user_id', Auth::id())
        ->where('is_read', false)
        ->count();

    $notifications = \App\Models\Notification::where('user_id', Auth::id())
        ->where('is_read', false)
        ->orderBy('created_at', 'DESC')
        ->limit(10)
        ->get();

    // Fungsi bantu untuk menampilkan role dengan rapi
    $getRoleDisplay = function ($role) {
        if (!$role) return 'Tamu';
        return ucwords(str_replace(['_', '-'], ' ', $role));
    };

    $userRole = Auth::user()->role ?? null;
    $theme = $theme ?? 'light'; 

    $navClass = $theme === 'dark' 
        ? 'border-b border-gray-800 bg-[#0f172a]/90 backdrop-blur-md text-white' 
        : 'border-b border-gray-200 bg-white/95 backdrop-blur-md text-gray-800';
    
    $linkDefault = $theme === 'dark' ? 'text-gray-400 hover:text-white' : 'text-gray-600 hover:bg-gray-100';
    $linkActive = $theme === 'dark' ? 'text-white border-b-2 border-blue-500' : 'text-white bg-blue-600 shadow hover:bg-blue-700';

@endphp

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
            
            {{-- Mobile Menu Toggle Button --}}
            <button id="mobile-menu-toggle" class="md:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-full focus:outline-none transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu Dropdown --}}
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
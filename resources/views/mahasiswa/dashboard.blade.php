<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Sipena</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen font-sans">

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
                <a href="{{ route('katalog') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ Request::routeIs('katalog') ? 'text-white bg-blue-600 shadow hover:bg-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-gray-900' }} transition">Beranda</a>
                @auth
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ Request::routeIs('dashboard') ? 'text-gray-600  hover:bg-blue-50' : 'text-gray-600 hover:bg-blue-50 hover:text-black' }} transition">My Dashboard</a>
                @endauth
                <a href="{{ route('katalog') }}#section-populer" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-blue-50 hover:text-gray-900 transition">Buku Populer</a>
                <a href="{{ route('katalog') }}#section-terbaru" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-blue-50 hover:text-gray-900 transition">Buku Terbaru</a>
                <a href="{{ route('katalog') }}#section-semuabuku" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-blue-50 hover:text-gray-900 transition">Katalog Buku</a>
            </div>

            <div class="flex items-center gap-4">
                @auth
                <x-notifications.dropdown :notifications="$myNotifications" />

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

    <main class="py-10">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-blue-600 rounded-3xl p-8 mb-10 shadow-2xl shadow-blue-900/20 relative overflow-hidden flex flex-col md:flex-row justify-between items-center">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
                
                <div class="relative z-10 w-full md:w-auto">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-2 flex items-center gap-3">
                        Halo, {{ Auth::user()->name }}! 
                    </h1>
                    <p class="text-blue-100 text-lg opacity-90">
                        Selamat datang kembali. Cek status peminjamanmu di bawah ini.
                    </p>
                </div>

                <div class="relative z-10 mt-6 md:mt-0">
                    <a href="{{ route('katalog') }}" class="px-6 py-3 bg-white text-blue-700 hover:bg-blue-50 rounded-xl text-sm font-bold shadow-lg transition flex items-center gap-2 transform hover:scale-105 active:scale-95">
                        <i class="fa-solid fa-plus"></i> Pinjam Buku Baru
                    </a>
                </div>
            </div>

            <div class="space-y-9">
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-lg mb-8"> 
                    <h4 class="text-gray-900 font-bold mb-3">Pengumuman</h4>
                    <ul class="text-gray-600 text-sm space-y-2">
                        <li>📌 Pastikan untuk mengembalikan buku tepat waktu.</li>
                        <li>📌 Bayar denda untuk membuka blokir peminjaman baru.</li>
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 items-start">

                <div class="lg:col-span-2 space-y-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-lg flex items-center justify-between group hover:border-blue-500/30 transition">
                            <div>
                                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Sedang Dipinjam</p>
                                <h3 class="text-4xl font-bold text-gray-900">{{ $activeLoans->count() }} <span class="text-lg font-normal text-gray-500">Judul</span></h3>
                            </div>
                            <div class="w-16 h-16 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-600 text-3xl border border-blue-500/20 group-hover:scale-110 transition">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-lg flex items-center justify-between group hover:border-red-500/30 transition">
                            <div>
                                <p class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-1">Total Denda</p>
                                <h3 class="text-4xl font-bold {{ $totalFine > 0 ? 'text-red-600' : 'text-gray-900' }}">
                                    Rp {{ number_format(abs($totalFine), 0, ',', '.') }}
                                </h3>
                            </div>
                            <div class="w-16 h-16 {{ $totalFine > 0 ? 'bg-red-500/10 text-red-600 border-red-500/20' : 'bg-red-500/10 text-red-600 border-red-500/20' }} rounded-2xl flex items-center justify-center text-3xl border group-hover:scale-110 transition">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                            <span class="w-1 h-8 bg-blue-600 rounded-full"></span>
                            Peminjaman Aktif
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @forelse($activeLoans as $loan)
                                <div class="bg-white border border-gray-200 rounded-2xl p-5 flex gap-5 hover:border-blue-500/30 transition group relative overflow-hidden shadow-lg">
                                    <div class="absolute top-0 right-0 w-20 h-full bg-gradient-to-l from-blue-500/5 to-transparent pointer-events-none"></div>

                                    <div class="w-24 h-36 bg-gray-200 rounded-xl overflow-hidden flex-shrink-0 relative shadow-md border border-gray-300">
                                        <img src="{{ $loan->book->cover ? asset('storage/'.$loan->book->cover) : 'https://placehold.co/150x220/E5E7EB/6B7280?text=No+Cover' }}" 
                                             class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition duration-500">
                                        <div class="absolute top-1 left-1 bg-gray-900/70 backdrop-blur-sm text-white text-[9px] font-mono px-1.5 py-0.5 rounded">
                                            #{{ $loan->id }}
                                        </div>
                                    </div>

                                    <div class="flex-1 flex flex-col justify-between relative z-10">
                                        <div>
                                            <div>
                                                <h4 class="text-lg font-bold text-gray-900 leading-tight mb-1 line-clamp-2" title="{{ $loan->book->judul }}">
                                                    {{ $loan->book->judul }}
                                                </h4>
                                                <p class="text-sm text-gray-600 mb-3 line-clamp-1">{{ $loan->book->penulis }}</p>

                                                @php
                                                $todayCheck = \Carbon\Carbon::today()->startOfDay(); 
                                                $jatuhTempo = \Carbon\Carbon::parse($loan->tgl_jatuh_tempo)->startOfDay();
                                                
                                                $isOverdue = $todayCheck->gt($jatuhTempo);

                                                if ($isOverdue) {
                                                    $hariDiff = $todayCheck->diffInDays($jatuhTempo);
                                                    $sisaHari = $hariDiff * -1; 
                                                } else {
                                                    $hariDiff = $jatuhTempo->diffInDays($todayCheck);
                                                    $sisaHari = $hariDiff;
                                                }

                                                $totalDurasi = \Carbon\Carbon::parse($loan->tgl_pinjam)->diffInDays($jatuhTempo->copy()->addSecond()) ?: 1;
                                                $hariBerjalan = \Carbon\Carbon::parse($loan->tgl_pinjam)->diffInDays($todayCheck);
                                                $progress = min(100, ($hariBerjalan / $totalDurasi) * 100);
                                                $progressColor = $isOverdue ? 'bg-red-600' : ($sisaHari < 3 ? 'bg-yellow-500' : 'bg-blue-600');
                                                @endphp
                                                
                                                <div class="bg-gray-100 rounded-lg p-2.5 border border-gray-300">
                                                    <div class="flex justify-between text-[11px] font-bold mb-1.5">
                                                        @if($sisaHari >= 0)
                                                            <span class="text-blue-600 flex items-center gap-1">Sisa {{ round($sisaHari) }} Hari</span>
                                                        @else
                                                            <span class="text-red-600 flex items-center gap-1">Telat {{ abs(round($sisaHari)) }} Hari</span>
                                                        @endif
                                                        <span class="text-gray-500 font-normal">{{ $jatuhTempo->format('d M') }}</span>
                                                    </div>
                                                    <div class="w-full bg-gray-300 rounded-full h-1.5 overflow-hidden">
                                                        <div class="h-1.5 rounded-full {{ $progressColor }} transition-all duration-1000" style="width: {{ $sisaHari < 0 ? '100' : $progress }}%"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            @if($sisaHari >= 0)
                                                <div class="mt-3 flex justify-end">
                                                    <form action="{{ route('loans.renew', $loan->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT') 
                                                        <button type="submit" class="text-xs bg-blue-100 hover:bg-blue-600 hover:text-white text-blue-700 px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1 border border-blue-300">
                                                            <i class="fa-solid fa-rotate-right"></i> Perpanjang
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300 flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-200 rounded-full flex items-center justify-center text-4xl mb-4 text-gray-500">📚</div>
                                    <h4 class="text-gray-900 font-bold text-lg">Belum ada buku yang dipinjam.</h4>
                                    <p class="text-gray-600 text-sm mt-1 mb-6">Mulai petualangan membacamu sekarang!</p>
                                    <a href="{{ route('katalog') }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-full text-sm font-bold transition">
                                        Jelajahi Katalog
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="relative z-10 w-full md:w-auto">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                            <span class="w-1 h-8 bg-gray-500 rounded-full"></span>
                            Riwayat Peminjaman Terakhir
                        </h3>

                        <div class="relative z-10 w-full md:w-auto bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-lg">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm text-gray-600">
                                    <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-xs border-b border-gray-200">
                                        <tr>
                                            <th class="px-6 py-4">Buku</th>
                                            <th class="px-6 py-4">Tgl Pinjam</th>
                                            <th class="px-6 py-4">Tgl Kembali</th>
                                            <th class="px-6 py-4 text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @forelse($historyLoans as $loan)
                                            <tr class="hover:bg-gray-50 transition group">
                                                <td class="px-6 py-4 font-medium text-gray-900 flex items-center gap-4">
                                                    <img src="{{ $loan->book->cover ? asset('storage/'.$loan->book->cover) : 'https://placehold.co/50x75/E5E7EB/6B7280?text=Cover' }}" 
                                                         class="w-8 h-12 object-cover rounded shadow-sm group-hover:scale-110 transition">
                                                    <span class="line-clamp-2">{{ $loan->book->judul }}</span>
                                                </td>
                                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($loan->tgl_pinjam)->format('d M Y') }}</td>
                                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($loan->tgl_jatuh_tempo)->format('d M Y') }}</td>
                                                <td class="px-6 py-4 text-center">
                                                    @if($loan->status == 'dikembalikan' || $loan->status == 'kembali')
                                                        <span class="bg-green-500/20 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Dikembalikan</span>
                                                    @elseif($loan->status == 'telat')
                                                        <span class="bg-red-500/20 text-red-600 px-3 py-1 rounded-full text-xs font-bold">Telat</span>
                                                    @else
                                                        <span class="bg-blue-500/20 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">Dipinjam</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-6 py-10 text-center text-gray-500">Belum ada riwayat peminjaman.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenuDropdown = document.getElementById('mobile-menu-dropdown');

            mobileMenuToggle.addEventListener('click', function() {
                mobileMenuDropdown.classList.toggle('hidden');
            });
        });
    </script>
</body>
</html>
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
        .bg-sipena-dark { background-color: #0f172a; } 
        .bg-sipena-card { background-color: #1e293b; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    </style>
</head>

<body class="bg-sipena-dark text-white min-h-screen font-sans">

    <nav class="border-b border-gray-800 bg-[#0f172a]/90 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20">
            <div class="flex items-center gap-10">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-blue-500/40 transition group-hover:scale-105">S</div>
                    <span class="font-bold text-xl tracking-wide text-white">Sipena<span class="text-blue-500">Library</span></span>
                </a>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="text-white text-sm font-bold border-b-2 border-blue-500 pb-1">Dashboard</a>
                    <a href="{{ route('katalog') }}" class="text-gray-400 hover:text-white text-sm font-medium transition pb-1 hover:border-b-2 hover:border-gray-600">Katalog Buku</a>
                </div>
            </div>

            <div class="flex items-center gap-6">
                <x-notifications.dropdown :notifications="$myNotifications" />

                <div class="h-6 w-px bg-gray-700 hidden md:block"></div>

                <div class="relative" x-data="{ openProfile: false }">
                    <div class="flex items-center gap-3 cursor-pointer group" @click="openProfile = !openProfile">
                        <div class="text-right hidden md:block leading-tight">
                            <div class="text-sm font-bold text-white group-hover:text-blue-400 transition">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-gray-400">Mahasiswa</div>
                        </div>
                        <button class="h-10 w-10 rounded-full border-2 border-gray-600 group-hover:border-blue-500 flex items-center justify-center text-gray-300 font-bold bg-[#1e293b] overflow-hidden transition shadow-md">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </button>
                    </div>

                    <div x-show="openProfile" 
                         @click.outside="openProfile = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 top-12 mt-2 w-56 bg-[#1e293b] rounded-xl shadow-xl border border-gray-700 py-2 z-50 origin-top-right"
                         style="display: none;">

                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-700 hover:text-white transition group">
                            <i class="fa-solid fa-user-gear mr-3 text-gray-500 group-hover:text-blue-400"></i> Pengaturan Akun
                        </a>
                        
                        <div class="border-t border-gray-700 my-1"></div>
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center text-left px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 transition group rounded-b-xl">
                                <i class="fa-solid fa-right-from-bracket mr-3 text-red-500/70 group-hover:text-red-400"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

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

                @if($totalFine > 0)
                    <div class="relative z-10 mt-6 md:mt-0 flex-1 md:ml-8 md:max-w-xl">
                        <div class="bg-red-900/40 border border-red-400 text-white p-4 rounded-xl shadow-lg flex flex-col sm:flex-row items-center gap-4 backdrop-blur-sm">
                            <div class="flex items-center gap-3">
                                <div class="bg-red-600 p-2 rounded-full shrink-0 animate-pulse">
                                    <i class="fa-solid fa-triangle-exclamation text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm leading-tight">
                                        Kamu memiliki denda tertunggak sebesar 
                                        <span class="font-bold text-yellow-300 text-lg">Rp {{ number_format($totalFine, 0, ',', '.') }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="text-center sm:text-right w-full sm:w-auto border-t sm:border-t-0 sm:border-l border-red-400/30 pt-2 sm:pt-0 sm:pl-4">
                                <span class="text-xs font-bold uppercase tracking-wide text-red-200 block">Status Akun</span>
                                <span class="bg-red-600 text-white text-[10px] font-bold px-2 py-1 rounded inline-block mt-1">
                                    DIBLOKIR
                                </span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="relative z-10 mt-6 md:mt-0">
                        <a href="{{ route('katalog') }}" class="px-6 py-3 bg-white text-blue-700 hover:bg-blue-50 rounded-xl text-sm font-bold shadow-lg transition flex items-center gap-2 transform hover:scale-105 active:scale-95">
                            <i class="fa-solid fa-plus"></i> Pinjam Buku Baru
                        </a>
                    </div>
                @endif
            </div>

            <div class="space-y-9">
                <div class="bg-sipena-card p-6 rounded-2xl border border-gray-700/50 shadow-lg mb-8"> 
                    <h4 class="text-white font-bold mb-3">Pengumuman</h4>
                    <ul class="text-gray-400 text-sm space-y-2">
                        <li>📌 Pastikan untuk mengembalikan buku tepat waktu.</li>
                        <li>📌 Bayar denda untuk membuka blokir peminjaman baru.</li>
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                <div class="lg:col-span-2 space-y-10">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-sipena-card p-6 rounded-2xl border border-gray-700/50 shadow-lg flex items-center justify-between group hover:border-blue-500/30 transition">
                            <div>
                                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Sedang Dipinjam</p>
                                <h3 class="text-4xl font-bold text-white">{{ $activeLoans->count() }} <span class="text-lg font-normal text-gray-500">Judul</span></h3>
                            </div>
                            <div class="w-16 h-16 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-400 text-3xl border border-blue-500/20 group-hover:scale-110 transition">
                                <i class="fa-solid fa-book-open"></i>
                            </div>
                        </div>

                        <div class="bg-sipena-card p-6 rounded-2xl border {{ $totalFine > 0 ? 'border-red-500/50' : 'border-gray-700/50' }} shadow-lg flex items-center justify-between group hover:border-blue-500/30 transition">
                            <div>
                                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Denda</p>
                                <h3 class="text-4xl font-bold {{ $totalFine > 0 ? 'text-red-500' : 'text-white' }}">
                                    Rp {{ number_format($totalFine, 0, ',', '.') }}
                                </h3>
                                @if($totalFine > 0)
                                    <span class="inline-block px-2 py-1 bg-red-500/20 text-red-400 text-xs font-bold rounded mt-3 animate-pulse">
                                        Denda Belum Lunas
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-1 bg-green-500/20 text-green-400 text-xs font-bold rounded mt-4">
                                        Bebas Denda
                                    </span>
                                @endif
                            </div>
                            <div class="w-16 h-16 {{ $totalFine > 0 ? 'bg-red-500/10 text-red-500 border-red-500/20' : 'bg-green-500/10 text-green-500 border-green-500/20' }} rounded-2xl flex items-center justify-center text-3xl border group-hover:scale-110 transition">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                            <span class="w-1 h-8 bg-blue-500 rounded-full"></span>
                            Peminjaman Aktif
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @forelse($activeLoans as $loan)
                                <div class="bg-sipena-card border border-gray-700/50 rounded-2xl p-5 flex gap-5 hover:border-blue-500/30 transition group relative overflow-hidden">
                                    <div class="absolute top-0 right-0 w-20 h-full bg-gradient-to-l from-blue-500/5 to-transparent pointer-events-none"></div>

                                    <div class="w-24 h-36 bg-gray-800 rounded-xl overflow-hidden flex-shrink-0 relative shadow-lg border border-gray-700">
                                        <img src="{{ $loan->book->cover ? asset('storage/'.$loan->book->cover) : 'https://placehold.co/150x220/334155/FFF?text=No+Cover' }}" 
                                             class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition duration-500">
                                        <div class="absolute top-1 left-1 bg-black/70 backdrop-blur-sm text-white text-[9px] font-mono px-1.5 py-0.5 rounded">
                                            #{{ $loan->id }}
                                        </div>
                                    </div>

                                    <div class="flex-1 flex flex-col justify-between relative z-10">
                                        <div>
                                            <h4 class="text-lg font-bold text-white leading-tight mb-1 line-clamp-2" title="{{ $loan->book->judul }}">
                                                {{ $loan->book->judul }}
                                            </h4>
                                            <p class="text-sm text-gray-400 mb-3 line-clamp-1">{{ $loan->book->penulis }}</p>

                                            @php
                                                $today = \Carbon\Carbon::now();
                                                $jatuhTempo = \Carbon\Carbon::parse($loan->tgl_jatuh_tempo);
                                                $sisaHari = $today->diffInDays($jatuhTempo, false);
                                                $totalDurasi = \Carbon\Carbon::parse($loan->tgl_pinjam)->diffInDays($jatuhTempo) ?: 1;
                                                $hariBerjalan = \Carbon\Carbon::parse($loan->tgl_pinjam)->diffInDays($today);
                                                $progress = min(100, ($hariBerjalan / $totalDurasi) * 100);
                                                $progressColor = $sisaHari < 0 ? 'bg-red-500' : ($sisaHari < 3 ? 'bg-yellow-500' : 'bg-blue-500');
                                            @endphp

                                            <div class="bg-gray-800/50 rounded-lg p-2.5 border border-gray-700/50">
                                                <div class="flex justify-between text-[11px] font-bold mb-1.5">
                                                    @if($sisaHari >= 0)
                                                        <span class="text-blue-400 flex items-center gap-1">Sisa {{ round($sisaHari) }} Hari</span>
                                                    @else
                                                        <span class="text-red-400 flex items-center gap-1">Telat {{ abs(round($sisaHari)) }} Hari</span>
                                                    @endif
                                                    <span class="text-gray-500 font-normal">{{ $jatuhTempo->format('d M') }}</span>
                                                </div>
                                                <div class="w-full bg-gray-700 rounded-full h-1.5 overflow-hidden">
                                                    <div class="h-1.5 rounded-full {{ $progressColor }} transition-all duration-1000" style="width: {{ $sisaHari < 0 ? '100' : $progress }}%"></div>
                                                </div>
                                            </div>
                                        </div>

                                        @if($sisaHari >= 0)
                                            <div class="mt-3 flex justify-end">
                                                <form action="{{ route('loans.renew', $loan->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT') 
                                                    <button type="submit" class="text-xs bg-blue-600/10 hover:bg-blue-600 hover:text-white text-blue-400 px-3 py-1.5 rounded-lg font-bold transition flex items-center gap-1 border border-blue-600/20">
                                                        <i class="fa-solid fa-rotate-right"></i> Perpanjang
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-16 bg-[#1e293b] rounded-2xl border border-dashed border-gray-700 flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center text-4xl mb-4 text-gray-600">📚</div>
                                    <h4 class="text-white font-bold text-lg">Belum ada buku yang dipinjam.</h4>
                                    <p class="text-gray-500 text-sm mt-1 mb-6">Mulai petualangan membacamu sekarang!</p>
                                    
                                    {{-- HANYA MUNCULKAN TOMBOL JIKA TIDAK ADA DENDA --}}
                                    @if($totalFine <= 0)
                                        <a href="{{ route('katalog') }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-full text-sm font-bold transition">
                                            Jelajahi Katalog
                                        </a>
                                    @endif
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-10">
                        <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                            <span class="w-1 h-8 bg-gray-500 rounded-full"></span>
                            Riwayat Peminjaman Terakhir
                        </h3>

                        <div class="bg-sipena-card border border-gray-700/50 rounded-2xl overflow-hidden shadow-lg">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm text-gray-400">
                                    <thead class="bg-gray-800/50 text-gray-200 uppercase font-bold text-xs border-b border-gray-700/50">
                                        <tr>
                                            <th class="px-6 py-4">Buku</th>
                                            <th class="px-6 py-4">Tgl Pinjam</th>
                                            <th class="px-6 py-4">Tgl Kembali</th>
                                            <th class="px-6 py-4 text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-700/50">
                                        @forelse($historyLoans as $loan)
                                            <tr class="hover:bg-gray-800/30 transition group">
                                                <td class="px-6 py-4 font-medium text-white flex items-center gap-4">
                                                    <img src="{{ $loan->book->cover ? asset('storage/'.$loan->book->cover) : 'https://placehold.co/50x75/334155/FFF?text=Cover' }}" 
                                                         class="w-8 h-12 object-cover rounded shadow-sm group-hover:scale-110 transition">
                                                    <span class="line-clamp-2">{{ $loan->book->judul }}</span>
                                                </td>
                                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($loan->tgl_pinjam)->format('d M Y') }}</td>
                                                <td class="px-6 py-4">{{ \Carbon\Carbon::parse($loan->tgl_jatuh_tempo)->format('d M Y') }}</td>
                                                <td class="px-6 py-4 text-center">
                                                    @if($loan->status == 'dikembalikan' || $loan->status == 'kembali')
                                                        <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-xs font-bold">Dikembalikan</span>
                                                    @elseif($loan->status == 'telat')
                                                        <span class="bg-red-500/20 text-red-400 px-3 py-1 rounded-full text-xs font-bold">Telat</span>
                                                    @else
                                                        <span class="bg-blue-500/20 text-blue-400 px-3 py-1 rounded-full text-xs font-bold">Dipinjam</span>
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

</body>
</html>
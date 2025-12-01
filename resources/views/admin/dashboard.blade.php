<x-app-layout>
    @php
        $bgDark = 'bg-[#0f172a]'; 
        $bgCard = 'bg-[#1e293b]';
        $textLight = 'text-white';
        $textMuted = 'text-gray-400';
        $borderDark = 'border-gray-700';
    @endphp

    <div class="py-12 {{ $bgDark }} min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="bg-purple-800 rounded-3xl p-8 shadow-2xl shadow-purple-900/40 relative overflow-hidden flex flex-col justify-center {{ $textLight }} h-40">
                 <div class="relative z-10">
                    <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-2">
                        Helow Again, Admin Dewa!
                    </h1>
                    <p class="text-purple-200 text-lg opacity-90">
                        Pusat Manajemen Perpustakaan Digital SIPENA
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div class="p-6 rounded-2xl shadow-xl border-l-4 border-blue-500 {{ $bgCard }} {{ $textLight }} transition hover:shadow-blue-900/30">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Koleksi Buku</h3>
                    <p class="text-4xl font-extrabold mt-1">{{ $totalBuku }} <span class="text-lg font-normal {{ $textMuted }}">Judul</span></p>
                </div>
                
                <div class="p-6 rounded-2xl shadow-xl border-l-4 border-green-500 {{ $bgCard }} {{ $textLight }} transition hover:shadow-green-900/30">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Mahasiswa Terdaftar</h3>
                    <p class="text-4xl font-extrabold mt-1">{{ $totalUser }} <span class="text-lg font-normal {{ $textMuted }}">Orang</span></p>
                </div>

                <a href="{{ route('loans.active') }}" class="sm:col-span-2 lg:col-span-1 block p-6 rounded-2xl shadow-xl border-l-4 border-yellow-500 {{ $bgCard }} {{ $textLight }} transition hover:shadow-yellow-900/30 cursor-pointer group hover:scale-[1.02]">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider group-hover:text-yellow-400 transition">Buku Yang Sedang Dipinjam</h3>
                            <p class="text-4xl font-extrabold mt-1 text-yellow-300">{{ $totalPinjam }} <span class="text-lg font-normal {{ $textMuted }}">Buku</span></p>
                        </div>

                        <div class="text-yellow-500 opacity-50 group-hover:opacity-100 transition transform group-hover:translate-x-1">
                            <i class="fa-solid fa-arrow-right text-2xl"></i>
                        </div>
                    </div>

                    <p class="text-xs text-yellow-500/70 mt-2 italic flex items-center gap-1">
                        Lihat Daftar Pinjaman <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </p>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2 {{ $bgCard }} p-8 rounded-2xl shadow-xl border {{ $borderDark }} {{ $textLight }}">
                    <h3 class="font-bold text-xl mb-6 flex items-center gap-2 border-b border-gray-700 pb-3">
                        Tren Peminjaman Bulanan ({{ date('Y') }})
                    </h3>
                    
                    <div class="flex items-end justify-between space-x-2 h-64 border-b border-l border-gray-700 p-4 bg-gray-900 rounded-lg">
                        @forelse($chartData as $month => $count)
                            @php
                                $maxVal = $chartData->max() ?: 1; 
                                $height = ($count / $maxVal) * 80; 
                            @endphp

                            <div class="flex-1 flex flex-col items-center justify-end group relative h-full">
                                <span class="mb-1 text-xs font-bold text-white opacity-0 group-hover:opacity-100 transition absolute -top-6">
                                    {{ $count }}
                                </span>
                                @if($count > 0)
                                    <span class="mb-1 text-[10px] font-bold text-blue-300 md:hidden">{{ $count }}</span>
                                @endif

                                <div class="w-full bg-blue-600 hover:bg-blue-500 transition-all duration-500 rounded-t shadow-[0_0_10px_rgba(59,130,246,0.5)]" 
                                     style="height: {{ $count > 0 ? $height . '%' : '4px' }}; min-height: 4px;"> 
                                </div>
                                <span class="text-[10px] text-gray-400 mt-2 font-medium uppercase tracking-wider">{{ $month }}</span>
                            </div>
                        @empty
                            <div class="w-full h-full flex items-center justify-center text-gray-500">
                                Belum ada data peminjaman tahun ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="{{ $bgCard }} p-6 rounded-2xl shadow-xl border {{ $borderDark }} {{ $textLight }}">
                        <h3 class="font-bold text-xl mb-4 flex items-center gap-2 border-b border-gray-700 pb-3">
                            <i class="fa-solid fa-bolt text-yellow-400"></i> Menu Administrasi
                        </h3>

                        <div class="space-y-3">
                            <a href="{{ route('books.index') }}" class="block w-full p-3 bg-gray-700/50 hover:bg-gray-700 text-white rounded-xl text-center border border-gray-700 transition font-bold shadow-md">
                                Kelola Buku
                            </a>
                            <a href="{{ route('users.index') }}" class="block w-full p-3 bg-gray-700/50 hover:bg-gray-700 text-white rounded-xl text-center border border-gray-700 transition font-bold shadow-md">
                                Kelola User
                            </a>
                            <a href="{{ route('loans.report') }}" class="block w-full p-3 bg-gray-700/50 hover:bg-gray-700 text-white rounded-xl text-center border border-gray-700 transition font-bold shadow-md">
                                Laporan Transaksi
                            </a>
                        </div>
                    </div>

                    <div class="{{ $bgCard }} p-6 rounded-2xl shadow-xl border {{ $borderDark }} {{ $textLight }}">
                        <h3 class="font-bold text-red-400 text-xl mb-4 flex items-center gap-2 border-b border-gray-700 pb-3">
                            Peringatan Stok Menipis
                        </h3>
                        <ul class="space-y-3">
                            @forelse($bukuSedikit as $buku)
                                <li class="flex justify-between items-center text-sm border-b border-gray-800 pb-2">
                                    <span class="text-gray-300 truncate w-40">{{ $buku->judul }}</span>
                                    <span class="px-2 py-0.5 bg-red-900/50 text-red-400 rounded-full text-xs font-bold shadow-md">Sisa {{ $buku->stok }}</span>
                                </li>
                            @empty
                                <li class="text-sm text-green-400 bg-green-900/20 p-2 rounded-xl text-center border border-green-700/50">
                                    Semua stok aman! 👍
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
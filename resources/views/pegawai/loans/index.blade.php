<x-app-layout>
    <style>
        input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; }
    </style>

    @php
        $bgDark = 'bg-[#0f172a]'; 
        $bgCard = 'bg-[#1e293b]';
        $textLight = 'text-white';
        $borderDark = 'border-gray-700';

        $getStatusBadge = function ($status) {
            if ($status === 'dipinjam') return 'bg-green-500/20 text-green-400';
            if ($status === 'kembali') return 'bg-blue-500/20 text-blue-400';
            return 'bg-gray-500/20 text-gray-400';
        };

        $getDaysLate = function ($dueDate) {
            if ($dueDate instanceof \Carbon\Carbon && $dueDate->isPast()) {
                return intval($dueDate->startOfDay()->diffInDays(\Carbon\Carbon::now()->startOfDay())); 
            }
            return 0;
        };
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $pageTitle ?? 'Data Peminjaman' }}
        </h2>
    </x-slot>

    <div class="min-h-screen {{ $bgDark }} py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-500/20 border border-green-500 text-white p-4 rounded-xl mb-6 font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-500/20 border border-red-500 text-white p-4 rounded-xl mb-6 font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            <div class="flex flex-col md:flex-row justify-between items-end md:items-center mb-8 gap-4">
                
                <div>
                    <h3 class="text-3xl font-extrabold text-white tracking-tight">
                        {{ $pageTitle ?? 'Daftar Peminjaman' }}
                    </h3>
                    <p class="text-gray-400 text-sm mt-1 leading-relaxed">
                        {{ (isset($enableFilter) && $enableFilter) ? 'Filter dan pantau riwayat sirkulasi perpustakaan.' : 'Daftar buku yang sedang beredar di mahasiswa saat ini.' }}
                    </p>
                </div>
                
                <a href="{{ route('loans.create') }}" class="px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-900/20 flex items-center gap-2 transition transform hover:scale-105 active:scale-95">
                    <i class="fa-solid fa-plus-circle"></i> 
                    <span>Catat Peminjaman</span>
                </a>
            </div>

            @if(isset($enableFilter) && $enableFilter == true)
            <div class="{{ $bgCard }} p-5 rounded-2xl border {{ $borderDark }} shadow-lg mb-8">
                <form action="{{ route('loans.report') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="text-xs text-gray-400 mb-1 block">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="text-xs text-gray-400 mb-1 block">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="text-xs text-gray-400 mb-1 block">Status</label>
                        <select name="status" class="bg-gray-900 border border-gray-700 text-white text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Status</option>
                            <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            <option value="kembali" {{ request('status') == 'kembali' ? 'selected' : '' }}>Sudah Kembali</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="w-full text-white bg-gray-700 hover:bg-gray-600 font-medium rounded-lg text-sm px-5 py-2.5 transition focus:ring-4 focus:ring-gray-800">
                            <i class="fa-solid fa-filter mr-1"></i> Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
            @endif

            <div class="{{ $bgCard }} border {{ $borderDark }} rounded-3xl shadow-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-gray-400">
                        <thead class="bg-gray-800/50 text-gray-200 uppercase font-bold text-xs">
                            <tr>
                                <th class="px-6 py-4">Peminjam</th>
                                <th class="px-6 py-4">Buku & Denda</th>
                                <th class="px-6 py-4">Tgl. Pinjam</th>
                                <th class="px-6 py-4">Jatuh Tempo</th>
                                <th class="px-6 py-4 text-blue-400">Tgl. Kembali</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/50">
                            @forelse ($loans as $loan)
                                @php
                                    $tarifPerBuku = $loan->book->denda_per_hari ?? 1000;
                                    $isLate = ($loan->status == 'dipinjam') && ($loan->tgl_jatuh_tempo instanceof \Carbon\Carbon && $loan->tgl_jatuh_tempo->isPast());
                                    $daysLate = $isLate ? $getDaysLate($loan->tgl_jatuh_tempo) : 0;
                                    $dendaTotal = $daysLate * $tarifPerBuku;
                                @endphp

                                <tr class="hover:bg-gray-800/30 transition {{ $isLate ? 'bg-red-900/10' : '' }}">
                                    
                                    <td class="px-6 py-4">
                                        <div class="text-white font-bold">{{ $loan->user->name ?? 'User Hapus' }}</div>
                                        <div class="text-xs text-gray-500">{{ $loan->user->email ?? '-' }}</div>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div class="text-white font-medium text-base mb-1">{{ $loan->book->judul ?? 'Buku Hapus' }}</div>
                                        
                                        @if ($isLate)
                                            <div class="flex flex-col gap-1 mt-1">
                                                <span class="text-[10px] text-red-400 font-bold bg-red-900/30 border border-red-500/30 px-2 py-1 rounded w-fit flex items-center">
                                                    <i class="fa-solid fa-clock mr-1.5"></i> Telat {{ $daysLate }} Hari
                                                </span>
                                                <span class="text-[10px] text-red-400 font-bold bg-red-900/30 border border-red-500/30 px-2 py-1 rounded w-fit flex items-center">
                                                    <i class="fa-solid fa-circle-exclamation mr-1.5"></i> Potensi: Rp {{ number_format($dendaTotal, 0, ',', '.') }}
                                                </span>
                                            </div>

                                        @elseif($loan->status == 'kembali' && $loan->denda > 0)
                                            <div class="mt-1">
                                                <span class="text-[11px] font-bold text-yellow-500 bg-yellow-500/10 border border-yellow-500/20 px-2 py-1 rounded inline-flex items-center">
                                                    <i class="fa-solid fa-receipt mr-1.5"></i>
                                                    Denda Final: Rp {{ number_format($loan->denda, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4 font-mono text-xs text-gray-300">
                                        {{ $loan->tgl_pinjam->format('d M Y') }}
                                    </td>
                                    
                                    <td class="px-6 py-4 font-mono text-xs">
                                        <span class="{{ $isLate ? 'text-red-500 font-bold' : 'text-yellow-400' }}">
                                            {{ $loan->tgl_jatuh_tempo->format('d M Y') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 font-mono text-xs">
                                        @if($loan->status == 'kembali')
                                            <span class="text-blue-400 font-bold">
                                                {{ $loan->tgl_kembali ? \Carbon\Carbon::parse($loan->tgl_kembali)->format('d M Y') : '-' }}
                                            </span>
                                        @else
                                            <span class="text-gray-600">-</span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded text-[10px] font-bold {{ $getStatusBadge($loan->status) }}">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                        @if($loan->status == 'dipinjam')
                                            <form action="{{ route('loans.update', $loan) }}" method="POST" class="inline-block" onsubmit="return confirm('Proses pengembalian buku?');">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="denda_aktual" value="{{ $dendaTotal }}">
                                                <button type="submit" class="text-xs font-bold bg-green-600 hover:bg-green-700 text-white py-1.5 px-3 rounded shadow transition">
                                                    <i class="fa-solid fa-check"></i> Kembali
                                                </button>
                                            </form>
                                            
                                            @if (!$isLate)
                                                @if ($loan->renewal_count < 2)
                                                    <form action="{{ route('loans.renew', $loan->id) }}" method="POST" class="inline-block ml-2">
                                                        @csrf @method('PUT')
                                                        <button type="submit" class="text-xs font-bold text-blue-400 hover:text-blue-300 transition" 
                                                                onclick="return confirm('Perpanjang buku ini? (Jatah ke-{{ $loan->renewal_count + 1 }} dari 2)')">
                                                            Perpanjang <span class="text-[9px] bg-blue-900/50 px-1 rounded ml-0.5">{{ $loan->renewal_count }}/2</span>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-[10px] text-gray-500 italic ml-2 cursor-help" title="Sudah mencapai batas maksimal 2x perpanjangan">
                                                        Maks. Renew
                                                    </span>
                                                @endif
                                            @endif
                                        @else
                                            <span class="text-gray-500 text-xs italic">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-lg text-gray-500">
                                        <i class="fa-solid fa-folder-open mr-2 mb-2 block text-2xl"></i> 
                                        Tidak ada data transaksi ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($loans->hasPages())
                    <div class="p-4 border-t {{ $borderDark }} bg-gray-900/50">
                        {{ $loans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
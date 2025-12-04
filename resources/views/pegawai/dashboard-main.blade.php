<x-app-layout>
    @php
        $bgDark = 'bg-gray-200'; 
        $bgCard = 'bg-white'; 
        $textLight = 'text-gray-900'; 
        $textMuted = 'text-gray-500'; 
        $lowStock = $lowStock ?? 0; 
        $lateLoans = $lateLoans ?? 0;
        
        $lowStockBooks = $lowStockBooks ?? collect();
        $latestLoans = $latestLoans ?? collect(); 
        $activeLoans = $activeLoans ?? collect(); 
        
        $getDaysLate = function ($dueDate) {
            if ($dueDate instanceof \Carbon\Carbon && $dueDate->isPast()) {
                return $dueDate->diffInDays(\Carbon\Carbon::now());
            }
            return 0;
        };
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Area Staff Perpustakaan') }}
        </h2>
    </x-slot>

    <div class="min-h-screen {{ $bgDark }} py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-10 flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-extrabold {{ $textLight }} tracking-tight flex items-center gap-3">
                        Halo, {{ Auth::user()->name }}! 👋
                    </h3>
                    <p class="text-blue-700 mt-1">Selamat bertugas. Pusat kendali operasional dan koleksi.</p>
                </div>
                <div class="text-right">
                    <p class="{{ $textMuted }} text-sm font-mono">{{ date('l, d F Y') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                
                <a href="{{ route('loans.index') }}" class="group relative {{ $bgCard }} p-8 rounded-3xl border border-gray-200 shadow-xl overflow-hidden hover:border-blue-500/50 transition duration-300 transform hover:scale-[1.02]">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition transform group-hover:scale-110">
                        <i class="fa-solid fa-right-left text-9xl text-gray-300"></i>
                    </div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl mb-6 shadow-lg shadow-blue-600/30">
                            <i class="fa-solid fa-right-left"></i>
                        </div>
                        <h4 class="text-2xl font-bold {{ $textLight }} mb-2">Transaksi Buku</h4>
                        <p class="{{ $textMuted }} text-sm">Kelola peminjaman, pengembalian buku, dan denda pengguna.</p>
                    </div>
                </a>

                <a href="{{ route('books.index') }}" class="group relative {{ $bgCard }} p-8 rounded-3xl border border-gray-200 shadow-xl overflow-hidden hover:border-purple-500/50 transition duration-300 transform hover:scale-[1.02]">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition transform group-hover:scale-110">
                        <i class="fa-solid fa-book text-9xl text-gray-300"></i>
                    </div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl mb-6 shadow-lg shadow-purple-600/30">
                            <i class="fa-solid fa-book"></i>
                        </div>
                        <h4 class="text-2xl font-bold {{ $textLight }} mb-2">Data Buku</h4>
                        <p class="{{ $textMuted }} text-sm">Tambah stok atau update katalog buku.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
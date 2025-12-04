<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $book->judul }} - Detail Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('portal') }}" class="flex items-center">
                        <i class="fa-solid fa-book-open text-blue-600 text-2xl mr-2"></i>
                        <span class="font-bold text-xl tracking-tight">Sipena<span class="text-blue-600">Library</span></span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('katalog') }}" class="text-sm font-bold text-gray-500 hover:text-blue-600">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <nav class="flex text-sm text-gray-500 mb-6">
                <a href="{{ route('katalog') }}" class="hover:text-blue-600">Katalog</a>
                <span class="mx-2">/</span>
                <span class="font-bold text-gray-800">{{ Str::limit($book->judul, 30) }}</span>
            </nav>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                
                <div class="md:col-span-4 lg:col-span-3">
                    <div class="bg-white p-2 rounded-xl shadow-lg border border-gray-100">
                        <div class="aspect-[2/3] overflow-hidden rounded-lg bg-gray-200 relative group">
                            <img src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://placehold.co/400x600?text='.urlencode($book->judul) }}" 
                                 class="w-full h-full object-cover">
                        </div>
                    </div>

                    <div class="mt-4 text-center">
                        @if($book->stok > 0)
                            <div class="inline-block px-4 py-2 bg-green-100 text-green-700 rounded-full font-bold text-sm border border-green-200">
                                <i class="fa-solid fa-check-circle mr-1"></i> Stok Tersedia: {{ $book->stok }}
                            </div>
                        @else
                            <div class="inline-block px-4 py-2 bg-red-100 text-red-700 rounded-full font-bold text-sm border border-red-200">
                                <i class="fa-solid fa-times-circle mr-1"></i> Stok Habis
                            </div>
                        @endif
                    </div>
                </div>

                <div class="md:col-span-8 lg:col-span-9 space-y-6">
                    
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                            <div>
                                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2 leading-tight">{{ $book->judul }}</h1>
                                <p class="text-lg text-gray-500 font-medium">Penulis: <span class="text-blue-600">{{ $book->penulis }}</span></p>
                            </div>
                            <div class="flex items-center bg-yellow-50 px-3 py-2 rounded-lg border border-yellow-100">
                                <i class="fa-solid fa-star text-yellow-400 text-xl mr-2"></i>
                                <div class="flex flex-col">
                                    <span class="text-2xl font-bold text-gray-800 leading-none">{{ number_format($book->average_rating, 1) }}</span>
                                    <span class="text-[10px] text-gray-400 uppercase font-bold">Rating</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Kategori</p>
                                <p class="font-semibold text-gray-800 bg-gray-100 inline-block px-2 py-1 rounded text-sm">
                                    {{ $book->kategori }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Tahun Terbit</p>
                                <p class="font-semibold text-gray-800 text-base">
                                    <i class="fa-regular fa-calendar mr-1 text-gray-400"></i> {{ $book->tahun_terbit }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Sisa Stok</p>
                                <p class="font-semibold {{ $book->stok > 0 ? 'text-green-600' : 'text-red-500' }} text-base">
                                    {{ $book->stok }} Buku
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Denda Keterlambatan</p>
                                <p class="font-semibold text-red-500 text-base">
                                    Rp {{ number_format($book->denda_per_hari, 0, ',', '.') }}<span class="text-xs text-gray-400">/hari</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 text-lg mb-4 flex items-center">
                            <i class="fa-solid fa-align-left mr-2 text-blue-500"></i> Deskripsi Buku
                        </h3>
                        <div class="text-gray-600 leading-relaxed prose max-w-none">
                            @if($book->deskripsi)
                                <p>{{ $book->deskripsi }}</p>
                            @else
                                <p class="italic text-gray-500">Admin/Petugas belum menambahkan deskripsi untuk buku ini.</p>
                            @endif
                        </div>
                    </div>

                    <div class="bg-blue-50 p-6 rounded-2xl border border-blue-100 flex flex-col md:flex-row justify-between items-center gap-4">
                        
                        <div>
                            @guest
                                <h4 class="font-bold text-blue-900 text-lg">Tertarik membaca buku ini?</h4>
                                <p class="text-sm text-blue-700">Login sebagai mahasiswa untuk meminjam buku.</p>
                            @else
                            <h4 class="font-bold text-blue-900 text-lg">Halo, {{ Auth::user()->name }}! 👋</h4>

                            @php
                                $role = Auth::user()->role ?? null;
                            @endphp

                            @if($role === 'mahasiswa')
                                @if($book->stok > 0)
                                    <p class="text-sm text-blue-700">Buku ini tersedia. Yuk pinjam sekarang!</p>
                                @else
                                    <p class="text-sm text-red-600 font-semibold">Yah, stok sedang kosong. Anda bisa melakukan booking.</p>
                                @endif
                            @endif
                            
                            @endguest
                        </div>
                        
                        <div class="flex gap-3 w-full md:w-auto">
                            @if(Auth::check() && Auth::user()->role == 'mahasiswa')
                                @if($book->stok > 0)
                                    <form action="{{ route('loans.store') }}" method="POST" class="w-full">
                                        @csrf
                                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                                        <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                                        <input type="hidden" name="tgl_pinjam" value="{{ date('Y-m-d') }}">
                                        <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-book-reader"></i> Pinjam Sekarang
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('books.reserve', $book->id) }}" method="POST" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full md:w-auto bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-bell"></i> Booking (Antre)
                                        </button>
                                    </form>
                                @endif
                            @elseif(Auth::check())
                                <button disabled class="bg-gray-300 text-gray-500 font-bold py-3 px-6 rounded-xl cursor-not-allowed border border-gray-400">
                                    Admin/Pegawai Mode
                                </button>
                            @else
                                <a href="{{ route('portal') }}" class="w-full md:w-auto text-center bg-white text-blue-600 border border-blue-200 font-bold py-3 px-8 rounded-xl hover:bg-blue-50 transition shadow-sm">
                                    Login untuk Pinjam
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-800 text-lg mb-6 flex items-center">
                            💬 Ulasan Pembaca <span class="ml-2 text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full">{{ $book->reviews->count() }}</span>
                        </h3>

                        @auth
                        <form action="{{ route('books.review', $book->id) }}" method="POST" class="mb-8 p-4 bg-gray-50 rounded-xl border border-gray-100">
                            @csrf
                            <label class="block font-bold text-sm mb-2 text-gray-700">Bagaimana bukunya?</label>
                            <div class="flex gap-4 mb-3">
                                <select name="rating" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                                    <option value="4">⭐⭐⭐⭐ (4)</option>
                                    <option value="3">⭐⭐⭐ (3)</option>
                                    <option value="2">⭐⭐ (2)</option>
                                    <option value="1">⭐ (1)</option>
                                </select>
                                <input type="text" name="comment" placeholder="Tulis komentar singkat..." class="flex-1 border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <button type="submit" class="text-sm bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Kirim Ulasan</button>
                        </form>
                        @endauth

                        <div class="space-y-6">
                            @forelse($book->reviews as $review)
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                                            {{ substr($review->user->name ?? 'A', 0, 1) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-900">{{ $review->user->name ?? 'Pengguna' }}</span>
                                            <span class="text-xs text-gray-400">• {{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="text-yellow-400 text-xs my-1">
                                            {{ str_repeat('★', $review->rating) }}
                                        </div>
                                        <p class="text-gray-600 text-sm">{{ $review->comment }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <p class="italic text-gray-400">Belum ada ulasan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-800 text-gray-400 py-8 text-center text-sm mt-12">
        &copy; {{ date('Y') }} Sipena Digital Library.
    </footer>

</body>
</html>
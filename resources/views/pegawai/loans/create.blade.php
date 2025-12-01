<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            <i class="fa-solid fa-right-left mr-2 text-blue-600"></i> Proses Peminjaman Baru
        </h2>
    </x-slot>

    @php
        $bookData = $books->map(function($book) {
            return [
                'id' => $book->id,
                'judul' => $book->judul,
                'stok' => $book->stok,
                'max_hari_pinjam' => $book->max_hari_pinjam,
                'denda_per_hari' => number_format($book->denda_per_hari, 0, ',', '.'),
            ];
        });
    @endphp

    <div class="py-12" x-data="{ 
        books: @js($bookData),
        selectedBookId: null,
        selectedBook: null,

        // Fungsi yang dijalankan saat buku dipilih
        selectBook(id) {
            this.selectedBookId = id;
            if (id) {
                this.selectedBook = this.books.find(book => book.id == id);
            } else {
                this.selectedBook = null;
            }
        }
    }">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 shadow-xl rounded-2xl border border-gray-100">
                
                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 rounded mb-6 font-medium shadow-sm flex items-center gap-3">
                        <i class="fa-solid fa-circle-xmark text-red-500 text-xl"></i>
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded mb-6 font-medium shadow-sm flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
                        {{ session('success') }}
                    </div>
                @endif
                
                <form action="{{ route('loans.store.pegawai') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-1 space-y-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2">
                                <i class="fa-solid fa-user-tag text-gray-500"></i> Detail Peminjam
                            </h3>

                            <div class="mb-4">
                                <label class="block font-bold mb-2 text-gray-700">Pilih Mahasiswa (Peminjam)</label>
                                <select name="user_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">-- Pilih Mahasiswa --</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-red-500 mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-exclamation-triangle"></i> Peringatan: Peminjaman ditolak jika Mahasiswa punya denda tertunggak!
                                </p>
                            </div>

                            <div class="mb-4">
                                <label class="block font-bold mb-2 text-gray-700">Pilih Buku (Stok Tersedia)</label>
                                <select name="book_id" @change="selectBook($event.target.value)" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">-- Pilih Buku --</option>
                                    @foreach($books as $book)
                                        <option value="{{ $book->id }}" data-stock="{{ $book->stok }}">{{ $book->judul }} - Stok: {{ $book->stok }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="md:col-span-1 space-y-6">
                             <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2">
                                <i class="fa-solid fa-circle-info text-gray-500"></i> Informasi Transaksi
                            </h3>

                            <div class="mb-6">
                                <label class="block font-bold mb-2 text-gray-700">Tanggal Pinjam</label>
                                <input type="date" name="tgl_pinjam" value="{{ date('Y-m-d') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                            </div>

                            <div x-show="selectedBook" x-transition class="bg-blue-50 p-4 rounded-xl border border-blue-200" style="display: none;">
                                <h4 class="font-bold text-blue-800 mb-2 flex items-center gap-2">
                                    <i class="fa-solid fa-list-check"></i> Aturan Pinjam
                                </h4>
                                <ul class="text-sm text-blue-700 space-y-1">
                                    <li class="flex justify-between">
                                        <span>Judul:</span>
                                        <span class="font-semibold text-right" x-text="selectedBook ? selectedBook.judul : ''"></span>
                                    </li>
                                    <li class="flex justify-between">
                                        <span>Maksimal Pinjam:</span>
                                        <span class="font-semibold" x-text="selectedBook ? selectedBook.max_hari_pinjam + ' Hari' : ''"></span>
                                    </li>
                                    <li class="flex justify-between">
                                        <span>Denda per Hari:</span>
                                        <span class="font-semibold text-red-600">Rp <span x-text="selectedBook ? selectedBook.denda_per_hari : '0'"></span></span>
                                    </li>
                                </ul>
                            </div>
                            
                            <div x-show="!selectedBook" class="bg-gray-50 p-4 rounded-xl border border-gray-200 text-gray-500 text-sm text-center" x-transition>
                                Pilih buku untuk melihat aturan peminjaman.
                            </div>
                            
                        </div>
                    </div>

                    <div class="mt-8 pt-4 border-t flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 font-bold shadow-lg transition transform hover:-translate-y-0.5">
                            <i class="fa-solid fa-circle-check mr-2"></i> Catat Peminjaman
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
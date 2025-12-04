<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Buku</h2>
    </x-slot>

<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 border border-gray-100">
            
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <div class="mb-4 col-span-2">
                        <label for="judul" class="block text-sm font-bold mb-2 text-gray-700">Judul Buku <span class="text-red-500">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul', $book->judul) }}" 
                               class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                               @error('judul') border-red-500 @else border-gray-300 @enderror" required>
                        @error('judul')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4 col-span-2">
                        <label for="deskripsi" class="block text-sm font-bold mb-2 text-gray-700">Deskripsi Buku</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" 
                                  class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                  @error('deskripsi') border-red-500 @else border-gray-300 @enderror">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="penulis" class="block text-sm font-bold mb-2 text-gray-700">Penulis <span class="text-red-500">*</span></label>
                        <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $book->penulis) }}" 
                               class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                               @error('penulis') border-red-500 @else border-gray-300 @enderror" required>
                        @error('penulis')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="block text-sm font-bold mb-2 text-gray-700">Stok <span class="text-red-500">*</span></label>
                        <input type="number" id="stok" name="stok" value="{{ old('stok', $book->stok) }}" 
                               class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                               @error('stok') border-red-500 @else border-gray-300 @enderror" required>
                        @error('stok')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="kategori" class="block text-sm font-bold mb-2 text-gray-700">Kategori</label>
                        <select id="kategori" name="kategori" class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                 @error('kategori') border-red-500 @else border-gray-300 @enderror">
                            @php
                                $categories = ['Teknologi', 'Fiksi', 'Sains', 'Bisnis', 'Komedi', 'Romance', 'Lainnya'];
                            @endphp
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ old('kategori', $book->kategori) == $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="tahun_terbit" class="block text-sm font-bold mb-2 text-gray-700">Tahun Terbit</label>
                        <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}"
                               class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                               @error('tahun_terbit') border-red-500 @else border-gray-300 @enderror">
                        @error('tahun_terbit')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="penerbit" class="block text-sm font-bold mb-2 text-gray-700">Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}"
                               class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                               @error('penerbit') border-red-500 @else border-gray-300 @enderror">
                        @error('penerbit')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="max_hari_pinjam" class="block text-sm font-bold mb-2 text-gray-700">Max Pinjam (Hari)</label>
                        <input type="number" id="max_hari_pinjam" name="max_hari_pinjam" value="{{ old('max_hari_pinjam', $book->max_hari_pinjam) }}"
                               class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                               @error('max_hari_pinjam') border-red-500 @else border-gray-300 @enderror">
                        @error('max_hari_pinjam')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="denda_per_hari" class="block text-sm font-bold mb-2 text-gray-700">Denda per Hari (Rp)</label>
                        <input type="number" id="denda_per_hari" name="denda_per_hari" value="{{ old('denda_per_hari', $book->denda_per_hari) }}"
                               class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                               @error('denda_per_hari') border-red-500 @else border-gray-300 @enderror">
                        @error('denda_per_hari')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4 col-span-2">
                        <label class="block text-sm font-bold mb-2 text-gray-700">Ganti Cover (Opsional)</label>
                        <input type="file" name="cover" class="w-full border border-gray-300 rounded p-2 text-sm">
                        @error('cover')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror

                        @if($book->cover)
                            <p class="text-xs text-gray-500 mt-2">Cover saat ini:</p>
                            <img src="{{ asset('storage/' . $book->cover) }}" class="h-24 w-auto rounded mt-1 shadow-md object-cover">
                        @endif
                    </div>
                    
                </div>

                <div class="flex justify-end gap-2 mt-6 border-t pt-4">
                    <a href="{{ route('books.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</a>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition font-semibold">Update Buku</button>
                </div>
            </form>

        </div>
    </div>
</div>
</x-app-layout>
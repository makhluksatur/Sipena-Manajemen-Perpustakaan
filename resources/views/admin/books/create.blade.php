<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Buku Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8 border border-gray-100">
                
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        
                        <div class="mb-4 col-span-2">
                            <label for="judul" class="block text-sm font-bold mb-2 text-gray-700">Judul Buku <span class="text-red-500">*</span></label>
                            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" 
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
                                       @error('deskripsi') border-red-500 @else border-gray-300 @enderror">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="penulis" class="block text-sm font-bold mb-2 text-gray-700">Penulis <span class="text-red-500">*</span></label>
                            <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}"
                                   class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                   @error('penulis') border-red-500 @else border-gray-300 @enderror" required>
                            @error('penulis')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="penerbit" class="block text-sm font-bold mb-2 text-gray-700">Penerbit <span class="text-red-500">*</span></label>
                            <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}"
                                   class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                   @error('penerbit') border-red-500 @else border-gray-300 @enderror" required>
                            @error('penerbit')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="tahun_terbit" class="block text-sm font-bold mb-2 text-gray-700">Tahun Terbit <span class="text-red-500">*</span></label>
                            <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}"
                                   class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                   @error('tahun_terbit') border-red-500 @else border-gray-300 @enderror" required>
                            @error('tahun_terbit')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="kategori" class="block text-sm font-bold mb-2 text-gray-700">Kategori <span class="text-red-500">*</span></label>
                            <select id="kategori" name="kategori" class="w-full border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                     @error('kategori') border-red-500 @else border-gray-300 @enderror" required>
                                
                                <option value="">-- Pilih Kategori --</option> @foreach($categories ?? [] as $category)
                                    <option value="{{ $category }}" {{ old('kategori') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                                </select>
                            @error('kategori')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="stok" class="block text-sm font-bold mb-2 text-gray-700">Jumlah Stok <span class="text-red-500">*</span></label>
                            <input type="number" id="stok" name="stok" value="{{ old('stok') }}"
                                   class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                   @error('stok') border-red-500 @else border-gray-300 @enderror" required>
                            @error('stok')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4 col-span-2">
                            <label for="cover" class="block text-sm font-bold mb-2 text-gray-700">Cover Buku (Gambar)</label>
                            <input type="file" id="cover" name="cover" class="w-full border border-gray-300 rounded p-2 text-sm text-gray-700">
                            @error('cover')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="max_hari_pinjam" class="block text-sm font-bold mb-2 text-gray-700">Max Pinjam (Hari)</label>
                            <input type="number" id="max_hari_pinjam" name="max_hari_pinjam" value="{{ old('max_hari_pinjam', 7) }}"
                                   class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                   @error('max_hari_pinjam') border-red-500 @else border-gray-300 @enderror">
                            @error('max_hari_pinjam')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="denda_per_hari" class="block text-sm font-bold mb-2 text-gray-700">Denda per Hari (Rp)</label>
                            <input type="number" id="denda_per_hari" name="denda_per_hari" value="{{ old('denda_per_hari', 1000) }}"
                                   class="w-full rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 
                                   @error('denda_per_hari') border-red-500 @else border-gray-300 @enderror">
                            @error('denda_per_hari')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6 border-t pt-4">
                        <a href="{{ route('books.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">Simpan Buku</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
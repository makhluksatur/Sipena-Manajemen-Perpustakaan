<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Buku') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl p-6 border border-gray-200">
                
                <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-xl mb-4 inline-block hover:bg-blue-700 font-bold transition flex items-center gap-2 w-auto shadow-md">
                    <i class="fa-solid fa-plus text-sm"></i> Tambah Buku Baru
                </a>

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-4 border border-green-300 font-medium flex items-center gap-2">
                        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto border border-gray-200 rounded-xl shadow-md">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-700 uppercase font-bold text-xs">
                                <th class="p-4 border-b border-gray-200">Judul</th>
                                <th class="p-4 border-b border-gray-200">Penulis</th>
                                <th class="p-4 border-b border-gray-200">Kategori</th>
                                <th class="p-4 border-b border-gray-200 text-center">Stok</th>
                                <th class="p-4 border-b border-gray-200">Aturan (Hari/Denda)</th>
                                <th class="p-4 border-b border-gray-200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($books as $book)
                            <tr class="bg-white hover:bg-gray-50 transition text-gray-800">
                                <td class="p-4 font-medium">{{ $book->judul }}</td>
                                <td class="p-4 text-gray-600">{{ $book->penulis }}</td>
                                <td class="p-4 text-gray-600">{{ $book->kategori }}</td>
                                <td class="p-4 text-center">
                                    @if($book->stok > 5)
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">{{ $book->stok }}</span>
                                    @elseif($book->stok > 0)
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">{{ $book->stok }}</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">Habis</span>
                                    @endif
                                </td>
                                <td class="p-4 text-gray-600 text-sm">
                                    Max: <span class="font-semibold text-gray-900">{{ $book->max_hari_pinjam }} hari</span><br>
                                    Rp <span class="font-semibold text-red-600">{{ number_format($book->denda_per_hari, 0, ',', '.') }}/hari</span>
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <a href="{{ route('books.edit', $book->id) }}" class="text-blue-600 hover:text-blue-800 font-medium transition">Edit</a>
                                    
                                    <span class="text-gray-400 mx-1">|</span>
                                    
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus buku ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium transition">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('books.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block hover:bg-blue-700">+ Tambah Buku</a>

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
                @endif

                <table class="w-full text-left border-collapse mt-4">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <th class="p-3 border">Judul</th>
                            <th class="p-3 border">Penulis</th>
                            <th class="p-3 border">Kategori</th>
                            <th class="p-3 border">Stok</th>
                            <th class="p-3 border">Aturan (Hari/Denda)</th>
                            <th class="p-3 border">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($books as $book)
                        <tr class="border-b dark:border-gray-600 text-gray-900 dark:text-gray-100">
                            <td class="p-3">{{ $book->judul }}</td>
                            <td class="p-3">{{ $book->penulis }}</td>
                            <td class="p-3">{{ $book->kategori }}</td>
                            <td class="p-3">{{ $book->stok }}</td>
                            <td class="p-3 text-sm">
                                Max: {{ $book->max_hari_pinjam }} hari<br>
                                Rp {{ number_format($book->denda_per_hari, 0, ',', '.') }}/hari
                            </td>
                            <td class="p-3">
                                <a href="{{ route('books.edit', $book->id) }}" class="text-yellow-600 hover:underline">Edit</a> |
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus buku ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
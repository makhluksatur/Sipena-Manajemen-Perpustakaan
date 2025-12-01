<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function catalog(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%")
                  ->orWhere('tahun_terbit', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('tahun')) {
            $bukuQuery->whereYear('tahun_terbit', $request->input('tahun'));
        }

        if ($request->filled('sort')) {
            if ($request->sort == 'terbaru') $query->orderBy('created_at', 'desc');
            elseif ($request->sort == 'rating_tertinggi') $query->orderBy('average_rating', 'desc');
            elseif ($request->sort == 'tahun_terbaru') $query->orderBy('tahun_terbit', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $books = $query->paginate(12)->withQueryString();
        
        // Data Sidebar untuk Mahasiswa Login
        $activeLoans = collect();
        $totalFine = 0;
        $myNotifications = collect();

        if (Auth::check() && Auth::user()->role === 'mahasiswa') {
            $user = Auth::user();
            $activeLoans = Loan::where('user_id', $user->id)->where('status', 'dipinjam')->with('book')->get();
            $totalFine = $activeLoans->where('status_denda', 'belum_lunas')->sum('denda');
            $myNotifications = Notification::where('user_id', $user->id)->latest()->take(5)->get();
        }

        return view('welcome', compact('books', 'activeLoans', 'totalFine', 'myNotifications'));
    }

    public function show($id)
    {
        $book = Book::with('reviews.user')->findOrFail($id);
        $relatedBooks = Book::where('kategori', $book->kategori)
                            ->where('id', '!=', $id)
                            ->take(4)
                            ->get();

        return view('katalog.show', compact('book', 'relatedBooks'));
    }

    public function index() {
        $books = Book::all();
        return view('admin.books.index', compact('books'));
    }

    public function create() {
        return view('admin.books.create');
    }

    public function store(Request $request) {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable|string', 
            'penerbit' => 'nullable|string|max:255',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
            $data['cover'] = $path;
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book) {
        return view('admin.books.edit', compact('book'));
    }


   public function update(Request $request, Book $book) {
        $request->validate([
            'judul' => 'required',
            'stok' => 'required|numeric',
            'stok' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string', 
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|numeric|min:1900',
            'kategori' => 'nullable|string|max:255',
            'max_hari_pinjam' => 'nullable|numeric|min:1',
            'denda_per_hari' => 'nullable|numeric|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Data buku diperbarui!');
    }

    public function destroy(Book $book) {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku dihapus!');
    }

    public function reserve(Request $request, Book $book)
    {
        if ($book->stok > 0) {
            return back()->with('error', 'Stok masih ada, silakan langsung pinjam!');
        }

        \Illuminate\Support\Facades\DB::table('reservations')->insert([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \App\Models\Notification::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'message' => 'Anda berhasil reservasi buku: ' . $book->judul . '. Kami akan kabari jika stok tersedia.',
            'type'    => 'info'
        ]);
    }

    public function storeReview(Request $request, Book $book)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        \Log::info('Review data:', [
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        \App\Models\Review::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'rating'  => $request->rating,
            'comment' => $request->comment,
        ]);

        $newReview = \App\Models\Review::where('book_id', $book->id)
                                    ->where('user_id', Auth::id())
                                    ->first();
        \Log::info('Review saved:', $newReview ? $newReview->toArray() : ['error' => 'Not found']);

        $avg = \App\Models\Review::where('book_id', $book->id)->avg('rating');
        $book->update(['average_rating' => $avg]);

        return back()->with('success', 'Ulasan berhasil dikirim!');
    }
}
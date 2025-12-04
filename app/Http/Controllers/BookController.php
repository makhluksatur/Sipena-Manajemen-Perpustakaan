<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Notification;
use App\Models\Review; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; 

class BookController extends Controller
{
    public function catalog(Request $request)
    {
        $categories = DB::table('books')->select('kategori')->distinct()->pluck('kategori')->filter()->toArray();

        $query = Book::query();
        
        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;
            return $q->where(function($subQuery) use ($search) {
                $subQuery->where('judul', 'like', "%{$search}%")
                         ->orWhere('penulis', 'like', "%{$search}%")
                         ->orWhere('kategori', 'like', "%{$search}%")
                         ->orWhere('tahun_terbit', 'like', "%{$search}%");
                         
            });
        });

        $query->when($request->filled('category'), function ($q) use ($request) {
            return $q->where('kategori', $request->category); 
        });

        $query->when($request->filled('year'), function ($q) use ($request) {
            return $q->where('tahun_terbit', $request->year); 
        });

        $query->when($request->filled('rating'), function ($q) use ($request) {
            return $q->where('average_rating', '>=', $request->rating);
        });

        // 6. Penanganan Sorting
        if ($request->filled('sort')) {
            if ($request->sort == 'terbaru') {
                $query->orderBy('created_at', 'desc');
            } elseif ($request->sort == 'rating_tertinggi') {
                $query->orderBy('average_rating', 'desc');
            } elseif ($request->sort == 'tahun_terbaru') {
                $query->orderBy('tahun_terbit', 'desc');
            } else {
                 $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $books = $query->paginate(12)->withQueryString();
        
        $activeLoans = collect();
        $totalFine = 0;
        $myNotifications = collect();

        if (Auth::check() && Auth::user()->role === 'mahasiswa') {
            $user = Auth::user();
            $activeLoans = \App\Models\Loan::where('user_id', $user->id)
                                         ->where('status', 'dipinjam')
                                         ->with('book')
                                         ->get();
                                         
            $totalFine = $activeLoans->where('status_denda', 'belum_lunas')->sum('denda');
            $myNotifications = \App\Models\Notification::where('user_id', $user->id)->latest()->take(5)->get();
        }

        return view('welcome', compact('books', 'activeLoans', 'totalFine', 'myNotifications', 'categories'));
    }

    public function show($id)
    {
        $book = Book::with('reviews.user')->findOrFail($id);
        
        $relatedBooks = Book::where('kategori', $book->categories)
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
        $categories = DB::table('books')->select('kategori')->distinct()->pluck('kategori')->filter()->toArray();
        
        if (empty($categories)) {
            $defaultCategories = ['Fiksi Ilmiah', 'Sejarah', 'Teknologi', 'Bisnis', 'Pendidikan', 'Seni', 'Biografi'];
            $categories = $defaultCategories;
        }

        return view('admin.books.create', compact('categories')); 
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
        $categories = DB::table('books')->select('kategori')->distinct()->pluck('kategori')->filter()->toArray();
        return view('admin.books.edit', compact('book', 'categories'));
    }


    public function update(Request $request, Book $book) {
        $request->validate([
            'judul' => 'required',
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
        $userId = Auth::id();

        if ($book->stok > 0) {
            Notification::create([
                'user_id' => $userId,
                'message' => 'Reservasi gagal: Stok buku ' . $book->judul . ' masih ada. Silakan langsung pinjam!',
                'type' => 'warning' 
            ]);
            return back()->with('error', 'Stok masih ada, silakan langsung pinjam!');
        }

        $existingReservation = DB::table('reservations')
                                 ->where('user_id', $userId)
                                 ->where('book_id', $book->id)
                                 ->where('status', 'aktif')
                                 ->exists();

        if ($existingReservation) {
            Notification::create([
                'user_id' => $userId,
                'message' => 'Reservasi gagal: Anda sudah memiliki reservasi aktif untuk buku ' . $book->judul . '.',
                'type' => 'warning' 
            ]);
            return back()->with('error', 'Anda sudah memiliki reservasi aktif untuk buku ini.');
        }

        DB::table('reservations')->insert([
            'user_id' => $userId,
            'book_id' => $book->id,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Notification::create([
            'user_id' => $userId,
            'message' => 'Anda berhasil reservasi buku: **' . $book->judul . '**.',
            'type' => 'info'
        ]);
        
        return back()->with('success', 'Reservasi buku berhasil dibuat! Cek notifikasi Anda secara berkala.');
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

        Review::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'rating'  => $request->rating,
            'comment' => $request->comment,
        ]);

        $newReview = Review::where('book_id', $book->id)
                           ->where('user_id', Auth::id())
                           ->first();
        \Log::info('Review saved:', $newReview ? $newReview->toArray() : ['error' => 'Not found']);

        $avg = Review::where('book_id', $book->id)->avg('rating');
        $book->update(['average_rating' => $avg]);

        return back()->with('success', 'Ulasan berhasil dikirim!');
    }
}
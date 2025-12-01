<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $totalLoans = Loan::where('status', 'dipinjam')->count();
        $totalBooks = Book::count();
        $lateLoans = Loan::where('status', 'dipinjam')
                        ->where('tgl_jatuh_tempo', '<', Carbon::now())
                        ->count();
        $lowStock = Book::where('stok', '<', 5)->count();

        $lowStockBooks = Book::where('stok', '<', 5)
                                ->orderBy('stok', 'asc')
                                ->take(5)
                                ->get();
        
        $latestLoans = Loan::with(['user', 'book'])
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        return view('pegawai.dashboard-main', compact(
            'totalLoans', 'totalBooks', 'lateLoans', 'lowStock', 'lowStockBooks', 'latestLoans'
        ));
    }

    public function activeLoans()
    {
        $query = Loan::with(['user', 'book'])
                     ->where('status', 'dipinjam')
                     ->orderBy('tgl_pinjam', 'desc');

        $loans = $query->paginate(15);

        $pageTitle = 'Daftar Pinjaman Aktif';
        $enableFilter = false;

        return view('pegawai.loans.index', compact('loans', 'pageTitle', 'enableFilter'));
    }

    public function transactionReport(Request $request)
    {
        $query = Loan::with(['user', 'book']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tgl_pinjam', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->orderBy('created_at', 'desc')->paginate(15);
        $loans->appends($request->all());

        $pageTitle = 'Laporan Transaksi & Denda';
        $enableFilter = true; 

        return view('pegawai.loans.index', compact('loans', 'pageTitle', 'enableFilter'));
    }

    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();
        $students = User::where('role', 'mahasiswa')->get();
        return view('pegawai.loans.create', compact('books', 'students'));
    }

    public function storeByPegawai(Request $request)
    {
        return $this->store($request);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'tgl_pinjam' => 'required|date',
        ]);

        $userId = Auth::user()->role == 'mahasiswa' ? Auth::id() : $request->user_id;

        $hasUnpaidFine = Loan::where('user_id', $userId)
                             ->where('status_denda', 'belum_lunas')
                             ->exists();

        if ($hasUnpaidFine) {
            return back()->with('error', 'Peminjaman Ditolak! Anda memiliki denda yang belum lunas. Harap hubungi petugas.');
        }

        $hasOverdueItem = Loan::where('user_id', $userId)
                              ->where('status', 'dipinjam')
                              ->whereDate('tgl_jatuh_tempo', '<', Carbon::now()) 
                              ->exists();

        if ($hasOverdueItem) {
            return back()->with('error', 'Peminjaman Ditolak! Anda memiliki buku yang sedang terlambat. Harap kembalikan buku tersebut dahulu.');
        }

        $currentLoans = Loan::where('user_id', $userId)
                            ->where('status', 'dipinjam')
                            ->count();
        
        if ($currentLoans >= 3) {
            return back()->with('error', 'Peminjaman Ditolak! Anda sudah meminjam 3 buku (Batas Maksimal). Kembalikan satu buku terlebih dahulu.');
        }

        $book = Book::find($request->book_id);
        if ($book->stok < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        DB::transaction(function () use ($request, $book, $userId) {
            $dueDate = date('Y-m-d', strtotime($request->tgl_pinjam . ' + ' . ($book->max_hari_pinjam ?? 7) . ' days'));
            
            Loan::create([
                'user_id' => $userId,
                'book_id' => $request->book_id,
                'tgl_pinjam' => $request->tgl_pinjam,
                'tgl_jatuh_tempo' => $dueDate,
                'status' => 'dipinjam',
                'denda' => 0,
                'status_denda' => 'lunas', 
                'renewal_count' => 0
            ]);
            $book->decrement('stok');
        });

        if (Auth::user()->role == 'pegawai' || Auth::user()->role == 'admin') {
            return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat!');
        }
        
        return redirect()->route('dashboard')->with('success', 'Buku berhasil dipinjam! Silakan ambil di perpustakaan.');
    }

    public function update(Request $request, Loan $loan)
    {
        $returnDate = \Carbon\Carbon::now()->startOfDay(); 
        
        $dueDate = $loan->tgl_jatuh_tempo->startOfDay();

        $denda = 0;
        $statusDenda = 'lunas';

        if ($returnDate->gt($dueDate)) {
            $daysLate = $returnDate->diffInDays($dueDate); 
            
            $tarif = $loan->book->denda_per_hari ?? 1000;
            $denda = $daysLate * $tarif;
        }

        $loan->update([
            'status' => 'kembali',
            'tgl_kembali' => $returnDate, 
            'denda' => $denda,
            'status_denda' => $statusDenda,
        ]);

        $loan->book->increment('stok');

        return redirect()->route('loans.index')->with('success', 'Buku dikembalikan. Denda: Rp ' . number_format($denda));
    }

    public function renew(Loan $loan)
    {
        if (\Carbon\Carbon::now()->gt($loan->tgl_jatuh_tempo)) {
            return back()->with('error', 'Gagal! Buku sudah terlambat, tidak bisa diperpanjang.');
        }

        if ($loan->renewal_count >= 2) {
            return back()->with('error', 'Gagal! Buku ini sudah diperpanjang 2 kali (Batas Maksimum).');
        }

        $loan->update([
            'tgl_jatuh_tempo' => \Carbon\Carbon::parse($loan->tgl_jatuh_tempo)->addDays(3), // Tambah 3 hari
            'renewal_count'   => $loan->renewal_count + 1, // Tambah counter
        ]);

        return back()->with('success', 'Berhasil diperpanjang! (Perpanjangan ke-' . ($loan->renewal_count) . ' dari 2)');
    }
}
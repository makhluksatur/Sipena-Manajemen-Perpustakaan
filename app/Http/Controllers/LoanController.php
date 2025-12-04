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
    /**
     * Tampilkan DASHBOARD STATISTIK Petugas (Route: pegawai.dashboard)
     */
    public function index()
    {
        // 1. Ambil Data Statistik Kunci
        $totalLoans = Loan::where('status', 'dipinjam')->count();
        $totalBooks = Book::count();
        $lateLoans = Loan::where('status', 'dipinjam')
                        ->where('tgl_jatuh_tempo', '<', Carbon::now())
                        ->count();
        $lowStock = Book::where('stok', '<', 5)->count();

        // 2. Daftar Buku Stok Rendah
        $lowStockBooks = Book::where('stok', '<', 5)
                            ->orderBy('stok', 'asc')
                            ->take(5)
                            ->get();
        
        // 3. Daftar Transaksi Terbaru
        $latestLoans = Loan::with(['user', 'book'])
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        return view('pegawai.dashboard-main', compact(
            'totalLoans', 'totalBooks', 'lateLoans', 'lowStock', 'lowStockBooks', 'latestLoans'
        ));
    }

    /**
     * FITUR 1: DAFTAR PINJAMAN AKTIF (Untuk Kartu Kuning di Dashboard)
     * Hanya menampilkan yang statusnya 'dipinjam'.
     */
    public function activeLoans()
    {
        // Query hanya yang statusnya 'dipinjam'
        $query = Loan::with(['user', 'book'])
                     ->where('status', 'dipinjam')
                     ->orderBy('tgl_pinjam', 'desc');

        $loans = $query->paginate(15);

        // Kirim variabel tambahan untuk mengatur tampilan view
        $pageTitle = 'Daftar Pinjaman Aktif';
        $enableFilter = false; 

        return view('pegawai.loans.index', compact('loans', 'pageTitle', 'enableFilter'));
    }

    /**
     * FITUR 2: LAPORAN TRANSAKSI (Untuk Menu Laporan)
     * Menampilkan semua status, dengan filter tanggal dan status.
     */
    public function transactionReport(Request $request)
    {
        $query = Loan::with(['user', 'book']);

        // 1. Filter Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tgl_pinjam', [$request->start_date, $request->end_date]);
        }

        // 2. Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Urutkan dan paginasi
        $loans = $query->orderBy('created_at', 'desc')->paginate(15);
        $loans->appends($request->all());

        // Variabel tampilan
        $pageTitle = 'Laporan Transaksi & Sirkulasi';
        $enableFilter = true; 

        return view('pegawai.loans.index', compact('loans', 'pageTitle', 'enableFilter'));
    }

    // Tampilkan Form Peminjaman
    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();
        $students = User::where('role', 'mahasiswa')->get();
        return view('pegawai.loans.create', compact('books', 'students'));
    }

    // PROSES MENCATAT PEMINJAMAN OLEH PEGAWAI
    public function storeByPegawai(Request $request)
    {
        // Gunakan store() tapi tambahkan variabel penanda agar tahu redirectnya ke mana
        return $this->store($request, 'pegawai');
    }

    // PROSES MENCATAT PEMINJAMAN (CORE LOGIC)
    public function store(Request $request, $initiator = 'mahasiswa')
    {
        $request->validate([
            // Validasi input standar
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'tgl_pinjam' => 'required|date',
        ]);

        // Tentukan User ID
        $userId = Auth::user()->role == 'mahasiswa' ? Auth::id() : $request->user_id;

        // --- VALIDASI 1: CEK DENDA TERTUNGGAK (HISTORIS) ---
        $hasUnpaidFine = Loan::where('user_id', $userId)
                            ->where('status_denda', 'belum_lunas')
                            ->exists();

        if ($hasUnpaidFine) {
            return back()->with('error', 'Peminjaman Ditolak! Anda memiliki denda yang belum lunas. Harap hubungi petugas.');
        }

        // --- VALIDASI 2: CEK BUKU YANG SEDANG TELAT (AKTIF) ---
        $hasOverdueItem = Loan::where('user_id', $userId)
                            ->where('status', 'dipinjam')
                            ->whereDate('tgl_jatuh_tempo', '<', Carbon::now())
                            ->exists();

        if ($hasOverdueItem) {
            return back()->with('error', 'Peminjaman Ditolak! Anda memiliki buku yang sedang terlambat. Harap kembalikan buku tersebut dahulu.');
        }

        // --- VALIDASI 3: CEK BATAS MAKSIMAL PINJAM (MAKS 3 BUKU) ---
        $currentLoans = Loan::where('user_id', $userId)
                            ->where('status', 'dipinjam')
                            ->count();
        
        if ($currentLoans >= 3) {
            return back()->with('error', 'Peminjaman Ditolak! Anda sudah meminjam 3 buku (Batas Maksimal). Kembalikan satu buku terlebih dahulu.');
        }

        // --- VALIDASI 4: CEK STOK BUKU ---
        $book = Book::find($request->book_id);
        if ($book->stok < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        // Hitung Jatuh Tempo (Default 7 hari)
        $dueDate = date('Y-m-d', strtotime($request->tgl_pinjam . ' + ' . ($book->max_hari_pinjam ?? 7) . ' days'));

        // --- JIKA LOLOS SEMUA VALIDASI, BARU SIMPAN ---
        DB::transaction(function () use ($request, $book, $userId, $dueDate) {
            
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

            // Kurangi Stok Buku
            $book->decrement('stok');
        });
        
        $formattedDueDate = Carbon::parse($dueDate)->format('d M Y');

        // Buat Notifikasi
        Notification::create([
            'user_id' => $userId,
            'message' => 'Peminjaman berhasil! Buku ' . $book->judul . ' jatuh tempo pada ' . $formattedDueDate . '.',
            'type' => 'success'
        ]);

        // Redirect Pintar
        if ($initiator === 'pegawai') {
            return redirect()->route('loans.active')->with('success', 'Peminjaman berhasil dicatat!');
        }
        
        return redirect()->route('dashboard')->with('success', 'Buku berhasil dipinjam! Silakan ambil di perpustakaan.');
    }

    // PROSES PENGEMBALIAN BUKU (Denda Dinamis per Buku)
    public function update(Request $request, Loan $loan)
    {
        // 1. Tentukan Tanggal Pengembalian = HARI INI
        $returnDate = Carbon::today(); 
        
        // 2. Ambil Tanggal Jatuh Tempo
        $dueDate = Carbon::parse($loan->tgl_jatuh_tempo)->startOfDay(); 

        // 3. Logika Denda
        $denda = 0;
        $statusDenda = 'lunas';

        // RUMUS: Jika Tanggal Kembali (Hari Ini) LEBIH BESAR DARI Jatuh Tempo
        if ($returnDate->greaterThan($dueDate)) {
            // Hitung selisih: Hari Ini - Jatuh Tempo = Jumlah Hari Terlambat
            $daysLate = $returnDate->diffInDays($dueDate); 
            
            $tarif = $loan->book->denda_per_hari ?? 1000;
            $denda = $daysLate * $tarif;
            $statusDenda = 'belum_lunas'; // Tetapkan status denda jika ada denda
        }

        // 4. Update Database
        $loan->update([
            'status' => 'kembali',
            'tgl_kembali' => $returnDate,
            'denda' => $denda,
            'status_denda' => $statusDenda,
        ]);

        // Kembalikan Stok Buku
        $loan->book->increment('stok');

        if ($denda > 0) {
            // Notifikasi Denda (karena terlambat)
            Notification::create([
                'user_id' => $loan->user_id,
                'message' => 'Buku ' . $loan->book->judul . ' dikembalikan terlambat. Denda dikenakan: Rp ' . number_format($denda, 0, ',', '.') . '** (Status: Belum Lunas).',
                'type' => 'danger'
            ]);
            return redirect()->route('loans.index')->with('warning', 'Buku dikembalikan. Denda sebesar **Rp ' . number_format($denda) . '** dicatat.');
        } else {
            // Notifikasi Pengembalian (tepat waktu/tanpa denda)
             Notification::create([
                'user_id' => $loan->user_id,
                'message' => 'Pengembalian buku ' . $loan->book->judul . ' berhasil dicatat. Terima kasih.',
                'type' => 'success'
            ]);
            return redirect()->route('loans.index')->with('success', 'Buku dikembalikan tanpa denda.');
        }
    }

    // FITUR PERPANJANG BUKU
    public function renew(Loan $loan)
    {
        $userId = $loan->user_id;

        // 1. Cek Apakah Sudah Terlambat?
        if (\Carbon\Carbon::now()->gt($loan->tgl_jatuh_tempo)) {
            Notification::create([
                'user_id' => $userId,
                'message' => 'Gagal memperpanjang buku ' . $loan->book->judul . '. Waktu pengembalian sudah lewat dan harus segera dikembalikan.',
                'type' => 'danger'
            ]);
            return back()->with('error', 'Gagal! Buku sudah terlambat, tidak bisa diperpanjang.');
        }

        // 2. Cek Batas Maksimal Perpanjangan (Maks 2x)
        if ($loan->renewal_count >= 2) {
            Notification::create([
                'user_id' => $userId,
                'message' => 'Gagal memperpanjang buku ' . $loan->book->judul . '. Sudah mencapai batas maksimum perpanjangan (2x).',
                'type' => 'warning'
            ]);
            return back()->with('error', 'Gagal! Buku ini sudah diperpanjang 2 kali (Batas Maksimum).');
        }

        // 3. Proses Perpanjangan (JIKA LOLOS SEMUA VALIDASI)
        $newDueDate = \Carbon\Carbon::parse($loan->tgl_jatuh_tempo)->addDays(3);
        
        $loan->update([
            'tgl_jatuh_tempo' => $newDueDate,
            'renewal_count' => $loan->renewal_count + 1,
        ]);

        // Notifikasi Perpanjangan Berhasil
        Notification::create([
            'user_id' => $userId,
            'message' => 'Perpanjangan buku ' . $loan->book->judul . ' berhasil! Jatuh tempo baru: ' . $newDueDate->format('d M Y') . ' (Perpanjangan ke-' . $loan->renewal_count . ').',
            'type' => 'info'
        ]);

        return back()->with('success', 'Berhasil diperpanjang! (Perpanjangan ke-' . ($loan->renewal_count) . ' dari 2)');
    }
}
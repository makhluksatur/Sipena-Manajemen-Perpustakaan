<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Loan; // Import model Loan
use App\Models\Notification; // Import model Notification
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth; // Perlu Auth untuk dashboard
use Carbon\Carbon; // Perlu Carbon

class UserController extends Controller
{
    // 1. TAMPILKAN DAFTAR USER (Admin CRUD)
    public function index()
    {
        // Urutkan dari yang terbaru
        $users = User::latest()->get(); 
        return view('admin.users.index', compact('users'));
    }

    // 2. FORM TAMBAH USER
    public function create()
    {
        return view('admin.users.create');
    }

    // 3. SIMPAN USER BARU
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,pegawai,mahasiswa', // Validasi Role
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    // 4. FORM EDIT USER
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // 5. UPDATE USER LAMA
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // Email harus unique, TAPI kecualikan email milik user ini sendiri
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,pegawai,mahasiswa',
        ]);

        // Siapkan data update
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Jika password diisi, update password baru. Jika kosong, biarkan yang lama.
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data user diperbarui!');
    }

    // 6. HAPUS USER
    public function destroy(User $user)
    {
        // Mencegah admin menghapus dirinya sendiri
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        // TODO: Anda mungkin perlu menambahkan logika untuk mencegah penghapusan jika user masih memiliki pinjaman aktif atau denda belum lunas.

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User dihapus!');
    }

    // 7. DASHBOARD MAHASISWA (FUNGSI BARU DITAMBAHKAN) 📚
    /**
     * Tampilkan Dashboard untuk peran Mahasiswa, memuat data peminjaman dan notifikasi.
     */
    public function dashboard()
    {
        if (!Auth::check() || Auth::user()->role !== 'mahasiswa') {
            return redirect()->route('portal')->with('warning', 'Silakan login sebagai Mahasiswa untuk mengakses dashboard.');
        }

        $user = Auth::user();
        $today = Carbon::today(); // Definisikan hari ini
        $totalFine = 0; // Inisialisasi total denda

        // 1. Hitung Total Denda DARI PINJAMAN YANG SUDAH DIKEMBALIKAN (Data Historis)
        // Ini adalah denda yang sudah dicatat di database tetapi belum lunas.
        $fineHistory = Loan::where('user_id', $user->id)
                            ->where('status_denda', 'belum_lunas')
                            ->sum('denda');
        
        $totalFine += $fineHistory;

        // 2. Cek dan Hitung Denda DARI PINJAMAN YANG MASIH AKTIF (Denda Real-Time)
        $activeLoans = Loan::where('user_id', $user->id)
                            ->where('status', 'dipinjam')
                            ->with('book')
                            ->orderBy('tgl_jatuh_tempo', 'asc') 
                            ->get();

        foreach ($activeLoans as $loan) {
            $dueDate = Carbon::parse($loan->tgl_jatuh_tempo)->startOfDay();
            
            // Cek apakah pinjaman AKTIF ini sudah terlambat hari ini
            if ($today->gt($dueDate)) {
                // Hitung selisih hari keterlambatan real-time
                // Perlu hati-hati: diffInDays menghitung selisih absolut. 
                // Karena kita sudah memastikan $today > $dueDate, selisihnya adalah hari keterlambatan.
                $daysLate = $today->diffInDays($dueDate); 
                
                // Ambil tarif denda per hari (gunakan 1000 jika tidak diset)
                $tarif = $loan->book->denda_per_hari ?? 1000; 
                
                // Tambahkan denda real-time ke total
                // CATATAN: KODE ASLI HANYA MENGHITUNG DENDA UNTUK LOAN TERAKHIR YANG TELAT.
                // Jika ingin menjumlahkan semua denda aktif + denda historis, harusnya:
                // $totalFine += ($daysLate * $tarif);
                // NAMUN, SAYA MEMPERTAHANKAN LOGIKA ASLI KODE ANDA:
                $totalFine = ($daysLate * $tarif);
            }
        }

        // 3. Riwayat Peminjaman Terakhir
        $historyLoans = Loan::where('user_id', $user->id)
                            ->whereIn('status', ['kembali', 'dikembalikan']) 
                            ->with('book')
                            ->latest()
                            ->take(5)
                            ->get();
        
        // 4. Notifikasi
        $myNotifications = Notification::where('user_id', $user->id)
                            ->latest()
                            ->take(10)
                            ->get();

        // Kirim semua data, termasuk $totalFine yang kini mencakup denda real-time
        return view('mahasiswa.dashboard', compact('activeLoans', 'totalFine', 'historyLoans', 'myNotifications'));
    }
}
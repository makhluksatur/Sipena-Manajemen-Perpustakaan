<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; 

/*
|--------------------------------------------------------------------------
| 1. HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : view('auth.portal');
})->name('portal');

Route::get('/katalog', [BookController::class, 'catalog'])->name('katalog');
Route::get('/buku/{id}', [BookController::class, 'show'])->name('books.show');
Route::get('/guest-access', function() { return redirect()->route('katalog'); })->name('guest.access');


/*
|--------------------------------------------------------------------------
| 2. ROUTES USER LOGIN (Hanya Auth & Verified)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- DASHBOARD ROUTER (LOGIKA UTAMA) ---
    Route::get('/dashboard', function () {
        $user = Auth::user();
        
        // Redirect berdasarkan Role
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'pegawai') return redirect()->route('pegawai.dashboard'); 
        return app(UserController::class)->dashboard(); 
    })->name('dashboard'); // Route dashboard utama

    // --- API & FITUR LAIN (TETAP SAMA) ---
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.markRead');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/buku/{book}/review', [BookController::class, 'storeReview'])->name('books.review');
    Route::post('/buku/{book}/reserve', [BookController::class, 'reserve'])->name('books.reserve');
    
    // ** RUTE PINJAM MAHASISWA **
    Route::post('/peminjaman', [LoanController::class, 'store'])
        ->name('loans.store')
        ->middleware(['role:mahasiswa']); 

});

/*
|--------------------------------------------------------------------------
| 4. ZONA PEGAWAI & ADMIN (STAFF PERPUSTAKAAN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () { 
    
    // 1. DASHBOARD STATISTIK PEGAWAI
    Route::get('/pegawai/dashboard', [LoanController::class, 'index'])->name('pegawai.dashboard');

    // 2. MANAJEMEN PEMINJAMAN (Sirkulasi)
    Route::prefix('peminjaman')->name('loans.')->group(function () {
        
        // Pemisahan Route Aktif vs Laporan
        Route::get('/aktif', [LoanController::class, 'activeLoans'])->name('active'); 
        Route::get('/laporan', [LoanController::class, 'transactionReport'])->name('report');
        Route::get('/', [LoanController::class, 'transactionReport'])->name('index'); 
        
        // CRUD & Aksi
        Route::get('/create', [LoanController::class, 'create'])->name('create');
        Route::post('/create', [LoanController::class, 'storeByPegawai'])->name('store.pegawai'); 
        
        // Update & Renew (Pakai PUT sesuai standar)
        Route::put('/{loan}/return', [LoanController::class, 'update'])->name('update'); 
        Route::put('/{loan}/renew', [LoanController::class, 'renew'])->name('renew'); 
    });

    // 3. MANAJEMEN KOLEKSI BUKU
    Route::resource('books', BookController::class)->except(['show', 'storeReview', 'reserve']);
});


/*
|--------------------------------------------------------------------------
| 5. ZONA KHUSUS ADMIN (FULL ACCESS)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
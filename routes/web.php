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

Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : view('auth.portal');
})->name('portal');

Route::get('/katalog', [BookController::class, 'catalog'])->name('katalog');
Route::get('/buku/{id}', [BookController::class, 'show'])->name('books.show');
Route::get('/guest-access', function() { return redirect()->route('katalog'); })->name('guest.access');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'pegawai') return redirect()->route('pegawai.dashboard'); 
        
        $activeLoans = \App\Models\Loan::where('user_id', $user->id)
                                       ->where('status', 'dipinjam')
                                       ->with('book')
                                       ->get();

        $runningFines = 0;
        foreach ($activeLoans as $loan) {
            if (Carbon::now()->gt($loan->tgl_jatuh_tempo)) {
                $tarif = $loan->book->denda_per_hari ?? 1000;
                
                $daysLate = intval($loan->tgl_jatuh_tempo->startOfDay()->diffInDays(Carbon::now()->startOfDay()));
                
                $runningFines += ($daysLate * $tarif);
            }
        }

        $unpaidFines = \App\Models\Loan::where('user_id', $user->id)
                                       ->where('status_denda', 'belum_lunas')
                                       ->sum('denda');

        $totalFine = $runningFines + $unpaidFines;

        $historyLoans = \App\Models\Loan::where('user_id', $user->id)
                                        ->where('status', 'kembali')
                                        ->with('book')
                                        ->orderBy('updated_at', 'desc')
                                        ->take(5)
                                        ->get();
                                        
        $myNotifications = \App\Models\Notification::where('user_id', $user->id)
                                                   ->latest()
                                                   ->take(10)
                                                   ->get();
        
        return view('mahasiswa.dashboard', compact('activeLoans', 'historyLoans', 'totalFine', 'myNotifications'));
    })->name('dashboard');

    Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.markRead');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/buku/{book}/review', [BookController::class, 'storeReview'])->name('books.review');
    Route::post('/buku/{book}/reserve', [BookController::class, 'reserve'])->name('books.reserve');
    
    Route::post('/peminjaman', [LoanController::class, 'store'])
        ->name('loans.store')
        ->middleware(['role:mahasiswa']); 

});

Route::middleware(['auth'])->group(function () { 
    Route::get('/pegawai/dashboard', [LoanController::class, 'index'])->name('pegawai.dashboard');

    Route::prefix('peminjaman')->name('loans.')->group(function () {
        Route::get('/aktif', [LoanController::class, 'activeLoans'])->name('active'); 
        Route::get('/laporan', [LoanController::class, 'transactionReport'])->name('report');
        Route::get('/', [LoanController::class, 'transactionReport'])->name('index'); 
        
        Route::get('/create', [LoanController::class, 'create'])->name('create');
        Route::post('/create', [LoanController::class, 'storeByPegawai'])->name('store.pegawai'); 
        
        Route::put('/{loan}/return', [LoanController::class, 'update'])->name('update'); 
        Route::put('/{loan}/renew', [LoanController::class, 'renew'])->name('renew'); 
    });

    Route::resource('books', BookController::class)->except(['show', 'storeReview', 'reserve']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
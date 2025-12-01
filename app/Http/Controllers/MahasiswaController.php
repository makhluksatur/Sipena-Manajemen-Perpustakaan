<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Loan;
use App\Models\Book;
use App\Models\Notification;
use Carbon\Carbon;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $activeLoans = Loan::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->get();

        $historyLoans = Loan::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'kembali')
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        $totalFine = Loan::where('user_id', $user->id)
            ->where('status_denda', 'belum_lunas')
            ->sum('denda');

        $myNotifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('mahasiswa.dashboard', compact(
            'activeLoans',
            'historyLoans',
            'totalFine',
            'myNotifications'
        ));
    }

    public function renew($loanId)
    {
        $user = Auth::user();
        $loan = Loan::where('id', $loanId)
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->firstOrFail();

        if ($loan->status_denda === 'belum_lunas') {
            return back()->with('error', 'Pinjaman tidak bisa diperpanjang karena ada denda belum dibayar.');
        }

        $loan->tgl_jatuh_tempo = Carbon::parse($loan->tgl_jatuh_tempo)->addDays(7);
        $loan->save();

        Notification::create([
            'user_id' => $user->id,
            'message' => "Pinjaman buku '{$loan->book->judul}' berhasil diperpanjang sampai {$loan->tgl_jatuh_tempo->format('d M Y')}.",
            'type' => 'success',
        ]);

        return back()->with('success', 'Pinjaman berhasil diperpanjang.');
    }

    public function markNotificationAsRead(Request $request)
    {
        $user = Auth::user();
        $notifIds = $request->input('notification_ids', []);

        Notification::whereIn('id', $notifIds)
            ->where('user_id', $user->id)
            ->update(['is_read' => true]);

        return response()->json(['status' => 'success']);
    }
}

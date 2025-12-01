<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;

class PegawaiController extends Controller
{
    public function index()
    {
        $loans = Loan::with('book', 'user')
                    ->where('status', 'dipinjam')
                    ->latest()
                    ->get();

        return view('pegawai.dashboard', compact('loans'));
    }
}

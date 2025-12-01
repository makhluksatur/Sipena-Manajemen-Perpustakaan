<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class AdminController extends Controller
{
    public function index()
    {
        $totalBuku = Book::count();
        $totalUser = User::where('role', 'mahasiswa')->count();
        $totalPinjam = Loan::where('status', 'dipinjam')->count();
        
        $totalDenda = Loan::where('denda', '>', 0)->sum('denda');

        $loansPerMonth = Loan::select(
                DB::raw('MONTH(tgl_pinjam) as month'), 
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('tgl_pinjam', date('Y'))
            ->groupBy('month')
            ->pluck('total', 'month') 
            ->toArray();

        $chartData = collect([]);
        for ($m = 1; $m <= 12; $m++) {
            $monthName = date('M', mktime(0, 0, 0, $m, 1));
            
            $chartData->put($monthName, $loansPerMonth[$m] ?? 0);
        }

        $bukuSedikit = Book::where('stok', '<', 5)->take(5)->get();

        $myNotifications = new Collection(); 

        return view('admin.dashboard', compact(
            'totalBuku', 
            'totalUser', 
            'totalPinjam', 
            'totalDenda', 
            'chartData', 
            'bukuSedikit', 
            'myNotifications'
        ));
    }
}
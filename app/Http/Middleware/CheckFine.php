<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckFine
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  
     * @param  \Closure(\Illuminate\Http\Request)
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        $unpaidFines = $user->loans()->where('status_denda', 'belum_lunas')->count();

        if ($unpaidFines > 0) {
            return redirect()->back()->with('error', 'Anda memiliki denda yang belum dibayar. Silakan selesaikan sebelum meminjam buku.');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\DashboardController;
class AdminMiddleware
{
     public function handle($request, Closure $next)
    {
        // Pastikan user login & role admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Kalau bukan admin, arahkan ke halaman user
        return redirect()->route('berita.front')->with('error', 'Anda tidak punya akses!');
    }
}

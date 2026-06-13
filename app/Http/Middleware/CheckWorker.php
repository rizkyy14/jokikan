<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckWorker
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah sudah login dan apakah role_id == 2 (Worker)
        if (Auth::check() && Auth::user()->role_id == 2) {
            return $next($request);
        }

        // Jika bukan worker, tendang ke halaman depan atau login
        return redirect('/')->with('error', 'Akses khusus Tim Worker!');
    }
}
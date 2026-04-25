<?php

namespace App\Http\Middleware;

use Closure;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (session('role') != 'admin') {
            return redirect('/')->with('error', 'Akses ditolak!');
        }

        return $next($request);
        if (session('role') !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak!');
        }
    }
}
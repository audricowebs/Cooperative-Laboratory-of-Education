<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsMurid
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || $request->user()->role !== 'murid') {
            return redirect()->route('beranda')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
        return $next($request);
    }
}

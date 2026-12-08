<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WajibGantiPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->wajib_ganti_password
            && ! $request->routeIs('akun.password-awal.form', 'akun.password-awal.update', 'logout')) {
            return redirect()->route('akun.password-awal.form');
        }

        return $next($request);
    }
}

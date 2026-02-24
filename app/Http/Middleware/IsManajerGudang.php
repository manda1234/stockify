<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsManajerGudang
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['Admin', 'Manajer Gudang'])) {
            abort(403, 'Hanya Admin dan Manajer Gudang yang dapat mengakses');
        }

        return $next($request);
    }
}
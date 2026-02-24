<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsStaffGudang
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['Admin', 'Staff Gudang', 'Manajer Gudang'])) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
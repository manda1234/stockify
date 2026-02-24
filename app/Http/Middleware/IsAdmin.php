<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
   public function handle($request, Closure $next)

{
    if (!auth()->check()) {
        abort(403, 'Silakan login terlebih dahulu.');
    }

    $role = auth()->user()->role;

    if (!in_array($role, ['Admin', 'Manajer Gudang'])) {
        abort(403, 'Hanya Admin dan Manajer Gudang yang dapat mengakses.');
    }

    return $next($request);
}

}
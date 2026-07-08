<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PasienMiddleware
{
    public function handle($request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role == 'pasien') {
    return $next($request);
}

abort(403);

        abort(403);
    }
}
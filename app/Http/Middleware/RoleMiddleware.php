<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
{
    if (!auth()->check()) {
        abort(403);
    }

    if (strtolower(trim(auth()->user()->role)) !== strtolower(trim($role))) {
        abort(403, 'Accès refusé');
    }

    return $next($request);
}

}

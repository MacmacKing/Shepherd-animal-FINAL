<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
{
    \Log::info('IsAdmin middleware triggered');

    if (!auth()->check()) {
        \Log::error('Not logged in');
        abort(403);
    }

    if (!auth()->user()->is_admin) {
        \Log::error('Not an admin');
        abort(403);
    }

    \Log::info('Admin verified');

    return $next($request);
}

}

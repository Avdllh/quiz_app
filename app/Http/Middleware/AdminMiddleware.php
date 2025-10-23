<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Log;
use Closure;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth::check() && auth::user()->role === 'admin') {
            Log::info('Admin access granted', [
                'user_id' => auth::id(),
                'user_email' => auth::user()->email,
                'method' => $request->method(),
                'path' => $request->path(),
                'ip' => $request->ip(),
            ]);
            return $next($request);
        }

        Log::warning('Unauthorized admin access attempt', [
            'user_id' => auth::id() ?? null,
            'user_email' => auth::user()->email ?? null,
            'method' => $request->method(),
            'path' => $request->path(),
            'ip' => $request->ip(),
        ]);

        abort(403, 'Access denied. Admins only.');
    }
}

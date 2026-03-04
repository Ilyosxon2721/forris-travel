<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->route('login');
        }

        if (! in_array($request->user()->role, ['admin', 'manager'])) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Доступ запрещён.'], 403)
                : abort(403, 'Доступ запрещён.');
        }

        return $next($request);
    }
}

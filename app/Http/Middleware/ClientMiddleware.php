<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->route('login');
        }

        if (! $request->user()->is_active) {
            auth()->logout();

            return $request->expectsJson()
                ? response()->json(['message' => 'Ваш аккаунт деактивирован.'], 403)
                : redirect()->route('login')->withErrors(['email' => 'Ваш аккаунт деактивирован.']);
        }

        return $next($request);
    }
}

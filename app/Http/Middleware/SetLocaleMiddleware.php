<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', config('app.locale', 'ru'));

        if (in_array($locale, ['ru', 'uz', 'en'])) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}

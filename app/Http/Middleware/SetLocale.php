<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', 'fa');
        app()->setLocale(in_array($locale, ['fa', 'ps', 'en'], true) ? $locale : 'fa');

        return $next($request);
    }
}

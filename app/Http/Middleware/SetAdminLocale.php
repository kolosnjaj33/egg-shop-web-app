<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetAdminLocale
{
    /**
     * Follow the shop language. Filament ships Serbian as sr_Latn.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        if ($locale === 'en') {
            App::setLocale('en');

            return $next($request);
        }

        App::setLocale('sr_Latn');
        App::setFallbackLocale('sr');

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class LocalizationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si une langue est définie dans la session
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        } else {
            // Langue par défaut depuis la configuration
            App::setLocale(config('app.locale', 'fr'));
        }

        return $next($request);
    }
}

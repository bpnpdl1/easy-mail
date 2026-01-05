<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If locale is provided via query, persist to session
        // if ($request->has('lang')) {
        //     $locale = $request->get('lang');
        //     Session::put('locale', $locale);
        // }

        // // Apply session locale if set
        // if (Session::has('locale')) {
        //     App::setLocale(Session::get('locale'));
        // }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /*public function handle(Request $request, Closure $next)
    {
        if (session()->has('locale')) {
            App::setLocale(session('locale'));
        }
dd(session()->all());
        return $next($request);
    }*/
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale(session('locale', 'fr'));

        return $next($request);
    }
}

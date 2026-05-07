<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocalization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = Session::get('locale', config('app.locale', 'bn'));

        if (! in_array($locale, ['bn', 'en'], true)) {
            $locale = config('app.locale', 'bn');
        }

        Session::put('locale', $locale);
        App::setLocale($locale);

        return $next($request);
    }
}

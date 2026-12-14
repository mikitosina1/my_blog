<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

/**
 * Initializes and applies the user's preferred web-session locale.
 */
class SetLocale
{
    /**
     * Stores a supported preferred locale and applies it to the current request.
     *
     * @param  \Illuminate\Http\Request  $request  The incoming web request.
     * @param  Closure  $next  The next middleware in the pipeline.
     * @return mixed The response returned by the next middleware.
     */
    public function handle($request, Closure $next)
    {
        $supportedLocales = ['en', 'ru', 'de'];

        if (!$request->session()->has('locale')) {
            $preferredLocale = $request->getPreferredLanguage($supportedLocales);
            $request->session()->put('locale', $preferredLocale);
        }

        $locale = $request->session()->get('locale');

        if (in_array($locale, $supportedLocales, true)) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}

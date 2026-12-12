<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

class SetApiLocale
{
    public function handle($request, Closure $next)
    {
        $supportedLocales = ['en', 'ru', 'de'];
        $locale = $request->header('Accept-Language') ? $request->getPreferredLanguage($supportedLocales) : NULL;

        if ($locale === NULL && $request->hasSession()){
            $locale = $request->session()->get('locale');
        }

        $locale ??= config('app.locale');

        if (in_array($locale, $supportedLocales, TRUE)){
            App::setLocale($locale);
        }

        return $next($request);
    }
}

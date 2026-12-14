<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;

/**
 * Selects a supported locale for API requests from the request headers or session.
 */
class SetApiLocale
{
    /**
     * Applies the selected locale before passing the request to the next middleware.
     *
     * @param  \Illuminate\Http\Request  $request  The incoming API request.
     * @param  Closure  $next  The next middleware in the pipeline.
     * @return mixed The response returned by the next middleware.
     */
    public function handle($request, Closure $next)
    {
        $supportedLocales = ['en', 'ru', 'de'];
        $locale = $request->header('Accept-Language') ? $request->getPreferredLanguage($supportedLocales) : null;

        if ($locale === null && $request->hasSession()) {
            $locale = $request->session()->get('locale');
        }

        $locale ??= config('app.locale');

        if (in_array($locale, $supportedLocales, true)) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}

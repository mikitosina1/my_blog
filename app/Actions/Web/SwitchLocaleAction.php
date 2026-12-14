<?php

namespace App\Actions\Web;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/**
 * Changes the active application locale and stores it in the session.
 */
class SwitchLocaleAction
{
    /**
     * Applies the requested locale for the current request and future session requests.
     *
     * @param  Request  $request  The current HTTP request.
     * @param  string  $locale  The locale to activate.
     * @return void
     */
    public function execute(Request $request, string $locale): void
    {
        App::setLocale($locale);

        $request->session()->put('locale', $locale);
    }
}

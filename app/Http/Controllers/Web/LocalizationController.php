<?php

namespace App\Http\Controllers\Web;

use App\Actions\Web\SwitchLocaleAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Handles requests to change the application's active locale.
 */
class LocalizationController extends Controller
{
    /**
     * Creates the controller with the locale-switching action.
     *
     * @param  SwitchLocaleAction  $action  Action that changes and persists the locale.
     */
    public function __construct(
        private readonly SwitchLocaleAction $action
    ) {}

    /**
     * Changes the locale and redirects to a safe local destination.
     *
     * @param  Request  $request  The current HTTP request.
     * @param  string  $locale  The locale to activate.
     * @return RedirectResponse Redirects to the requested local path or the previous page.
     */
    public function switch(
        Request $request, string $locale
    ): RedirectResponse {
        $this->action->execute($request, $locale);

        $redirect = $request->query('redirect');

        if (\is_string($redirect) && str_starts_with($redirect, '/') && ! str_starts_with($redirect, '//')) {
            return redirect()->to($redirect);
        }

        return redirect()->back();
    }
}

<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Renders the layout used by guest-facing pages.
 */
class GuestLayout extends Component
{
    /**
     * Returns the guest layout view.
     *
     * @return View The rendered guest layout.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}

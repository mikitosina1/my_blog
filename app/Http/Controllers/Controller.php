<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Base controller providing authorization and request validation helpers.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}

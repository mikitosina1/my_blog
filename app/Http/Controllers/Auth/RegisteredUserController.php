<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Services\StoreUserRequest;
use App\Services\UserService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Registers a user and starts their authenticated session.
 */
class RegisteredUserController extends Controller
{
    /**
     * Creates the controller with the user registration service.
     *
     * @param  UserService  $userService  Service that creates registered users.
     */
    public function __construct(private readonly UserService $userService)
    {
    }

    /**
     * Creates the account, dispatches the registration event, and signs the user in.
     *
     * @param  StoreUserRequest  $request  The validated registration request.
     * @return RedirectResponse Redirects the new user to the application home page.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = $this->userService->createFromRequest($request);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}

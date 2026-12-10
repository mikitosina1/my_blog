<?php

use App\Http\Controllers\Api\V1\AppBootstrapController;
use App\Http\Controllers\Api\V1\Auth\CurrentUserController;
use App\Http\Controllers\Api\V1\Auth\SessionController;
use App\Http\Controllers\Api\V1\Auth\RegistrationController;
use App\Http\Controllers\Api\V1\Auth\ProfileController;
use App\Http\Requests\Auth\DeleteProfileRequest;
use App\Actions\Profile\DeleteProfileAction;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('api.v1.')
    ->group(function () {
        Route::middleware('guest')->group(function () {
            Route::post('/auth/register', [RegistrationController::class, 'store'])->name('auth.register');
            Route::post('/auth/login', [SessionController::class, 'store'])->name('auth.login');
        });
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/me', CurrentUserController::class)->name('me');
            Route::patch('/me', [ProfileController::class, 'update'])->name('me.update');
            Route::delete('/me', function (DeleteProfileRequest $request, DeleteProfileAction $action) {
                $action->execute($request->user());
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return response()->json(['message' => 'Account deleted.']);
            })->name('me.destroy');
            Route::post('/auth/logout', [SessionController::class, 'destroy'])->name('auth.logout');
        });
        Route::get('/app/bootstrap', AppBootstrapController::class)
            ->middleware('web')
            ->name('api.app.bootstrap');
    });

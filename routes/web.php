<?php

use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LocalizationController;
use App\Http\Controllers\Web\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'react')->name('home');
Route::view('/about', 'react')->name('about');
Route::get('/old', HomeController::class)->name('old.home');
Route::get('/old/about', AboutController::class)->name('old.about');

Route::get('/lang/{locale}', [LocalizationController::class, 'switch'])
    ->whereIn('locale', ['en', 'ru', 'de'])
    ->name('lang.switch');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::view('/profile', 'react')->name('profile.edit');

    Route::get('/old/profile', fn () => view('profile.edit', ['user' => request()->user()]))
        ->name('old.profile.edit');

    Route::patch('/old/profile', [ProfileController::class, 'update'])
        ->name('old.profile.update');
    Route::delete('/old/profile', [ProfileController::class, 'destroy'])
        ->name('old.profile.destroy');
});

Route::view('/settings', 'react')->middleware('auth');
Route::view('/migraine-diary', 'react');
Route::view('/migraine-diary/admin/dictionaries', 'react');
Route::view('/module-manager', 'react');
Route::view('/module-manager/modules/{module}', 'react');

require __DIR__.'/auth.php';
require __DIR__.'/pdf.php';

if (app()->environment('local')) {
    require __DIR__.'/websockets.php';
}

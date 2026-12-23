<?php

use App\Http\Controllers\Web\LocalizationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'react')->name('home');
Route::view('/about', 'react')->name('about');
Route::view('/impressum', 'react')->name('impressum');
Route::view('/datenschutz', 'react')->name('privacy');

Route::get('/lang/{locale}', [LocalizationController::class, 'switch'])
    ->whereIn('locale', ['en', 'ru', 'de'])
    ->name('lang.switch');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::view('/profile', 'react')->name('profile.edit');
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

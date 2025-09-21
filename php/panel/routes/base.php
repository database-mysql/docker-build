<?php

use Illuminate\Support\Facades\Route;
use Pterodactyl\Http\Controllers\Base;
use php\panel\app\Http\Middleware\RequireTwoFactorAuthentication;

Route::get('/', [\php\panel\app\Http\Controllers\Base\IndexController::class, 'index'])->name('index')->fallback();
Route::get('/account', [\php\panel\app\Http\Controllers\Base\IndexController::class, 'index'])
    ->withoutMiddleware(RequireTwoFactorAuthentication::class)
    ->name('account');

Route::get('/locales/locale.json', \php\panel\app\Http\Controllers\Base\LocaleController::class)
    ->withoutMiddleware(['auth', RequireTwoFactorAuthentication::class])
    ->where('namespace', '.*');

Route::get('/{react}', [\php\panel\app\Http\Controllers\Base\IndexController::class, 'index'])
    ->where('react', '^(?!(\/)?(api|auth|admin|daemon)).+');

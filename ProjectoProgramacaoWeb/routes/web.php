<?php

/*
|--------------------------------------------------------------------------
| Authorization conventions for web route groups
|--------------------------------------------------------------------------
| - Public routes: open to guests, clients, and admins.
| - Client account routes (/conta): ['not-admin', 'auth:client']
| - Cart / checkout / rental actions (Blocks 10–11): ['not-admin', 'auth:client', 'can:rent']
| - Admin area (/admin): ['not-client', 'auth:admin', 'can:admin.view']
|   - Inventory CRUD sub-group: add 'can:admin.manage-inventory'
|   - Rental processing / orders sub-group: add 'can:admin.process-rentals'
|   - Force-edit clients & rentals sub-group: add 'can:admin.force-edit-clients'
|   - Admin users CRUD sub-group: add 'can:admin.manage-admins'
*/

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest:client,admin')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/registo', [RegisterController::class, 'create'])->name('register');
    Route::post('/registo', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', LogoutController::class)
    ->middleware('auth:client,admin')
    ->name('logout');

Route::middleware(['not-admin', 'auth:client'])
    ->prefix('conta')
    ->name('client.')
    ->group(function () {
        Route::get('/', fn () => view('client.dashboard'))->name('dashboard');
    });

Route::middleware(['not-client', 'auth:admin', 'can:admin.view'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');
    });

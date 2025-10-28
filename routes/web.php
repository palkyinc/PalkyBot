<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Main;
use App\Livewire\Users;
use App\Livewire\Permissions;
use App\Livewire\Roles;
use App\Livewire\Dashboard;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::view('/', 'welcome');

//Route::get('/', Dashboard::Class)->middleware(['auth', 'verified'])->name('welcome');
Route::get('/dashboard', Dashboard::Class)->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/users', Users::Class)->middleware(['auth', 'verified'])->name('users');
Route::get('/permissions', Permissions::Class)->middleware(['auth', 'verified'])->name('permissions');
Route::get('/roles', Roles::Class)->middleware(['auth', 'verified'])->name('roles');
Route::get('/changeViewMode', [UserController::Class, 'changeViewMode'])->middleware(['auth', 'verified']);

/* Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard'); */

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
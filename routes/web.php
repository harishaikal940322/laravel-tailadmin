<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Livewire\Volt\Volt;

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/signin', fn() => redirect()->route('login'));
    Route::get('/signup', function () {
        return view('pages.auth.signup', ['title' => 'Sign Up']);
    })->name('signup');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.users.index'));
});

// Admin module routes (auth + super_admin or admin role)
Route::middleware(['auth', 'role:super_admin|admin'])->group(function () {
    // Users module
    Volt::route('/admin/users',             'users.index' )->name('admin.users.index');
    Volt::route('/admin/users/create',      'users.create')->name('admin.users.create');
    Volt::route('/admin/users/{user}/edit', 'users.edit'  )->name('admin.users.edit');

    // Roles module
    Volt::route('/admin/roles',             'roles.index' )->name('admin.roles.index');
    Volt::route('/admin/roles/create',      'roles.create')->name('admin.roles.create');
    Volt::route('/admin/roles/{role}/edit', 'roles.edit'  )->name('admin.roles.edit');

    // Permissions module
    Volt::route('/admin/permissions',             'permissions.index' )->name('admin.permissions.index');
    Volt::route('/admin/permissions/create',      'permissions.create')->name('admin.permissions.create');
    Volt::route('/admin/permissions/{permission}/edit', 'permissions.edit'  )->name('admin.permissions.edit');
});

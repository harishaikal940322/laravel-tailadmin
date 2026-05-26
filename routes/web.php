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
    // dashboard pages
    Route::get('/', function () {
        return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
    })->name('dashboard');

    // calendar pages
    Route::get('/calendar', function () {
        return view('pages.calender', ['title' => 'Calendar']);
    })->name('calendar');

    // profile pages
    Route::get('/profile', function () {
        return view('pages.profile', ['title' => 'Profile']);
    })->name('profile');

    // form pages
    Route::get('/form-elements', function () {
        return view('pages.form.form-elements', ['title' => 'Form Elements']);
    })->name('form-elements');

    // tables pages
    Route::get('/basic-tables', function () {
        return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
    })->name('basic-tables');

    // blank page
    Route::get('/blank', function () {
        return view('pages.blank', ['title' => 'Blank']);
    })->name('blank');

    // chart pages
    Route::get('/line-chart', function () {
        return view('pages.chart.line-chart', ['title' => 'Line Chart']);
    })->name('line-chart');

    Route::get('/bar-chart', function () {
        return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
    })->name('bar-chart');

    // kitchen-sink smoke test page
    Route::get('/kitchen-sink', function () {
        return view('pages.kitchen-sink', ['title' => 'Kitchen Sink']);
    })->name('kitchen-sink');
});

// error pages (accessible without auth)
Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

// Admin module routes (auth + super_admin or admin role)
Route::middleware(['auth', 'role:super_admin|admin'])->group(function () {
    // Users module
    Volt::route('/admin/users',             'users.index' )->name('admin.users.index');
    Volt::route('/admin/users/create',      'users.create')->name('admin.users.create');
    Volt::route('/admin/users/{user}/edit', 'users.edit'  )->name('admin.users.edit');

    // Roles & Permissions module
    Volt::route('/admin/roles',             'roles.index' )->name('admin.roles.index');
    Volt::route('/admin/roles/create',      'roles.create')->name('admin.roles.create');
    Volt::route('/admin/roles/{role}/edit', 'roles.edit'  )->name('admin.roles.edit');
});























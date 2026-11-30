<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])
        ->name('login');

    Route::post('/actionlogin', [LoginController::class, 'actionLogin'])
        ->name('actionlogin');
});

Route::post('/logout', [LoginController::class, 'actionLogout'])
    ->middleware('auth')
    ->name('logout');

// Public Routes
Route::get('/', function () {
    return view('page.home');
})->name('home');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::get('/profile', [MahasiswaController::class, 'index'])
    ->name('profile');

// Project Routes
Route::get('/project', [ProjectController::class, 'index'])
    ->name('project.index');

Route::get('/project/{id}', [ProjectController::class, 'show'])
    ->name('project.show');

// Admin Routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/', function () {
            return view('admin.home');
        })->name('home');

        // Halaman Users
        Route::get('/users', function () {
            return view('admin.users.index');
        })->name('users.index');

        Route::get('projects/pdf', [AdminProjectController::class, 'exportPdf'])
            ->name('projects.pdf');

        Route::resource('projects', AdminProjectController::class);
    });

<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LguDirectoryController;
use App\Http\Controllers\GuidelinesController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/guidelines', [GuidelinesController::class, 'index'])->name('guidelines');
Route::get('/lgu-directory', [LguDirectoryController::class, 'index'])->name('lgu.directory');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Authentication Routes (PSA Admin)
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', function () {
    return redirect()->route('filament.admin.auth.login');
})->name('admin.login');

/*
|--------------------------------------------------------------------------
| Filament Admin Panel Routes
|--------------------------------------------------------------------------
*/

// Filament routes are automatically registered by the panel
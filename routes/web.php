<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HistoryLogsController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->middleware(['guest', 'registration.allowed'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware(['guest', 'registration.allowed']);

Route::get('/dashboard', [HomeController::class, 'index'])->middleware('auth');

// Profile routes
Route::get('/profile', [ProfileController::class, 'show'])->middleware('auth')->name('profile.show');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->middleware('auth')->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');

Route::resource('assets', AssetController::class)->middleware('auth');
Route::resource('users', UserManagementController::class)->middleware(['auth', 'can:manage_users']);

Route::get('/history', [HistoryLogsController::class, 'index'])->middleware('auth')->name('history.index');

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

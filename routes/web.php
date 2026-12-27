<?php

use App\Http\Controllers\Admin\AdministratorController as AdminAdministratorController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DemoLocationController as AdminDemoLocationController;
use App\Http\Controllers\Admin\LocationHistoryController as AdminLocationHistoryController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SessionController as AdminSessionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PhoneReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');
Route::get('/start-tracking', [PageController::class, 'startTracking'])->name('start-tracking');
Route::get('/track', [PageController::class, 'track'])->name('track');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:register')
        ->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:password-email')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:password-reset')
        ->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/reports', [PhoneReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [PhoneReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [PhoneReportController::class, 'store'])
        ->middleware('throttle:reports')
        ->name('reports.store');
    Route::get('/reports/{report}/payment', [PhoneReportController::class, 'payment'])->name('reports.payment.show');
    Route::post('/reports/{report}/payment', [PhoneReportController::class, 'pay'])
        ->middleware('throttle:reports')
        ->name('reports.payment.pay');
    Route::get('/reports/{report}/payment/callback', [PhoneReportController::class, 'paymentCallback'])
        ->name('reports.payment.callback');
    Route::get('/reports/{report}', [PhoneReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/tracking-data', [PhoneReportController::class, 'trackingData'])
        ->middleware('throttle:tracking-data')
        ->name('reports.tracking-data');
    Route::patch('/reports/{report}/complete', [PhoneReportController::class, 'complete'])->name('reports.complete');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:admin-login')
        ->name('login.attempt');

    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
        Route::patch('/reports/{report}/toggle', [AdminReportController::class, 'toggle'])->name('reports.toggle');
        Route::patch('/reports/{report}/complete', [AdminReportController::class, 'complete'])->name('reports.complete');
        Route::delete('/reports/{report}', [AdminReportController::class, 'destroy'])->name('reports.destroy');

        Route::get('/tracking-sessions', [AdminSessionController::class, 'index'])->name('sessions.index');
        Route::delete('/tracking-sessions/{session}', [AdminSessionController::class, 'destroy'])->name('sessions.destroy');
        Route::get('/location-history', [AdminLocationHistoryController::class, 'index'])->name('history.index');
        Route::delete('/location-history/{history}', [AdminLocationHistoryController::class, 'destroy'])->name('history.destroy');

        Route::get('/locations', [AdminDemoLocationController::class, 'index'])->name('locations.index');
        Route::get('/locations/create', [AdminDemoLocationController::class, 'create'])->name('locations.create');
        Route::post('/locations', [AdminDemoLocationController::class, 'store'])->name('locations.store');
        Route::get('/locations/{location}/edit', [AdminDemoLocationController::class, 'edit'])->name('locations.edit');
        Route::put('/locations/{location}', [AdminDemoLocationController::class, 'update'])->name('locations.update');
        Route::patch('/locations/{location}/toggle', [AdminDemoLocationController::class, 'toggle'])->name('locations.toggle');
        Route::delete('/locations/{location}', [AdminDemoLocationController::class, 'destroy'])->name('locations.destroy');

        Route::get('/administrators', [AdminAdministratorController::class, 'index'])->name('administrators.index');
        Route::delete('/administrators/{admin}', [AdminAdministratorController::class, 'destroy'])->name('administrators.destroy');
    });
});

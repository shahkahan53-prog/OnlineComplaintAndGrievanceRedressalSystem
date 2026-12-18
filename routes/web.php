<?php

use App\Http\Controllers\Admin\ComplaintManagementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    Route::controller(ComplaintController::class)->prefix('complaints')->name('complaints.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{complaint}', 'show')->name('show');
    });
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::controller(ComplaintManagementController::class)->prefix('complaints')->name('complaints.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{complaint}', 'show')->name('show');
        Route::put('/{complaint}', 'update')->name('update');
    });

    Route::get('/reports', [ComplaintManagementController::class, 'reports'])->name('reports');
});

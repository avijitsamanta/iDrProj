<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;

Route::middleware(['admin.guest'])->prefix('admin')->name('admin.')->group(function () {    
    Route::get('/login', [LoginController::class, 'viewLogin'])->name('login.view');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::middleware(['admin.auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [DashboardController::class, 'logout'])->name('logout');
    Route::resource('roles', RoleController::class)->except(['show'])->names('roles');
});


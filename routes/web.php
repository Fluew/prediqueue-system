<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployeeController;

// Public routes
Route::get('/', [QueueController::class, 'home'])->name('home');
Route::get('/services', [QueueController::class, 'services'])->name('services');
Route::get('/ticket', [QueueController::class, 'generateTicket'])->name('ticket');
Route::get('/display', [QueueController::class, 'display'])->name('display');
Route::get('/api/queue-data', [QueueController::class, 'getQueueData']);

// Admin routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);
    
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/reset', [AdminController::class, 'reset'])->name('admin.reset');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
        
        // Employee CRUD routes
        Route::post('/employees', [AdminController::class, 'storeEmployee'])->name('admin.employees.store');
        Route::put('/employees/{employee}', [AdminController::class, 'updateEmployee'])->name('admin.employees.update');
        Route::delete('/employees/{employee}', [AdminController::class, 'destroyEmployee'])->name('admin.employees.destroy');
    });
});

// Employee routes
Route::prefix('employee')->group(function () {
    Route::get('/login', [EmployeeController::class, 'showLogin'])->name('employee.login');
    Route::post('/login', [EmployeeController::class, 'login']);
    Route::get('/forgot-password', [EmployeeController::class, 'showForgotPassword'])->name('employee.forgot-password');
    Route::post('/reset-password', [EmployeeController::class, 'resetPassword'])->name('employee.reset-password');
    
    Route::middleware('auth:employee')->group(function () {
        Route::get('/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
        Route::post('/call-next', [EmployeeController::class, 'callNext'])->name('employee.call-next');
        Route::post('/complete', [EmployeeController::class, 'completeTicket'])->name('employee.complete');
        Route::get('/profile', [EmployeeController::class, 'profile'])->name('employee.profile');
        Route::put('/profile', [EmployeeController::class, 'updateProfile'])->name('employee.profile.update');
        Route::post('/logout', [EmployeeController::class, 'logout'])->name('employee.logout');
    });
});

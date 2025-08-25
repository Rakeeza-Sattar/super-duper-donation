<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminDonationController;
use App\Http\Controllers\Admin\PledgeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

// One-time donation (guest)
Route::post('/donations/one-time', [DonationController::class, 'storeOneTime']);

// Protected routes (JWT)
Route::middleware('auth:api')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    // User donations
    Route::get('/donations', [DonationController::class, 'index']);
    Route::post('/donations/monthly', [DonationController::class, 'storeMonthly']);
    
    // Admin routes
    Route::middleware('role:super_admin')->group(function () {
        // Dashboard
        Route::get('/admin/dashboard', [DashboardController::class, 'apiData']);
        
        // Donations management
        Route::get('/admin/donations', [AdminDonationController::class, 'index']);
        Route::post('/admin/donations/{donation}/approve', [DonationController::class, 'approve']);
        Route::post('/admin/donations/{donation}/reject', [DonationController::class, 'reject']);
        
        // Pledges management
        Route::get('/admin/pledges', [PledgeController::class, 'index']);
        Route::post('/admin/pledges/{pledge}/send-reminder', [PledgeController::class, 'sendReminder']);
        Route::post('/admin/pledges/send-bulk-reminders', [PledgeController::class, 'sendBulkReminders']);
        
        // Users management
        Route::apiResource('/admin/users', UserController::class);
        
        // Reports
        Route::get('/admin/reports/donations', [ReportController::class, 'donations']);
        Route::post('/admin/reports/export', [ReportController::class, 'export']);
    });
});
<?php

use App\Http\Controllers\Api\Admin\AdminCompanyController;
use App\Http\Controllers\Api\Admin\AdminDashboardController;
use App\Http\Controllers\Api\Admin\AdminSectorController;
use App\Http\Controllers\Api\Admin\AdminUserController;
use App\Http\Controllers\Api\Admin\AdminVacancyController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\JobVacancyController;
use App\Http\Controllers\Api\MasterDataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

Route::get('/provinces', [MasterDataController::class, 'provinces']);
Route::get('/company-sectors', [MasterDataController::class, 'companySectors']);

/*
|--------------------------------------------------------------------------
| Authenticated User & Company Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Company Profile
    Route::get('/company', [CompanyController::class, 'show']);
    Route::put('/company', [CompanyController::class, 'update']);

    // Vacancies Management & Template Generator
    Route::get('/vacancies/stats', [JobVacancyController::class, 'stats']);
    Route::post('/vacancies/preview', [JobVacancyController::class, 'generatePreview']);
    Route::get('/vacancies', [JobVacancyController::class, 'index']);
    Route::post('/vacancies', [JobVacancyController::class, 'store']);
    Route::get('/vacancies/{vacancy}', [JobVacancyController::class, 'show']);
    Route::put('/vacancies/{vacancy}', [JobVacancyController::class, 'update']);
    Route::delete('/vacancies/{vacancy}', [JobVacancyController::class, 'destroy']);
    Route::post('/vacancies/{vacancy}/duplicate', [JobVacancyController::class, 'duplicate']);

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);

        // Admin Company Oversight
        Route::get('/companies', [AdminCompanyController::class, 'index']);
        Route::get('/companies/{id}', [AdminCompanyController::class, 'show']);
        Route::put('/companies/{company}', [AdminCompanyController::class, 'update']);
        Route::delete('/companies/{company}', [AdminCompanyController::class, 'destroy']);

        // Admin Vacancy Oversight
        Route::get('/vacancies', [AdminVacancyController::class, 'index']);
        Route::get('/vacancies/{id}', [AdminVacancyController::class, 'show']);
        Route::put('/vacancies/{vacancy}', [AdminVacancyController::class, 'update']);
        Route::delete('/vacancies/{vacancy}', [AdminVacancyController::class, 'destroy']);

        // Admin User Management
        Route::get('/users', [AdminUserController::class, 'index']);
        Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus']);

        // Admin Sector Master Data
        Route::get('/company-sectors', [AdminSectorController::class, 'index']);
        Route::post('/company-sectors', [AdminSectorController::class, 'store']);
        Route::put('/company-sectors/{sector}', [AdminSectorController::class, 'update']);
        Route::delete('/company-sectors/{sector}', [AdminSectorController::class, 'destroy']);
    });
});

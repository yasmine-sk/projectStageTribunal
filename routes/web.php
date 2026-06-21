<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeePortalController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Language Routes
|--------------------------------------------------------------------------
*/
Route::get('/locale/{lang}', [LanguageController::class, 'switch'])
    ->whereIn('lang', ['ar', 'fr'])
    ->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Employees
        Route::resource('employees', EmployeeController::class);

        // Certificates
        Route::get('/certificates', [CertificateController::class, 'index'])
            ->name('certificates.index');

        // Employee requests
        Route::get('/requests', [AdminRequestController::class, 'index'])
            ->name('requests.index');

        Route::patch('/requests/{absenceRequest}', [AdminRequestController::class, 'updateStatus'])
            ->name('requests.update');

        // Preview after form submit
        Route::post('/certificates/preview', [CertificateController::class, 'preview'])
            ->name('certificates.preview');

        // Direct preview page
        Route::get('/certificates/preview/{employee}/{certificateType}', [CertificateController::class, 'previewPage'])
            ->name('certificates.preview.page');

        // Generate certificate
        Route::post('/certificates/generate', [CertificateController::class, 'generate'])
            ->name('certificates.generate');

        // Download PDF
        Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])
            ->name('certificates.download');

        // Print
        Route::get('/certificates/{certificate}/print', [CertificateController::class, 'print'])
            ->name('certificates.print');

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])
            ->name('settings.index');

        Route::post('/settings', [SettingsController::class, 'update'])
            ->name('settings.update');

        Route::get('/settings/templates', [SettingsController::class, 'templates'])
            ->name('settings.templates');

        Route::post('/settings/templates/{template}', [SettingsController::class, 'updateTemplate'])
            ->name('settings.templates.update');
    });

/*
|--------------------------------------------------------------------------
| Employee Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        Route::get('/dashboard', [EmployeePortalController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/profile', [EmployeePortalController::class, 'profile'])
            ->name('profile');

        Route::get('/certificates', [EmployeePortalController::class, 'certificates'])
            ->name('certificates');

        Route::get('/certificates/{certificate}/print', [EmployeePortalController::class, 'printCertificate'])
            ->name('certificates.print');

        Route::get('/certificates/{certificate}/download', [EmployeePortalController::class, 'downloadCertificate'])
            ->name('certificates.download');

        Route::get('/requests', [EmployeePortalController::class, 'requests'])
            ->name('requests');

        Route::post('/requests', [EmployeePortalController::class, 'storeRequest'])
            ->name('requests.store');

        Route::get('/notifications', [EmployeePortalController::class, 'notifications'])
            ->name('notifications');
    });

/*
|--------------------------------------------------------------------------
| Home Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('employee.dashboard');

})->name('home');

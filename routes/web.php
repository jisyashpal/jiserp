<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DashboardController, EmployeeController, DepartmentController, ClientController, ProjectController, AttendanceController, LeaveRequestController, PayrollController, ExpenseClaimController, RoleController, LoginActivityController, SettingController, Auth\LoginController};

Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['role:Super Admin'])->group(function () {
        Route::resource('roles', RoleController::class);
        Route::get('/login-activities', [LoginActivityController::class, 'index'])->name('login-activities.index');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('employees', EmployeeController::class);
        Route::resource('departments', DepartmentController::class);
    });

    Route::middleware(['role:Super Admin|HR Manager'])->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('departments', DepartmentController::class)->except(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    });

    Route::middleware(['can:view_clients'])->group(function () {
        Route::resource('clients', ClientController::class);
    });

    Route::middleware(['can:view_projects'])->group(function () {
        Route::resource('projects', ProjectController::class)->only(['index', 'show']);
    });

    Route::middleware(['can:manage_projects'])->group(function () {
        Route::resource('projects', ProjectController::class)->except(['index', 'show']);
    });

    Route::resource('attendances', AttendanceController::class);
    Route::resource('leaves', LeaveRequestController::class);
    Route::resource('expenses', ExpenseClaimController::class);

    Route::middleware(['can:manage_payroll'])->group(function () {
        Route::resource('payroll', PayrollController::class);
    });
});

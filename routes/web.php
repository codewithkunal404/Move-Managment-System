<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TenantMoveOutController;
use App\Http\Controllers\Admin\MoveOutAdminController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|──────────────────────────────────────────────────────────────────────────────
| TENANT ROUTES  (auth + tenant or admin_tenant role)
|──────────────────────────────────────────────────────────────────────────────
*/
Route::middleware(['auth', 'role:tenant,admin_tenant'])->prefix('tenant')->name('tenant.')->group(function () {

    // Move-Out Portal
    Route::prefix('move-out')->name('moveout.')->group(function () {
        Route::get('/request',       [TenantMoveOutController::class, 'create'])->name('create');
        Route::post('/request',      [TenantMoveOutController::class, 'store'])->name('store');
        Route::get('/{moveOut}',     [TenantMoveOutController::class, 'show'])->name('show');
    });
});

/*
|──────────────────────────────────────────────────────────────────────────────
| ADMIN ROUTES  (auth + admin access)
|──────────────────────────────────────────────────────────────────────────────
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::prefix('move-out')->name('moveout.')->group(function () {

        // List
        Route::get('/',                                     [MoveOutAdminController::class, 'index'])->name('index');

        // Detail
        Route::get('/{moveOut}',                            [MoveOutAdminController::class, 'show'])->name('show');

        // Step 2 — Schedule Inspection
        Route::post('/{moveOut}/schedule-inspection',       [MoveOutAdminController::class, 'scheduleInspection'])->name('schedule-inspection');

        // Step 3 — Inspection
        Route::get('/{moveOut}/inspection',                 [MoveOutAdminController::class, 'inspectionForm'])->name('inspection');
        Route::post('/{moveOut}/inspection',                [MoveOutAdminController::class, 'submitInspection'])->name('inspection.submit');

        // Step 4 — Settlement
        Route::post('/{moveOut}/calculate-settlement',      [MoveOutAdminController::class, 'calculateSettlement'])->name('calculate-settlement');
        Route::get('/{moveOut}/settlement',                 [MoveOutAdminController::class, 'settlementForm'])->name('settlement');

        // Step 5 — Approve
        Route::post('/{moveOut}/approve',                   [MoveOutAdminController::class, 'approve'])->name('approve');
    });
});

/*
|──────────────────────────────────────────────────────────────────────────────
| CARETAKER ROUTES  (auth + manage.moveout middleware)
|──────────────────────────────────────────────────────────────────────────────
*/
Route::middleware(['auth', 'manage.moveout'])->prefix('caretaker')->name('caretaker.')->group(function () {
    Route::prefix('move-out')->name('moveout.')->group(function () {
        Route::get('/',                                     [MoveOutAdminController::class, 'index'])->name('index');
        Route::get('/{moveOut}',                            [MoveOutAdminController::class, 'show'])->name('show');
        Route::post('/{moveOut}/schedule-inspection',       [MoveOutAdminController::class, 'scheduleInspection'])->name('schedule-inspection');
        Route::get('/{moveOut}/inspection',                 [MoveOutAdminController::class, 'inspectionForm'])->name('inspection');
        Route::post('/{moveOut}/inspection',                [MoveOutAdminController::class, 'submitInspection'])->name('inspection.submit');
    });
});

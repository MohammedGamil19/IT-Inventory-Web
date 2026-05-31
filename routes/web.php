<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ConditionController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard (any authenticated user)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/dashboard/charts', [DashboardController::class, 'charts'])
    ->middleware('auth')
    ->name('dashboard.charts');

/*
|--------------------------------------------------------------------------
| Profile (authenticated users)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Role-Based Routes
|--------------------------------------------------------------------------
*/

// Admin only
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return 'Admin Dashboard';
    });

    Route::resource('users', UserController::class);
    Route::resource('categories', CategoryController::class);

    // Conditions
    Route::resource('conditions', ConditionController::class)->only(['index', 'store', 'update', 'destroy']);

    // Householder bulk routes MUST be before Route::resource to avoid {location} wildcard conflict
    Route::post('locations/householder', [LocationController::class, 'storeHouseholder'])->name('locations.storeHouseholder');
    Route::delete('locations/householder', [LocationController::class, 'destroyHouseholder'])->name('locations.destroyHouseholder');
    Route::resource('locations', LocationController::class)->only(['index', 'store', 'destroy']);
});

// IT Staff & Admin
Route::middleware(['auth', 'role:admin,it_staff'])->group(function () {

    /**
     * ASSETS ROUTES
     * Note: Edit, Update, and Delete are handled inside
     * the Livewire component via AssetsTable.php
     */
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');

    // Keep if you want a dedicated logs page later
    Route::get('/assets/{asset}/logs', [AssetController::class, 'logs'])->name('assets.logs');
});

// Management only
Route::middleware(['auth', 'role:management'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';
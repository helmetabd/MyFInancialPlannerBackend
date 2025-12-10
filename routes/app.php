<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserLogController;
use App\Http\Controllers\UtilityController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->as('auth.')
    ->controller(AuthController::class)->group(function () {
        Route::post('login', 'login')->name('login');
        Route::post('register', 'register')->name('register');
        Route::post('check', 'check')->name('check');
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', 'logout')->name('logout');
            Route::post('update-settings', 'updateSettings')->name('update.settings');
        });
    });
Route::prefix('export')->as('export.')->group(function () {
    // Route::get('employees', [EmployeeController::class, 'export'])->name('employees.export');
    // Route::get('contracts', [ContractController::class, 'export'])->name('contracts.export');
    // Route::get('promotions', [PromotionController::class, 'export'])->name('promotions.export');
    // Route::get('layoffs', [LayoffController::class, 'export'])->name('layoffs.export');
});

Route::middleware(['auth:sanctum'])->group(function () {
    // Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::prefix('users')->as('users.')->controller(UserController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/create', 'create')->name('create');
        Route::get('/{id}', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::patch('/{id}', 'update')->name('update');
        Route::patch('/{id}/password', 'updatePassword')->name('update.password');
        Route::post('/{id}/avatar', 'uploadAvatar')->name('upload.avatar');
        Route::get('/{user_id}/permissions/fix', 'fixPermissions')->name('permission.fix');
        Route::get('/{user_id}/permissions', 'editPermissions')->name('permission.edit');
        Route::put('/{user_id}/permissions', 'updatePermissions')->name('permission.update');
    });
    Route::controller(SettingsController::class)
        ->middleware('settings-middleware')
        ->prefix('settings')
        ->as('settings.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/', 'update')->name('update');
            Route::get('/get-users', 'getUsers')->name('get-users');
            Route::prefix('module')->as('module.')->group(function () {
                Route::get('/', 'moduleIndex')->name('index');
                Route::post('/', 'moduleStore')->name('store');
                Route::put('/', 'moduleUpdate')->name('update');
                Route::delete('/{id}', 'moduleDelete')->name('delete');
            });
        });
    // Utilities (CKEditor image upload/delete)
    Route::prefix('utilities')->as('utilities.')->controller(UtilityController::class)->group(function () {
        Route::post('/upload-image', 'uploadImage')->name('upload.image');
        Route::delete('/delete-image', 'deleteImage')->name('delete.image');
    });
    // User logs
    Route::prefix('user-logs')->as('user-logs.')->controller(UserLogController::class)->group(function () {
        Route::get('/user/{user_id}', 'indexByUser')->name('by.user');
    });
});
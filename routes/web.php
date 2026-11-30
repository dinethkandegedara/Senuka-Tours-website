<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModulePlaceholderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    // Serve public homepage
    return response()->file(public_path('index.html'));
});

/*
|--------------------------------------------------------------------------
| Custom Admin Authentication Routes (Obscure URL: /control-center-login)
|--------------------------------------------------------------------------
*/
Route::prefix('control-center-login')->group(function () {
    Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});

Route::post('control-center-logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Protected Administration Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('control-center')->middleware(['admin.auth'])->group(function () {
    // Dashboard (All active admins)
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Super Admin Only: Admin User Management
    Route::middleware(['super.admin'])->group(function () {
        Route::resource('users', AdminUserController::class)->names([
            'index' => 'admin.users.index',
            'create' => 'admin.users.create',
            'store' => 'admin.users.store',
            'edit' => 'admin.users.edit',
            'update' => 'admin.users.update',
            'destroy' => 'admin.users.destroy',
        ]);
        Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
    });

    // Permission-Protected Module Route Placeholders (for testing & future CRUD phases)
    Route::get('blog', [ModulePlaceholderController::class, 'blog'])
        ->middleware('module.permission:manage_blog')
        ->name('admin.modules.blog');

    Route::get('tours', [ModulePlaceholderController::class, 'tours'])
        ->middleware('module.permission:manage_tours')
        ->name('admin.modules.tours');

    Route::get('testimonials', [ModulePlaceholderController::class, 'testimonials'])
        ->middleware('module.permission:manage_testimonials')
        ->name('admin.modules.testimonials');
});

<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ServiceTariffController as AdminTariffController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboard;
use App\Http\Controllers\Tenant\DashboardController as TenantDashboard;

Route::get('/', function () {
    if (auth()->check()) {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
    return view('auth.login');
});
Auth::routes(['register' => false]);

// 1. Phân hệ Quản trị viên (Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // UC03 & UC04: Quản lý tài khoản & Phân quyền
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');

    // UC05: Quản lý danh mục dịch vụ & bảng giá
    Route::get('/tariffs', [AdminTariffController::class, 'index'])->name('tariffs.index');
    Route::post('/tariffs', [AdminTariffController::class, 'store'])->name('tariffs.store');
    Route::put('/tariffs/{tariff}', [AdminTariffController::class, 'update'])->name('tariffs.update');
});

// 2. Phân hệ Ban quản lý tòa nhà (Manager)
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboard::class, 'index'])->name('dashboard');
});

// 3. Phân hệ Khách thuê văn phòng (Tenant)
Route::middleware(['auth', 'role:tenant'])->prefix('tenant')->name('tenant.')->group(function () {
    Route::get('/dashboard', [TenantDashboard::class, 'index'])->name('dashboard');
});
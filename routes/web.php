<?php

use App\Http\Controllers\Admin\BudgetCycleController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SectorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Budget\AllocationController;
use App\Http\Controllers\Budget\RevocationController;
use App\Http\Controllers\Budget\TrackingController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('budget')->group(function () {
        Route::get('/allocate', [AllocationController::class, 'index'])->name('budget.allocate');
        Route::post('/allocate', [AllocationController::class, 'store'])->name('budget.allocate.store');
        Route::post('/revoke/{allocation}', [RevocationController::class, 'store'])->name('budget.revoke');
        Route::get('/track/{sector}', [TrackingController::class, 'show'])->middleware('hierarchy')->name('budget.track');
        Route::get('/track/{sector}/json', [TrackingController::class, 'treeJson'])->middleware('hierarchy')->name('budget.track.json');
    });

    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::prefix('admin')->middleware('role:super_admin')->group(function () {
        Route::get('/sectors', [SectorController::class, 'index'])->name('admin.sectors');
        Route::post('/sectors', [SectorController::class, 'store'])->name('admin.sectors.store');
        Route::put('/sectors/{sector}', [SectorController::class, 'update'])->name('admin.sectors.update');
        Route::delete('/sectors/{sector}', [SectorController::class, 'destroy'])->name('admin.sectors.destroy');

        Route::get('/users', [UserController::class, 'index'])->name('admin.users');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::patch('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');

        Route::get('/cycles', [BudgetCycleController::class, 'index'])->name('admin.cycles');
        Route::post('/cycles', [BudgetCycleController::class, 'store'])->name('admin.cycles.store');
        Route::put('/cycles/{cycle}', [BudgetCycleController::class, 'update'])->name('admin.cycles.update');
        Route::post('/cycles/{cycle}/activate', [BudgetCycleController::class, 'activate'])->name('admin.cycles.activate');

        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('admin.reports.export');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

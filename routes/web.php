<?php

use App\Http\Controllers\TicketController;
use App\Http\Controllers\SystemAdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); });

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [TicketController::class, 'dashboard'])->name('dashboard');

    // User only
    Route::get('/user/dashboard', [TicketController::class, 'userDashboard'])->name('user.dashboard');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/response', [TicketController::class, 'addResponse'])->name('tickets.response');
    Route::post('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');
    Route::post('/tickets/{ticket}/rate', [TicketController::class, 'rate'])->name('tickets.rate');

    // Department Admin
    Route::middleware(['dept_admin'])->prefix('dept')->name('dept.')->group(function () {
        Route::get('/dashboard', [TicketController::class, 'deptDashboard'])->name('dashboard');
        Route::post('/tickets/{ticket}/status', [TicketController::class, 'deptUpdateStatus'])->name('tickets.status');
    });

    // System Admin
    Route::middleware(['system_admin'])->prefix('system')->name('system.')->group(function () {
        Route::get('/dashboard', [TicketController::class, 'systemDashboard'])->name('dashboard');
        Route::post('/tickets/{ticket}/status', [TicketController::class, 'systemUpdateStatus'])->name('tickets.status');
        Route::get('/departments', [SystemAdminController::class, 'departments'])->name('departments');
        Route::post('/departments', [SystemAdminController::class, 'createDepartment'])->name('departments.store');
        Route::put('/departments/{department}', [SystemAdminController::class, 'updateDepartment'])->name('departments.update');
        Route::delete('/departments/{department}', [SystemAdminController::class, 'deleteDepartment'])->name('departments.delete');
        Route::get('/users', [SystemAdminController::class, 'users'])->name('users');
        Route::post('/users', [SystemAdminController::class, 'createUser'])->name('users.store');
        Route::put('/users/{user}', [SystemAdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [SystemAdminController::class, 'deleteUser'])->name('users.delete');
    });

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
});

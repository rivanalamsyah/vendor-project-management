<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Dashboard\DashboardController;
use App\Http\Controllers\Web\Vendor\VendorController;
use App\Http\Controllers\Web\Project\ProjectController;
use App\Http\Controllers\Web\Contract\ContractController;
use App\Http\Controllers\Web\Financial\InvoiceController;
use App\Http\Controllers\Web\Procurement\RFQController;
use App\Http\Controllers\Web\Admin\UserManagementController;
use App\Http\Controllers\Web\Admin\RolePermissionController;
use App\Http\Controllers\Web\Admin\SystemSettingsController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Universal Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Basic Resources
    Route::resource('vendors', VendorController::class);
    Route::resource('projects', ProjectController::class);
    Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.update-status');
    Route::resource('contracts', ContractController::class);
    Route::resource('invoices', InvoiceController::class);

    // Procurement (RFQ & Bidding)
    Route::prefix('procurement')->name('procurement.')->group(function () {
        Route::get('/rfq', [RFQController::class, 'rfqIndex'])->name('rfq.index');
        Route::get('/rfq/create', [RFQController::class, 'rfqCreate'])->name('rfq.create');
        Route::post('/rfq', [RFQController::class, 'rfqStore'])->name('rfq.store');
        Route::get('/rfq/{rfq}', [RFQController::class, 'rfqShow'])->name('rfq.show');
        Route::get('/rfq/{rfq}/edit', [RFQController::class, 'rfqEdit'])->name('rfq.edit');
        Route::put('/rfq/{rfq}', [RFQController::class, 'rfqUpdate'])->name('rfq.update');
        
        Route::post('/rfq/{rfq}/bid', [RFQController::class, 'bidSubmit'])->name('bid.submit');
        Route::get('/suppliers', [RFQController::class, 'suppliersIndex'])->name('suppliers.index');
    });

    // Administration & Settings
    Route::prefix('admin')->name('admin.')->middleware('role:super_admin')->group(function () {
        // Users
        Route::resource('users', UserManagementController::class);
        Route::post('/users/{user}/toggle', [UserManagementController::class, 'toggleStatus'])->name('users.toggle');
        
        // Roles
        Route::resource('roles', RolePermissionController::class);

        // Settings
        Route::get('/settings', [SystemSettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SystemSettingsController::class, 'update'])->name('settings.update');
        Route::get('/settings/email', [SystemSettingsController::class, 'email'])->name('settings.email');
        Route::get('/settings/notifications', [SystemSettingsController::class, 'notifications'])->name('settings.notifications');
        Route::get('/settings/api', [SystemSettingsController::class, 'api'])->name('settings.api');

        Route::get('/style-guide', function() {
            return view('admin.style-guide');
        })->name('style-guide');
    });

    // Financial Analytics
    Route::prefix('financial')->name('financial.')->group(function () {
        Route::get('/payments', [App\Http\Controllers\Web\Financial\PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/history', [App\Http\Controllers\Web\Financial\PaymentController::class, 'history'])->name('payments.history');

        Route::get('/reports', [App\Http\Controllers\Web\Financial\FinancialReportController::class, 'index'])->name('reports.index');
    });

    // User Profile (Breeze implementation)
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

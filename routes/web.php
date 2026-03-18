<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AuditLogController;

/*
|--------------------------------------------------------------------------
| Root redirect
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('admin.dashboard'));

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.post');
});
Route::post('logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'check.active'])
    ->group(function () {

    /* ── Dashboard ── */
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* ── Products ── */
    Route::get('products/barcode', [ProductController::class, 'searchByBarcode'])->name('products.barcode');
    Route::get('products/search',  [ProductController::class, 'search'])->name('products.search');
    Route::resource('products', ProductController::class);

    /* ── Categories ── */
    Route::resource('categories', CategoryController::class);

    /* ── Brands ── */
    Route::resource('brands', BrandController::class)->except('show');

    /* ── Suppliers ── */
    Route::resource('suppliers', SupplierController::class);

    /* ── Customers ── */
    Route::resource('customers', CustomerController::class);

    /* ── Purchases ── */
    Route::get('purchases/{purchase}/invoice',  [PurchaseController::class, 'invoice'])->name('purchases.invoice');
    Route::post('purchases/{purchase}/payment', [PurchaseController::class, 'addPayment'])->name('purchases.payment');
    Route::resource('purchases', PurchaseController::class)->except(['edit', 'update', 'destroy']);

    /* ── Sales / POS ── */
    Route::get('sales/pos',             [SaleController::class, 'pos'])->name('sales.pos');
    Route::get('sales/{sale}/invoice',  [SaleController::class, 'invoice'])->name('sales.invoice');
    Route::post('sales/{sale}/return',  [SaleController::class, 'processReturn'])->name('sales.return');
    Route::resource('sales', SaleController::class)->except(['create', 'edit', 'update']);

    /* ── Inventory ── */
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/',           [InventoryController::class, 'index'])->name('index');
        Route::post('adjustment', [InventoryController::class, 'adjustment'])->name('adjustment');
        Route::get('movements',   [InventoryController::class, 'movements'])->name('movements');
        Route::get('low-stock',   [InventoryController::class, 'lowStock'])->name('low-stock');
    });

    /* ── Reports ── */
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('sales',     [ReportController::class, 'salesReport'])->name('sales');
        Route::get('purchases', [ReportController::class, 'purchaseReport'])->name('purchases');
        Route::get('stock',     [ReportController::class, 'stockReport'])->name('stock');
        Route::get('profit',    [ReportController::class, 'profitReport'])->name('profit');
        Route::get('gst',       [ReportController::class, 'gstReport'])->name('gst');
        Route::get('daily',     [ReportController::class, 'dailyReport'])->name('daily');
    });

    /* ── Admin only ── */
    Route::middleware('role:admin')->group(function () {

        /* Users */
        Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
        Route::resource('users', UserController::class)->except('show');

        /* Roles */
        Route::resource('roles', RoleController::class)->except('show');

        /* Audit Logs */
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

        /* Settings */
        Route::get('settings',  [SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});

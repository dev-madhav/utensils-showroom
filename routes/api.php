<?php
// ═══════════════════════════════════
// routes/api.php  — Sanctum API
// ═══════════════════════════════════
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController, ProductApiController, SaleApiController};
use Illuminate\Http\Request;


Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout',  [AuthController::class, 'logout']);
    Route::get('auth/me',       [AuthController::class, 'me']);

    Route::get('products',         [ProductApiController::class, 'index']);
    Route::get('products/search',  [ProductApiController::class, 'search']);
    Route::get('products/{id}',    [ProductApiController::class, 'show']);

    Route::post('sales',           [SaleApiController::class, 'store']);
    Route::get('sales/{id}',       [SaleApiController::class, 'show']);

    Route::get('dashboard/stats',  fn () => response()->json([
        'sales_today'   => \App\Models\Sale::completed()->today()->sum('grand_total'),
        'orders_today'  => \App\Models\Sale::completed()->today()->count(),
        'low_stock'     => \App\Models\Product::lowStock()->count(),
        'stock_value'   => \App\Models\Product::sum(\Illuminate\Support\Facades\DB::raw('stock_quantity * cost_price')),
    ]));
});

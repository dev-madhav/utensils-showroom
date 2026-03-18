<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Product, Sale, SaleItem, Purchase, Customer, Supplier, Setting};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today     = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        /* ── Core KPI Stats ── */
        $stats = [
            'sales_today'          => Sale::completed()->today()->sum('grand_total'),
            'orders_today'         => Sale::completed()->today()->count(),
            'sales_month'          => Sale::completed()->thisMonth()->sum('grand_total'),
            'profit_month'         => $this->monthProfit(),
            'purchase_month'       => Purchase::thisMonth()->sum('grand_total'),
            'stock_value'          => Product::sum(DB::raw('stock_quantity * cost_price')),
            'low_stock_count'      => Product::lowStock()->active()->count(),
            'out_of_stock_count'   => Product::outOfStock()->active()->count(),
            'total_products'       => Product::active()->count(),
            'total_customers'      => Customer::count(),
            'new_customers_month'  => Customer::whereMonth('created_at', now()->month)->count(),
            'pending_dues'         => Purchase::where('payment_status', '!=', 'paid')->sum('due_amount'),
        ];

        /* ── Monthly Sales (12 months) ── */
        $monthlySales = Sale::selectRaw(
                'DATE_FORMAT(sale_date,"%Y-%m") as month,
                 SUM(grand_total) as revenue,
                 SUM(grand_total - total_gst) as net,
                 COUNT(*) as orders'
            )
            ->completed()
            ->where('sale_date', '>=', Carbon::now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        /* ── Low Stock Products ── */
        $lowStockProducts = Product::with(['category', 'brand'])
            ->lowStock()->active()
            ->orderBy('stock_quantity')
            ->limit(8)
            ->get();

        /* ── Recent Sales ── */
        $recentSales = Sale::with(['customer', 'createdBy'])
            ->latest('sale_date')
            ->limit(8)
            ->get();

        /* ── Top Products (this month) ── */
        $topProducts = SaleItem::with('product')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.sale_date', '>=', $thisMonth)
            ->where('sales.status', 'completed')
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(total) as total_revenue')
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        /* ── Category Sales Breakdown ── */
        $categorySales = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('sales.sale_date', '>=', $thisMonth)
            ->where('sales.status', 'completed')
            ->selectRaw('categories.name, SUM(sale_items.total) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        return view('admin.dashboard.index', compact(
            'stats', 'monthlySales', 'lowStockProducts',
            'recentSales', 'topProducts', 'categorySales'
        ));
    }

    private function monthProfit(): float
    {
        return SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->whereMonth('sales.sale_date', now()->month)
            ->whereYear('sales.sale_date', now()->year)
            ->sum(DB::raw('(sale_items.selling_price - sale_items.cost_price) * sale_items.quantity'));
    }
}

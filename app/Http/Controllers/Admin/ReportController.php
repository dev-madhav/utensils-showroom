<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Sale, SaleItem, Purchase, Product, Customer, Category};
use App\Exports\{SalesReportExport, StockReportExport, PurchaseReportExport};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /* ── Sales Report ── */
    public function salesReport(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $sales = Sale::with(['customer', 'createdBy'])
            ->completed()
            ->whereBetween('sale_date', [$from, $to])
            ->latest('sale_date')
            ->get();

        $summary = [
            'total_orders'   => $sales->count(),
            'total_sales'    => $sales->sum('grand_total'),
            'total_gst'      => $sales->sum('total_gst'),
            'total_discount' => $sales->sum('total_discount'),
            'total_profit'   => $sales->sum(fn ($s) => $s->profit),
            'avg_order'      => $sales->count() ? $sales->avg('grand_total') : 0,
            'cash_sales'     => $sales->where('payment_method', 'cash')->sum('grand_total'),
            'upi_sales'      => $sales->where('payment_method', 'upi')->sum('grand_total'),
            'card_sales'     => $sales->where('payment_method', 'card')->sum('grand_total'),
        ];

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.sales-pdf', compact('sales', 'summary', 'from', 'to'))
                      ->setPaper('A4', 'landscape');
            return $pdf->download("Sales-Report-{$from->format('d-m-Y')}-{$to->format('d-m-Y')}.pdf");
        }
        if ($request->export === 'excel') {
            return Excel::download(
                new SalesReportExport($from, $to),
                "sales-report-{$from->format('Y-m-d')}.xlsx"
            );
        }

        return view('admin.reports.sales', compact('sales', 'summary', 'from', 'to'));
    }

    /* ── Purchase Report ── */
    public function purchaseReport(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $purchases = Purchase::with(['supplier', 'createdBy'])
            ->whereBetween('purchase_date', [$from, $to])
            ->latest('purchase_date')
            ->get();

        $summary = [
            'total_orders'  => $purchases->count(),
            'total_amount'  => $purchases->sum('grand_total'),
            'total_gst'     => $purchases->sum('total_gst'),
            'total_paid'    => $purchases->sum('paid_amount'),
            'total_due'     => $purchases->sum('due_amount'),
        ];

        if ($request->export === 'excel') {
            return Excel::download(new PurchaseReportExport($from, $to), 'purchase-report.xlsx');
        }
        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.purchase-pdf', compact('purchases', 'summary', 'from', 'to'))
                      ->setPaper('A4', 'landscape');
            return $pdf->download("Purchase-Report.pdf");
        }

        return view('admin.reports.purchases', compact('purchases', 'summary', 'from', 'to'));
    }

    /* ── Stock Report ── */
    public function stockReport(Request $request)
    {
        $query = Product::with(['category', 'brand'])->active();
        if ($request->category_id) $query->where('category_id', $request->category_id);
        if ($request->stock === 'low')  $query->lowStock();
        if ($request->stock === 'out')  $query->outOfStock();

        $products   = $query->orderBy('category_id')->orderBy('name')->paginate(25)->withQueryString();
        $categories = Category::active()->get(['id', 'name']);
        $stockValue = Product::active()->sum(DB::raw('stock_quantity * cost_price'));

        if ($request->export === 'excel') {
            return Excel::download(new StockReportExport, 'stock-report.xlsx');
        }
        if ($request->export === 'pdf') {
            $allProducts = Product::with(['category', 'brand'])->active()->get();
            $pdf = Pdf::loadView('admin.reports.stock-pdf', compact('allProducts', 'stockValue'))
                      ->setPaper('A4', 'portrait');
            return $pdf->download('Stock-Report.pdf');
        }

        return view('admin.reports.stock', compact('products', 'categories', 'stockValue'));
    }

    /* ── Profit Report ── */
    public function profitReport(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $data = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('sales.status', 'completed')
            ->whereBetween('sales.sale_date', [$from, $to])
            ->selectRaw('
                categories.name   AS category_name,
                products.name     AS product_name,
                products.sku,
                SUM(sale_items.quantity)                                                AS total_qty,
                SUM(sale_items.cost_price * sale_items.quantity)                       AS total_cost,
                SUM(sale_items.total)                                                  AS total_revenue,
                SUM((sale_items.selling_price - sale_items.cost_price) * sale_items.quantity) AS profit
            ')
            ->groupBy('categories.id', 'categories.name', 'products.id', 'products.name', 'products.sku')
            ->orderByDesc('profit')
            ->get();

        $summary = [
            'total_revenue' => $data->sum('total_revenue'),
            'total_cost'    => $data->sum('total_cost'),
            'total_profit'  => $data->sum('profit'),
            'margin'        => $data->sum('total_revenue') > 0
                ? round(($data->sum('profit') / $data->sum('total_revenue')) * 100, 2) : 0,
        ];

        // Group by category for chart
        $categoryProfit = $data->groupBy('category_name')->map(fn ($g) => [
            'revenue' => $g->sum('total_revenue'),
            'profit'  => $g->sum('profit'),
        ]);

        return view('admin.reports.profit', compact('data', 'summary', 'categoryProfit', 'from', 'to'));
    }

    /* ── GST Report ── */
    public function gstReport(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $gstData = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.status', 'completed')
            ->whereBetween('sales.sale_date', [$from, $to])
            ->selectRaw('
                sale_items.gst_percent,
                products.hsn_code,
                SUM(sale_items.subtotal - sale_items.discount_amount)  AS taxable_value,
                SUM(CASE WHEN sales.is_interstate = 0 THEN sale_items.gst_amount/2 ELSE 0 END) AS cgst,
                SUM(CASE WHEN sales.is_interstate = 0 THEN sale_items.gst_amount/2 ELSE 0 END) AS sgst,
                SUM(CASE WHEN sales.is_interstate = 1 THEN sale_items.gst_amount    ELSE 0 END) AS igst,
                SUM(sale_items.gst_amount)                             AS total_gst
            ')
            ->groupBy('sale_items.gst_percent', 'products.hsn_code')
            ->orderBy('sale_items.gst_percent')
            ->get();

        $totals = [
            'taxable' => $gstData->sum('taxable_value'),
            'cgst'    => $gstData->sum('cgst'),
            'sgst'    => $gstData->sum('sgst'),
            'igst'    => $gstData->sum('igst'),
            'total'   => $gstData->sum('total_gst'),
        ];

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.gst-pdf', compact('gstData', 'totals', 'from', 'to'))
                      ->setPaper('A4');
            return $pdf->download("GST-Report-{$from->format('M-Y')}.pdf");
        }

        return view('admin.reports.gst', compact('gstData', 'totals', 'from', 'to'));
    }

    /* ── Daily Report ── */
    public function dailyReport(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $sales     = Sale::with(['customer', 'items'])->completed()->whereDate('sale_date', $date)->get();
        $purchases = Purchase::with('supplier')->whereDate('purchase_date', $date)->get();

        $summary = [
            'sales_total'     => $sales->sum('grand_total'),
            'sales_count'     => $sales->count(),
            'purchase_total'  => $purchases->sum('grand_total'),
            'purchase_count'  => $purchases->count(),
            'cash_collected'  => $sales->where('payment_method', 'cash')->sum('paid_amount'),
            'total_gst'       => $sales->sum('total_gst'),
        ];

        return view('admin.reports.daily', compact('sales', 'purchases', 'summary', 'date'));
    }

    /* ── Customer Report ── */
    public function customerReport(Request $request)
    {
        [$from, $to] = $this->dateRange($request);

        $customers = Customer::withCount(['sales as order_count' => fn ($q) =>
                $q->completed()->whereBetween('sale_date', [$from, $to])
            ])
            ->withSum(['sales as total_spent' => fn ($q) =>
                $q->completed()->whereBetween('sale_date', [$from, $to])
            ], 'grand_total')
            ->having('order_count', '>', 0)
            ->orderByDesc('total_spent')
            ->paginate(20);

        return view('admin.reports.customers', compact('customers', 'from', 'to'));
    }

    /* ── Helpers ── */
    private function dateRange(Request $request): array
    {
        $from = $request->from_date
            ? Carbon::parse($request->from_date)->startOfDay()
            : Carbon::now()->startOfMonth();
        $to = $request->to_date
            ? Carbon::parse($request->to_date)->endOfDay()
            : Carbon::now()->endOfDay();
        return [$from, $to];
    }
}

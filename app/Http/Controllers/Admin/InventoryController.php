<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function index(Request $request)
    {
        // Summary stats for top cards
        $summary = [
            'total_products' => Product::where('status', 'active')->count(),
            'low_stock'      => Product::where('status', 'active')
                                    ->whereColumn('stock_quantity', '<=', 'min_stock_alert')
                                    ->where('stock_quantity', '>', 0)
                                    ->count(),
            'out_of_stock'   => Product::where('status', 'active')
                                    ->where('stock_quantity', '<=', 0)
                                    ->count(),
            'stock_value'    => Product::where('status', 'active')
                                    ->sum(DB::raw('stock_quantity * cost_price')),
            'stock_selling'  => Product::where('status', 'active')
                                    ->sum(DB::raw('stock_quantity * selling_price')),
        ];

        // Low stock and out of stock products
        $lowStockProducts = Product::with('category')
            ->where('status', 'active')
            ->whereColumn('stock_quantity', '<=', 'min_stock_alert')
            ->orderBy('stock_quantity', 'asc')
            ->get();

        // Recent stock movements
        $movements = StockMovement::with(['product', 'createdBy'])
            ->latest()
            ->paginate(15);

        return view('admin.inventory.index', compact(
            'summary',
            'lowStockProducts',
            'movements'
        ));
    }

    public function adjustment(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|numeric|min:0.001',
            'type'       => 'required|in:add,subtract,set',
            'notes'      => 'required|string|max:500',
        ]);

        $product = Product::findOrFail($request->product_id);

        $this->stockService->adjust(
            $product,
            $request->quantity,
            $request->type,
            $request->notes
        );

        return back()->with('success', "Stock adjusted for \"{$product->name}\" successfully.");
    }

    public function movements(Request $request)
    {
        $query = StockMovement::with(['product.category', 'createdBy'])->latest();

        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->direction) {
            $query->where('direction', $request->direction);
        }
        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $movements = $query->paginate(20)->withQueryString();
        $products  = Product::active()->orderBy('name')->get(['id', 'name', 'sku']);

        return view('admin.inventory.movements', compact('movements', 'products'));
    }

    public function lowStock()
    {
        $products = Product::with('category')
            ->where('status', 'active')
            ->whereColumn('stock_quantity', '<=', 'min_stock_alert')
            ->orderBy('stock_quantity', 'asc')
            ->paginate(20);

        return view('admin.inventory.low-stock', compact('products'));
    }
}

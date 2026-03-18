<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Product, Category, Brand, StockMovement, AuditLog};
use App\Services\BarcodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand'])->latest();

        if ($s = $request->search) {
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('sku', 'like', "%$s%")
                  ->orWhere('barcode', 'like', "%$s%");
            });
        }
        if ($request->category_id) $query->where('category_id', $request->category_id);
        if ($request->brand_id)    $query->where('brand_id', $request->brand_id);
        if ($request->status)      $query->where('status', $request->status);
        if ($request->stock === 'low')  $query->lowStock();
        if ($request->stock === 'out')  $query->outOfStock();

        $products   = $query->paginate(20)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();
        $brands     = Brand::active()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        $brands     = Brand::active()->orderBy('name')->get();
        $gstRates   = config('showroom.gst_rates');
        $units      = config('showroom.units');
        return view('admin.products.create', compact('categories', 'brands', 'gstRates', 'units'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'category_id'     => 'required|exists:categories,id',
            'brand_id'        => 'nullable|exists:brands,id',
            'sku'             => 'nullable|unique:products,sku',
            'barcode'         => 'nullable|unique:products,barcode',
            'cost_price'      => 'required|numeric|min:0',
            'selling_price'   => 'required|numeric|min:0',
            'mrp'             => 'nullable|numeric|min:0',
            'gst_percent'     => 'required|in:0,5,12,18,28',
            'hsn_code'        => 'nullable|string|max:20',
            'unit'            => 'required|string',
            'min_stock_alert' => 'required|integer|min:0',
            'opening_stock'   => 'nullable|integer|min:0',
            'description'     => 'nullable|string',
            'status'          => 'required|in:active,inactive',
            'is_featured'     => 'nullable|boolean',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug']          = Str::slug($data['name']) . '-' . Str::random(4);
        $data['sku']           = $data['sku'] ?? Product::generateSku();
        $data['stock_quantity'] = $request->opening_stock ?? 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        unset($data['opening_stock']);

        DB::transaction(function () use ($data, $request) {
            $product = Product::create($data);

            if ($request->opening_stock > 0) {
                StockMovement::create([
                    'product_id'      => $product->id,
                    'created_by'      => auth()->id(),
                    'type'            => 'opening',
                    'direction'       => 'in',
                    'quantity'        => $request->opening_stock,
                    'before_quantity' => 0,
                    'after_quantity'  => $request->opening_stock,
                    'notes'           => 'Opening stock entry',
                ]);
            }
            AuditLog::log('product.created', $product, [], $product->toArray());
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'brand', 'stockMovements.createdBy']);
        $salesData = $product->saleItems()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->selectRaw('SUM(quantity) as total_qty, SUM(total) as total_revenue, COUNT(DISTINCT sale_id) as order_count')
            ->first();
        return view('admin.products.show', compact('product', 'salesData'));
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->orderBy('name')->get();
        $brands     = Brand::active()->orderBy('name')->get();
        $gstRates   = config('showroom.gst_rates');
        $units      = config('showroom.units');
        return view('admin.products.edit', compact('product', 'categories', 'brands', 'gstRates', 'units'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'category_id'     => 'required|exists:categories,id',
            'brand_id'        => 'nullable|exists:brands,id',
            'sku'             => "nullable|unique:products,sku,{$product->id}",
            'barcode'         => "nullable|unique:products,barcode,{$product->id}",
            'cost_price'      => 'required|numeric|min:0',
            'selling_price'   => 'required|numeric|min:0',
            'mrp'             => 'nullable|numeric|min:0',
            'gst_percent'     => 'required|in:0,5,12,18,28',
            'hsn_code'        => 'nullable|string|max:20',
            'unit'            => 'required|string',
            'min_stock_alert' => 'required|integer|min:0',
            'description'     => 'nullable|string',
            'status'          => 'required|in:active,inactive',
            'is_featured'     => 'nullable|boolean',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $old = $product->toArray();

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        AuditLog::log('product.updated', $product, $old, $product->fresh()->toArray());

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        if ($product->saleItems()->exists() || $product->purchaseItems()->exists()) {
            return back()->with('error', 'Cannot delete product with transaction history.');
        }
        if ($product->image) Storage::disk('public')->delete($product->image);
        AuditLog::log('product.deleted', $product);
        $product->delete();
        return back()->with('success', 'Product deleted successfully.');
    }

    /* ── AJAX: barcode / SKU search for POS ── */
    public function searchByBarcode(Request $request)
    {
        $product = Product::with('category')
            ->where('barcode', $request->q)
            ->orWhere('sku', $request->q)
            ->active()
            ->first();

        if (! $product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        return response()->json([
            'id'            => $product->id,
            'name'          => $product->name,
            'sku'           => $product->sku,
            'barcode'       => $product->barcode,
            'selling_price' => (float) $product->selling_price,
            'cost_price'    => (float) $product->cost_price,
            'gst_percent'   => (float) $product->gst_percent,
            'stock'         => $product->stock_quantity,
            'unit'          => $product->unit,
            'image'         => $product->image_url,
            'category'      => $product->category->name,
        ]);
    }

    /* ── AJAX: search products by name ── */
    public function search(Request $request)
    {
        $products = Product::with('category')
            ->active()
            ->where('name', 'like', "%{$request->q}%")
            ->orWhere('sku', 'like', "%{$request->q}%")
            ->limit(10)
            ->get(['id', 'name', 'sku', 'selling_price', 'gst_percent', 'stock_quantity', 'unit', 'image']);

        return response()->json($products);
    }
}

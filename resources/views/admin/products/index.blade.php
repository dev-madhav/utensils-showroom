@extends('layouts.admin')
@section('title', 'Products')
@section('page-title', 'Product Management')

@section('content')
@include('partials._alerts')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap gap-2 align-items-center">
        <h6 class="mb-0 me-auto fw-semibold">All Products</h6>
        <a href="{{ route('admin.products.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Add Product
        </a>
    </div>

    {{-- Filters --}}
    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="Name, SKU, barcode…">
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id ? 'selected':'' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="brand_id" class="form-select form-select-sm">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ request('brand_id')==$brand->id ? 'selected':'' }}>
                        {{ $brand->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="stock" class="form-select form-select-sm">
                    <option value="">All Stock</option>
                    <option value="low" {{ request('stock')=='low' ? 'selected':'' }}>Low Stock</option>
                    <option value="out" {{ request('stock')=='out' ? 'selected':'' }}>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-1">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="active"   {{ request('status')=='active'   ? 'selected':'' }}>Active</option>
                    <option value="inactive" {{ request('status')=='inactive' ? 'selected':'' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:50px"></th>
                        <th>Product</th>
                        <th>Category / Brand</th>
                        <th>SKU</th>
                        <th>Stock</th>
                        <th>Cost</th>
                        <th>Sell Price</th>
                        <th>GST</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <img src="{{ $product->image_url }}" width="40" height="40"
                             class="rounded object-fit-cover border" style="object-fit:cover">
                    </td>
                    <td>
                        <div class="fw-semibold small">{{ $product->name }}</div>
                        @if($product->barcode)
                        <div class="text-muted" style="font-size:10px">
                            <i class="bi bi-upc me-1"></i>{{ $product->barcode }}
                        </div>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-secondary">{{ $product->category->name }}</span>
                        @if($product->brand)
                        <div class="text-muted" style="font-size:11px">{{ $product->brand->name }}</div>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $product->sku }}</td>
                    <td>
                        <span class="fw-semibold {{ $product->stock_quantity <= 0 ? 'text-danger' : ($product->is_low_stock ? 'text-warning' : 'text-success') }}">
                            {{ $product->stock_quantity }}
                        </span>
                        <span class="text-muted small"> {{ $product->unit }}</span>
                        {!! $product->stock_status_label !!}
                    </td>
                    <td>₹{{ number_format($product->cost_price, 2) }}</td>
                    <td>
                        <strong>₹{{ number_format($product->selling_price, 2) }}</strong>
                        @if($product->mrp > $product->selling_price)
                        <div class="text-muted text-decoration-line-through" style="font-size:10px">
                            ₹{{ number_format($product->mrp, 2) }}
                        </div>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-info-subtle text-info border border-info">
                            {{ $product->gst_percent }}%
                        </span>
                    </td>
                    <td>
                        @if($product->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                        @if($product->is_featured)
                            <span class="badge bg-warning text-dark" title="Featured">⭐</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted py-5">
                        <i class="bi bi-box-seam fs-1 d-block mb-3 opacity-25"></i>
                        No products found. <a href="{{ route('admin.products.create') }}">Add your first product</a>.
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} products
            </div>
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection

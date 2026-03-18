@extends('layouts.admin')
@section('title','Stock Report')
@section('page-title','Stock Report')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 text-primary">{{ $summary['total_products'] }}</div>
            <div class="text-muted small">Active Products</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 text-warning">{{ $summary['low_stock'] }}</div>
            <div class="text-muted small">Low Stock</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 text-success">₹{{ number_format($summary['stock_value'],0) }}</div>
            <div class="text-muted small">Stock Value (Cost)</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 text-info">₹{{ number_format($summary['stock_selling'],0) }}</div>
            <div class="text-muted small">Selling Value</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex gap-2 align-items-center">
        <span class="fw-semibold me-auto">Stock Report</span>
        <form method="GET" class="d-flex gap-2">
            <select name="category_id" class="form-select form-select-sm" style="width:160px">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected':'' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="stock" class="form-select form-select-sm" style="width:130px">
                <option value="">All Stock</option>
                <option value="low" {{ request('stock')=='low' ? 'selected':'' }}>Low Stock</option>
                <option value="out" {{ request('stock')=='out' ? 'selected':'' }}>Out of Stock</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <button type="submit" name="export" value="excel" class="btn btn-success btn-sm">
                <i class="bi bi-file-excel"></i> Excel
            </button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0 data-table">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Product</th><th>SKU</th><th>Category</th><th>Brand</th>
                    <th>Stock</th><th>Unit</th><th>Min Alert</th><th>Status</th>
                    <th>Cost Price</th><th>Sell Price</th><th>Stock Value</th>
                </tr>
            </thead>
            <tbody>
            @foreach($products as $i => $p)
            <tr>
                <td>{{ ($products->currentPage()-1)*$products->perPage()+$i+1 }}</td>
                <td class="fw-semibold small">{{ $p->name }}</td>
                <td class="text-muted small">{{ $p->sku }}</td>
                <td><span class="badge bg-secondary">{{ $p->category->name }}</span></td>
                <td>{{ $p->brand?->name ?? '-' }}</td>
                <td>
                    <strong class="{{ $p->stock_quantity <= 0 ? 'text-danger' : ($p->is_low_stock ? 'text-warning' : '') }}">
                        {{ $p->stock_quantity }}
                    </strong>
                </td>
                <td>{{ $p->unit }}</td>
                <td>{{ $p->min_stock_alert }}</td>
                <td>{!! $p->stock_status_label !!}</td>
                <td>₹{{ number_format($p->cost_price,2) }}</td>
                <td>₹{{ number_format($p->selling_price,2) }}</td>
                <td class="fw-semibold">₹{{ number_format($p->stock_quantity * $p->cost_price,2) }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $products->links() }}</div>
</div>
@endsection

{{-- ═══════════════════════════════════════════════════
    resources/views/admin/products/index.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Products')
@section('page-title','Product Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="text-muted small">{{ $products->total() }} products found</span>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Product
    </a>
</div>

{{-- Filters --}}
<div class="table-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name / SKU / barcode" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="category_id" class="form-select form-select-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="stock" class="form-select form-select-sm">
                <option value="">All Stock</option>
                <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low Stock</option>
                <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Product</th><th>Category</th><th>SKU</th>
                    <th>Cost</th><th>Price</th><th>GST</th>
                    <th>Stock</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $product->image_url }}" width="40" height="40" class="rounded" style="object-fit:cover">
                        <div>
                            <div class="fw-semibold">{{ Str::limit($product->name, 30) }}</div>
                            <small class="text-muted">{{ $product->brand?->name ?? '—' }}</small>
                        </div>
                    </div>
                </td>
                <td><span class="badge bg-light text-dark border">{{ $product->category->name }}</span></td>
                <td><code class="small">{{ $product->sku }}</code></td>
                <td>{{ rupees($product->cost_price) }}</td>
                <td class="fw-semibold">{{ rupees($product->selling_price) }}</td>
                <td>{{ $product->gst_percent }}%</td>
                <td>
                    {!! stock_badge($product->stock_quantity, $product->min_stock_alert) !!}
                    <div><small class="text-muted">{{ $product->stock_quantity }} {{ $product->unit }}</small></div>
                </td>
                <td>
                    <span class="badge {{ $product->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($product->status) }}
                    </span>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <button class="btn btn-outline-danger" title="Delete"
                            onclick="if(confirm('Delete {{ addslashes($product->name) }}?')) document.getElementById('del-{{ $product->id }}').submit()">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <form id="del-{{ $product->id }}" method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-none">
                        @csrf @method('DELETE')
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="text-center text-muted py-5">
                <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-25"></i>No products found.
            </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-between align-items-center">
        <small class="text-muted">Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }}</small>
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection


{{-- ═══════════════════════════════════════════════════
    resources/views/admin/products/create.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Add Product')
@section('page-title','Add New Product')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Basic Info --}}
            <div class="form-card mb-3">
                <div class="form-section-title">Basic Information</div>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" class="form-control" value="{{ old('sku') }}"
                            placeholder="Auto-generated">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select select2 @error('category_id') is-invalid @enderror" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Brand</label>
                        <select name="brand_id" class="form-select select2">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Barcode</label>
                        <input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}" placeholder="EAN/UPC barcode">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Unit <span class="text-danger">*</span></label>
                        <select name="unit" class="form-select" required>
                            @foreach($units as $unit)
                            <option value="{{ $unit }}" {{ old('unit') === $unit ? 'selected' : '' }}>{{ strtoupper($unit) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">HSN Code</label>
                        <input type="text" name="hsn_code" class="form-control" value="{{ old('hsn_code') }}" placeholder="e.g. 7323">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Pricing & GST --}}
            <div class="form-card mb-3">
                <div class="form-section-title">Pricing & GST</div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Cost Price (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="cost_price" class="form-control" step="0.01" min="0"
                            value="{{ old('cost_price', 0) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Selling Price (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="selling_price" class="form-control" step="0.01" min="0"
                            value="{{ old('selling_price', 0) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">MRP (₹)</label>
                        <input type="number" name="mrp" class="form-control" step="0.01" min="0"
                            value="{{ old('mrp', 0) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">GST % <span class="text-danger">*</span></label>
                        <select name="gst_percent" class="form-select" required>
                            @foreach($gstRates as $rate)
                            <option value="{{ $rate }}" {{ old('gst_percent', 18) == $rate ? 'selected' : '' }}>{{ $rate }}%</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Stock --}}
            <div class="form-card mb-3">
                <div class="form-section-title">Stock Settings</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Opening Stock</label>
                        <input type="number" name="opening_stock" class="form-control" min="0" value="{{ old('opening_stock', 0) }}">
                        <div class="form-text">Initial stock quantity on hand</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Low Stock Alert <span class="text-danger">*</span></label>
                        <input type="number" name="min_stock_alert" class="form-control" min="0"
                            value="{{ old('min_stock_alert', 10) }}" required>
                        <div class="form-text">Alert when stock falls below this</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active"   {{ old('status') !== 'inactive' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                                id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Featured Product</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        {{-- Image Upload --}}
        <div class="form-card mb-3">
            <div class="form-section-title">Product Image</div>
            <div class="border-2 border-dashed border rounded-3 p-4 text-center" id="imageDropZone">
                <img id="imagePreview" src="{{ asset('images/no-product.png') }}"
                    class="img-fluid mb-3 rounded" style="max-height:180px;object-fit:contain">
                <label class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-upload me-1"></i>Choose Image
                    <input type="file" name="image" accept="image/*" class="d-none" id="imageInput"
                        onchange="previewImage(this)">
                </label>
                <div class="form-text mt-2">JPG, PNG, WebP · Max 2MB</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('imagePreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@extends('layouts.admin')
@section('title','Edit Product')
@section('page-title','Edit Product')

@section('content')
@include('partials._alerts')

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Product Information</span>
                <span class="badge bg-secondary">SKU: {{ $product->sku }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id',$product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Brand</label>
                        <select name="brand_id" class="form-select">
                            <option value="">— No Brand —</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id',$product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SKU</label>
                        <input type="text" name="sku" value="{{ old('sku',$product->sku) }}"
                               class="form-control @error('sku') is-invalid @enderror">
                        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Barcode</label>
                        <input type="text" name="barcode" value="{{ old('barcode',$product->barcode) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">HSN Code</label>
                        <input type="text" name="hsn_code" value="{{ old('hsn_code',$product->hsn_code) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                        <select name="unit" class="form-select" required>
                            @foreach($units as $unit)
                            <option value="{{ $unit }}" {{ old('unit',$product->unit) == $unit ? 'selected' : '' }}>{{ strtoupper($unit) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">GST % <span class="text-danger">*</span></label>
                        <select name="gst_percent" class="form-select" required>
                            @foreach($gstRates as $rate)
                            <option value="{{ $rate }}" {{ old('gst_percent',$product->gst_percent) == $rate ? 'selected' : '' }}>{{ $rate }}%</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description',$product->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Pricing</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Cost Price (₹)</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="cost_price" value="{{ old('cost_price',$product->cost_price) }}" class="form-control" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Selling Price (₹)</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="selling_price" value="{{ old('selling_price',$product->selling_price) }}" class="form-control" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">MRP (₹)</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="mrp" value="{{ old('mrp',$product->mrp) }}" class="form-control" step="0.01" min="0">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Stock</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Current Stock</label>
                        <input type="text" value="{{ $product->stock_quantity }} {{ $product->unit }}" class="form-control" readonly>
                        <div class="form-text">Use <a href="{{ route('admin.inventory.index') }}">Stock Adjustment</a> to change stock.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Low Stock Alert</label>
                        <input type="number" name="min_stock_alert" value="{{ old('min_stock_alert',$product->min_stock_alert) }}" class="form-control" min="0">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Product Image</div>
            <div class="card-body text-center">
                <div class="border rounded-3 p-2 mb-3 bg-light" style="min-height:160px;display:flex;align-items:center;justify-content:center;">
                    <img id="img-preview" src="{{ $product->image_url }}" class="img-fluid rounded" style="max-height:150px;">
                </div>
                <input type="file" name="image" id="image-input" class="form-control form-control-sm" accept="image/*">
                <div class="form-text">Leave blank to keep current image</div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Status</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="active"   {{ old('status',$product->status) == 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status',$product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                           id="is_featured" {{ old('is_featured',$product->is_featured) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">Featured Product</label>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle-fill me-2"></i>Update Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('image-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('img-preview').src = e.target.result;
        reader.readAsDataURL(file);
    }
});
</script>
@endpush

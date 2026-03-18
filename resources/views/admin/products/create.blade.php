@extends('layouts.admin')
@section('title','Add Product')
@section('page-title','Add New Product')

@section('content')
@include('partials._alerts')

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-3">

    {{-- ── Left Column ── --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Product Information</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g. Prestige Pressure Cooker 5L" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">— Select Category —</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Brand</label>
                        <select name="brand_id" class="form-select">
                            <option value="">— No Brand —</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">SKU</label>
                        <input type="text" name="sku" value="{{ old('sku') }}"
                               class="form-control @error('sku') is-invalid @enderror"
                               placeholder="Auto-generated if blank">
                        @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Barcode</label>
                        <input type="text" name="barcode" value="{{ old('barcode') }}"
                               class="form-control" placeholder="Scan or enter barcode">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">HSN Code</label>
                        <input type="text" name="hsn_code" value="{{ old('hsn_code') }}"
                               class="form-control" placeholder="e.g. 7323">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                        <select name="unit" class="form-select" required>
                            @foreach($units as $unit)
                            <option value="{{ $unit }}" {{ old('unit','pcs') == $unit ? 'selected' : '' }}>
                                {{ strtoupper($unit) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">GST % <span class="text-danger">*</span></label>
                        <select name="gst_percent" class="form-select" required>
                            @foreach($gstRates as $rate)
                            <option value="{{ $rate }}" {{ old('gst_percent',18) == $rate ? 'selected' : '' }}>
                                {{ $rate }}%
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="3" class="form-control"
                                  placeholder="Product description...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pricing --}}
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Pricing</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Cost Price (₹) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="cost_price" value="{{ old('cost_price') }}"
                                   class="form-control @error('cost_price') is-invalid @enderror"
                                   step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Selling Price (₹) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="selling_price" value="{{ old('selling_price') }}"
                                   class="form-control @error('selling_price') is-invalid @enderror"
                                   step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">MRP (₹)</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="mrp" value="{{ old('mrp') }}"
                                   class="form-control" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-info py-2 px-3 mb-0 small" id="margin-info">
                            Enter cost and selling price to see profit margin.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stock --}}
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Stock Settings</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Opening Stock</label>
                        <input type="number" name="opening_stock" value="{{ old('opening_stock',0) }}"
                               class="form-control" min="0">
                        <div class="form-text">Initial stock quantity</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Low Stock Alert <span class="text-danger">*</span></label>
                        <input type="number" name="min_stock_alert" value="{{ old('min_stock_alert',10) }}"
                               class="form-control" min="0" required>
                        <div class="form-text">Alert when stock falls below this</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Right Column ── --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Product Image</div>
            <div class="card-body text-center">
                <div class="border rounded-3 p-3 mb-3 bg-light" style="min-height:180px;display:flex;align-items:center;justify-content:center;">
                    <img id="img-preview" src="{{ asset('images/no-product.png') }}"
                         class="img-fluid rounded" style="max-height:160px;">
                </div>
                <input type="file" name="image" id="image-input" class="form-control form-control-sm"
                       accept="image/jpeg,image/png,image/webp">
                <div class="form-text">JPG, PNG or WebP. Max 2MB.</div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Status & Options</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="active"   {{ old('status','active') == 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                           id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">Featured Product</label>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 mt-3">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check-circle-fill me-2"></i>Save Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-2"></i>Cancel
            </a>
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

function updateMargin() {
    const cost   = parseFloat(document.querySelector('[name=cost_price]').value) || 0;
    const sell   = parseFloat(document.querySelector('[name=selling_price]').value) || 0;
    const info   = document.getElementById('margin-info');
    if (cost > 0 && sell > 0) {
        const profit = sell - cost;
        const margin = ((profit / sell) * 100).toFixed(1);
        const cls    = profit >= 0 ? 'info' : 'danger';
        info.className = `alert alert-${cls} py-2 px-3 mb-0 small`;
        info.innerHTML = `Profit: <strong>₹${profit.toFixed(2)}</strong> &nbsp;|&nbsp; Margin: <strong>${margin}%</strong>`;
    }
}
document.querySelector('[name=cost_price]').addEventListener('input', updateMargin);
document.querySelector('[name=selling_price]').addEventListener('input', updateMargin);
</script>
@endpush

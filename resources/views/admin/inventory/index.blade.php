@extends('layouts.admin')
@section('title','Inventory')
@section('page-title','Stock Management')

@section('content')
@include('partials._alerts')

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-2 fw-bold text-primary">
                {{ $summary['total_products'] ?? 0 }}
            </div>
            <div class="text-muted small">Total Products</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-2 fw-bold text-warning">
                {{ $summary['low_stock'] ?? 0 }}
            </div>
            <div class="text-muted small">Low Stock</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-2 fw-bold text-danger">
                {{ $summary['out_of_stock'] ?? 0 }}
            </div>
            <div class="text-muted small">Out of Stock</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fs-2 fw-bold text-success">
                ₹{{ number_format($summary['stock_value'] ?? 0, 0) }}
            </div>
            <div class="text-muted small">Stock Value</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Stock Adjustment Form --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Stock Adjustment</div>
            <div class="card-body">
                <form action="{{ route('admin.inventory.adjustment') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Product <span class="text-danger">*</span></label>
                    <input type="text" id="adj-search" class="form-control" placeholder="Search product...">
                    <input type="hidden" name="product_id" id="adj-product-id">
                    <div id="adj-current" class="mt-1 text-muted small"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Adjustment Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select" required>
                        <option value="add">Add Stock (In)</option>
                        <option value="subtract">Remove Stock (Out)</option>
                        <option value="set">Set Exact Quantity</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="quantity" class="form-control" min="0.001" step="0.001" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Reason / Notes <span class="text-danger">*</span></label>
                    <textarea name="notes" class="form-control" rows="2" required
                              placeholder="Reason for adjustment..."></textarea>
                </div>
                <button type="submit" class="btn btn-warning w-100 fw-semibold">
                    <i class="bi bi-sliders me-2"></i>Apply Adjustment
                </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Low Stock Alert --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold text-warning">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>Low Stock & Out of Stock
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Product</th><th>Category</th><th>Stock</th><th>Min</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach($lowStockProducts as $p)
                    <tr>
                        <td>
                            <div class="fw-semibold small">{{ $p->name }}</div>
                            <div class="text-muted" style="font-size:10px">{{ $p->sku }}</div>
                        </td>
                        <td><span class="badge bg-secondary">{{ $p->category->name }}</span></td>
                        <td>
                            <strong class="{{ $p->stock_quantity <= 0 ? 'text-danger' : 'text-warning' }}">
                                {{ $p->stock_quantity }} {{ $p->unit }}
                            </strong>
                        </td>
                        <td class="text-muted">{{ $p->min_stock_alert }}</td>
                        <td>{!! $p->stock_status_label !!}</td>
                        <td>
                            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-xs btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Movements --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Recent Stock Movements</span>
                <a href="{{ route('admin.inventory.movements') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Product</th><th>Type</th><th>Direction</th><th>Qty</th><th>Before</th><th>After</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                    @foreach($movements->take(10) as $mv)
                    <tr>
                        <td class="small fw-semibold">{{ $mv->product->name }}</td>
                        <td>{!! $mv->type_icon !!} {{ ucfirst($mv->type) }}</td>
                        <td>
                            @if($mv->direction === 'in')
                                <span class="badge bg-success-subtle text-success border border-success"><i class="bi bi-arrow-down"></i> In</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger"><i class="bi bi-arrow-up"></i> Out</span>
                            @endif
                        </td>
                        <td><strong>{{ $mv->quantity }}</strong></td>
                        <td class="text-muted">{{ $mv->before_quantity }}</td>
                        <td class="fw-semibold">{{ $mv->after_quantity }}</td>
                        <td class="text-muted small">{{ $mv->created_at->format('d M, h:i A') }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let adjTimer;
document.getElementById('adj-search').addEventListener('input', function() {
    clearTimeout(adjTimer);
    const q = this.value.trim();
    if (q.length < 2) return;
    adjTimer = setTimeout(() => {
        fetch(`{{ route('admin.products.search') }}?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(products => {
                if (products.length > 0) {
                    const p = products[0];
                    document.getElementById('adj-product-id').value = p.id;
                    document.getElementById('adj-current').innerHTML =
                        `<span class="text-success">✓ ${p.name}</span> — Current Stock: <strong>${p.stock_quantity} ${p.unit}</strong>`;
                }
            });
    }, 400);
});
</script>
@endpush

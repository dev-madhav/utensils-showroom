@extends('layouts.admin')
@section('title','New Purchase')
@section('page-title','Add Purchase')

@section('content')
@include('partials._alerts')

<form id="purchase-form" action="{{ route('admin.purchases.store') }}" method="POST">
@csrf
<div class="row g-3">

    {{-- Left: Main Purchase Info --}}
    <div class="col-lg-8">

        {{-- Header Info --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Purchase Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">— Select Supplier —</option>
                            @foreach($suppliers as $s)
                            <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->name }}
                                @if($s->company_name) ({{ $s->company_name }}) @endif
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Purchase Date <span class="text-danger">*</span></label>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date', date('Y-m-d')) }}"
                               class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Supplier Invoice No</label>
                        <input type="text" name="reference_number" value="{{ old('reference_number') }}"
                               class="form-control" placeholder="Supplier's invoice number">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Due Date</label>
                        <input type="date" name="due_date" value="{{ old('due_date') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        {{-- Product Search --}}
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Add Products</div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="product-search" class="form-control"
                           placeholder="Search product by name or SKU...">
                </div>
                <div id="search-results" class="list-group mb-3" style="display:none;max-height:220px;overflow-y:auto;"></div>

                {{-- Items Table --}}
                <div class="table-responsive">
                    <table class="table table-sm align-middle" id="items-table">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th style="width:100px">Qty</th>
                                <th style="width:120px">Price (₹)</th>
                                <th style="width:90px">GST %</th>
                                <th style="width:90px">Disc %</th>
                                <th style="width:110px">Total</th>
                                <th style="width:40px"></th>
                            </tr>
                        </thead>
                        <tbody id="items-body">
                            <tr id="empty-row">
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="bi bi-cart-plus fs-2 d-block mb-2 opacity-25"></i>
                                    Search and add products above
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light fw-semibold">
                            <tr>
                                <td colspan="5" class="text-end">Subtotal:</td>
                                <td id="foot-subtotal">₹0.00</td><td></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end">Total GST:</td>
                                <td id="foot-gst">₹0.00</td><td></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-end">Discount:</td>
                                <td id="foot-discount" class="text-success">-₹0.00</td><td></td>
                            </tr>
                            <tr class="table-primary">
                                <td colspan="5" class="text-end fw-bold fs-6">Grand Total:</td>
                                <td id="foot-total" class="fw-bold fs-6 text-primary">₹0.00</td><td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Notes --}}
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                <label class="form-label fw-semibold">Notes</label>
                <textarea name="notes" rows="2" class="form-control" placeholder="Optional notes...">{{ old('notes') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Right: Payment --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Payment</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Shipping Cost (₹)</label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" name="shipping_cost" id="shipping-cost"
                               value="{{ old('shipping_cost',0) }}" class="form-control" min="0" step="0.01">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="upi">UPI</option>
                        <option value="credit">Credit</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Amount Paid (₹)</label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" name="paid_amount" id="paid-amount"
                               value="{{ old('paid_amount',0) }}" class="form-control" min="0" step="0.01">
                    </div>
                </div>

                <div class="bg-light rounded p-3 mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Grand Total</span>
                        <span class="fw-semibold" id="summary-total">₹0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Paid</span>
                        <span class="fw-semibold text-success" id="summary-paid">₹0.00</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Balance Due</span>
                        <span class="fw-bold text-danger" id="summary-due">₹0.00</span>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg" id="submit-btn">
                        <i class="bi bi-check-circle-fill me-2"></i>Save Purchase
                    </button>
                    <a href="{{ route('admin.purchases.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Hidden items JSON --}}
<input type="hidden" name="items_json" id="items-json">
</form>
@endsection

@push('scripts')
<script>
let items = [];

// Product search
let searchTimer;
document.getElementById('product-search').addEventListener('input', function() {
    clearTimeout(searchTimer);
    const q = this.value.trim();
    if (q.length < 2) { document.getElementById('search-results').style.display = 'none'; return; }
    searchTimer = setTimeout(() => {
        fetch(`{{ route('admin.products.search') }}?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(products => {
                const container = document.getElementById('search-results');
                container.innerHTML = '';
                if (!products.length) {
                    container.innerHTML = '<div class="list-group-item text-muted">No products found</div>';
                } else {
                    products.forEach(p => {
                        const el = document.createElement('a');
                        el.href = '#';
                        el.className = 'list-group-item list-group-item-action py-2';
                        el.innerHTML = `<strong>${p.name}</strong> <span class="text-muted">${p.sku}</span>
                            <span class="badge bg-secondary ms-1">${p.stock_quantity} ${p.unit}</span>`;
                        el.addEventListener('click', e => {
                            e.preventDefault();
                            addItem(p);
                            document.getElementById('product-search').value = '';
                            container.style.display = 'none';
                        });
                        container.appendChild(el);
                    });
                }
                container.style.display = 'block';
            });
    }, 300);
});

function addItem(p) {
    const existing = items.find(i => i.product_id === p.id);
    if (existing) { existing.quantity++; } 
    else {
        items.push({
            product_id: p.id, name: p.name, sku: p.sku, unit: p.unit,
            quantity: 1, purchase_price: p.cost_price ?? 0,
            gst_percent: p.gst_percent ?? 18, discount_percent: 0
        });
    }
    renderItems();
}

function removeItem(idx) { items.splice(idx, 1); renderItems(); }

function renderItems() {
    const tbody = document.getElementById('items-body');
    if (!items.length) {
        tbody.innerHTML = `<tr id="empty-row"><td colspan="7" class="text-center text-muted py-4">
            <i class="bi bi-cart-plus fs-2 d-block mb-2 opacity-25"></i>Search and add products above</td></tr>`;
        updateTotals(); return;
    }
    tbody.innerHTML = items.map((item, i) => `
        <tr>
            <td>
                <div class="fw-semibold small">${item.name}</div>
                <div class="text-muted" style="font-size:11px">${item.sku} · ${item.unit}</div>
                <input type="hidden" name="items[${i}][product_id]" value="${item.product_id}">
            </td>
            <td><input type="number" name="items[${i}][quantity]" value="${item.quantity}" min="0.001" step="0.001"
                class="form-control form-control-sm item-input" data-idx="${i}" data-field="quantity"></td>
            <td><input type="number" name="items[${i}][purchase_price]" value="${item.purchase_price}" min="0" step="0.01"
                class="form-control form-control-sm item-input" data-idx="${i}" data-field="purchase_price"></td>
            <td><input type="number" name="items[${i}][gst_percent]" value="${item.gst_percent}" min="0" max="28" step="1"
                class="form-control form-control-sm item-input" data-idx="${i}" data-field="gst_percent"></td>
            <td><input type="number" name="items[${i}][discount_percent]" value="${item.discount_percent}" min="0" max="100" step="0.01"
                class="form-control form-control-sm item-input" data-idx="${i}" data-field="discount_percent"></td>
            <td class="fw-semibold text-primary small" id="item-total-${i}">₹${itemTotal(item).toFixed(2)}</td>
            <td><button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="removeItem(${i})">
                <i class="bi bi-trash"></i></button></td>
        </tr>`).join('');

    document.querySelectorAll('.item-input').forEach(inp => {
        inp.addEventListener('change', function() {
            const idx = parseInt(this.dataset.idx);
            const field = this.dataset.field;
            items[idx][field] = parseFloat(this.value) || 0;
            document.getElementById(`item-total-${idx}`).textContent = '₹' + itemTotal(items[idx]).toFixed(2);
            updateTotals();
        });
    });
    updateTotals();
}

function itemTotal(item) {
    const sub  = item.quantity * item.purchase_price;
    const disc = sub * item.discount_percent / 100;
    const gst  = (sub - disc) * item.gst_percent / 100;
    return sub - disc + gst;
}

function updateTotals() {
    let subtotal = 0, totalGst = 0, totalDisc = 0;
    items.forEach(item => {
        const sub  = item.quantity * item.purchase_price;
        const disc = sub * item.discount_percent / 100;
        const gst  = (sub - disc) * item.gst_percent / 100;
        subtotal  += sub; totalDisc += disc; totalGst += gst;
    });
    const shipping = parseFloat(document.getElementById('shipping-cost').value) || 0;
    const grand    = subtotal - totalDisc + totalGst + shipping;
    const paid     = parseFloat(document.getElementById('paid-amount').value) || 0;

    document.getElementById('foot-subtotal').textContent  = '₹' + subtotal.toFixed(2);
    document.getElementById('foot-gst').textContent       = '₹' + totalGst.toFixed(2);
    document.getElementById('foot-discount').textContent  = '-₹' + totalDisc.toFixed(2);
    document.getElementById('foot-total').textContent     = '₹' + grand.toFixed(2);
    document.getElementById('summary-total').textContent  = '₹' + grand.toFixed(2);
    document.getElementById('summary-paid').textContent   = '₹' + paid.toFixed(2);
    document.getElementById('summary-due').textContent    = '₹' + Math.max(0, grand - paid).toFixed(2);
}

document.getElementById('shipping-cost').addEventListener('input', updateTotals);
document.getElementById('paid-amount').addEventListener('input', updateTotals);

document.getElementById('purchase-form').addEventListener('submit', function(e) {
    if (!items.length) { e.preventDefault(); alert('Please add at least one product.'); return; }
});
</script>
@endpush

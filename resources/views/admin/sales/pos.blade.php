@extends('layouts.admin')
@section('title', 'POS Billing')
@section('page-title', 'Point of Sale')

@push('styles')
<style>
#pos-wrap { display: flex; gap: 16px; height: calc(100vh - 120px); }
#pos-left  { flex: 1; display: flex; flex-direction: column; gap: 12px; overflow: hidden; }
#pos-right { width: 380px; flex-shrink: 0; display: flex; flex-direction: column; background: #fff;
             border-radius: 12px; border: 1px solid #e8ecf4; overflow: hidden; }
#search-box { background: #fff; border-radius: 10px; border: 1px solid #e8ecf4; padding: 14px; }
#product-results { flex: 1; background: #fff; border-radius: 10px; border: 1px solid #e8ecf4;
                   overflow-y: auto; }
.prod-card { display: flex; align-items: center; gap: 12px; padding: 10px 14px;
             border-bottom: 1px solid #f5f5f5; cursor: pointer; transition: background .15s; }
.prod-card:hover { background: #f0f6ff; }
.prod-card img { width: 44px; height: 44px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; }
.prod-card .prod-name  { font-size: 13px; font-weight: 600; color: #2c3e50; }
.prod-card .prod-meta  { font-size: 11px; color: #888; }
.prod-card .prod-price { font-size: 13px; font-weight: 700; color: #4f8ef7; margin-left: auto; white-space: nowrap; }
.prod-card .stock-badge { font-size: 10px; padding: 1px 6px; border-radius: 10px;
                          background: #e8f4fd; color: #4f8ef7; margin-left: 6px; }
.prod-card .stock-low  { background: #fff3cd; color: #856404; }
.prod-card .stock-out  { background: #f8d7da; color: #842029; }
#cart-header { padding: 14px 16px; background: #1a1f2e; color: #fff; flex-shrink: 0; }
#cart-header h6 { margin: 0; font-size: 14px; font-weight: 600; }
#cart-items  { flex: 1; overflow-y: auto; padding: 8px; }
.cart-row { background: #fafbfc; border-radius: 8px; padding: 8px 10px; margin-bottom: 6px;
            border: 1px solid #eef0f3; }
.cart-row .cr-name { font-size: 12px; font-weight: 600; }
.cart-row .cr-sku  { font-size: 10px; color: #aaa; }
.cr-controls { display: flex; align-items: center; gap: 6px; margin-top: 6px; }
.qty-btn { width: 26px; height: 26px; border-radius: 6px; border: 1px solid #ddd; background: #fff;
           cursor: pointer; font-size: 15px; display: flex; align-items: center; justify-content: center;
           transition: all .1s; }
.qty-btn:hover { background: #4f8ef7; color: #fff; border-color: #4f8ef7; }
.qty-input { width: 52px; height: 26px; text-align: center; border: 1px solid #ddd; border-radius: 6px;
             font-size: 12px; font-weight: 600; }
.disc-input { width: 60px; height: 26px; text-align: center; border: 1px solid #ddd; border-radius: 6px;
              font-size: 12px; }
.cr-total { margin-left: auto; font-size: 13px; font-weight: 700; color: #2c3e50; }
.cr-remove { color: #dc3545; cursor: pointer; font-size: 16px; opacity: .6; }
.cr-remove:hover { opacity: 1; }
#cart-footer { padding: 14px 16px; border-top: 1px solid #eee; flex-shrink: 0; }
.total-line { display: flex; justify-content: space-between; font-size: 12px;
              color: #666; margin-bottom: 4px; }
.total-line.grand { font-size: 18px; font-weight: 700; color: #2c3e50; margin: 8px 0; }
#checkout-section { background: #f8f9fa; border-radius: 8px; padding: 10px; margin: 8px 0; }
#change-alert { background: #d1e7dd; color: #0a3622; border-radius: 6px;
                padding: 6px 10px; font-size: 12px; font-weight: 600; display: none; margin-top: 6px; }
#btn-checkout { background: #28a745; border: none; color: #fff; width: 100%; padding: 12px;
                border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer;
                transition: background .2s; }
#btn-checkout:hover  { background: #218838; }
#btn-checkout:disabled { background: #aaa; cursor: not-allowed; }
#btn-clear { background: transparent; border: 1px solid #ddd; border-radius: 6px;
             padding: 4px 10px; font-size: 11px; color: #666; cursor: pointer; }
#btn-clear:hover { background: #fee; border-color: #dc3545; color: #dc3545; }
.empty-cart { text-align: center; padding: 40px 20px; color: #bbb; }
.empty-cart i { font-size: 40px; display: block; margin-bottom: 10px; }
</style>
@endpush

@section('content')
<div id="pos-wrap">

    {{-- ── LEFT: Search + Products ── --}}
    <div id="pos-left">
        {{-- Search --}}
        <div id="search-box">
            <div class="d-flex gap-2 align-items-center mb-2">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-upc-scan text-muted"></i>
                    </span>
                    <input type="text" id="search-input" class="form-control border-start-0 ps-0"
                           placeholder="Scan barcode or search product name / SKU…" autofocus>
                </div>
                <select id="customer-select" class="form-select" style="width:200px; flex-shrink:0;">
                    <option value="">Walk-in Customer</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}" data-gst="{{ $c->gst_number }}"
                            data-type="{{ $c->customer_type }}">
                        {{ $c->name }} — {{ $c->phone }}
                    </option>
                    @endforeach
                </select>
                <select id="payment-method" class="form-select" style="width:130px; flex-shrink:0;">
                    <option value="cash">💵 Cash</option>
                    <option value="upi">📱 UPI</option>
                    <option value="card">💳 Card</option>
                    <option value="bank">🏦 Bank</option>
                    <option value="credit">📋 Credit</option>
                </select>
            </div>
            <div class="d-flex gap-3 align-items-center">
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" id="is-interstate">
                    <label class="form-check-label small" for="is-interstate">Inter-State Sale (IGST)</label>
                </div>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" id="apply-global-disc">
                    <label class="form-check-label small" for="apply-global-disc">Global Discount</label>
                </div>
                <div id="global-disc-wrap" style="display:none">
                    <div class="input-group input-group-sm">
                        <input type="number" id="global-disc-pct" class="form-control" style="width:70px"
                               placeholder="%" min="0" max="100" step="0.5">
                        <span class="input-group-text">%</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Product Results --}}
        <div id="product-results">
            <div class="empty-cart">
                <i class="bi bi-upc-scan"></i>
                <p class="mb-0 small">Search or scan a product to begin</p>
            </div>
        </div>
    </div>

    {{-- ── RIGHT: Cart ── --}}
    <div id="pos-right">
        <div id="cart-header">
            <div class="d-flex justify-content-between align-items-center">
                <h6><i class="bi bi-cart3 me-2"></i>Cart <span id="cart-count" class="badge bg-secondary">0</span></h6>
                <button id="btn-clear" type="button">Clear All</button>
            </div>
        </div>

        <div id="cart-items">
            <div class="empty-cart">
                <i class="bi bi-cart3"></i>
                <p class="mb-0 small">Cart is empty</p>
            </div>
        </div>

        <div id="cart-footer">
            <div class="total-line"><span>Subtotal</span><strong id="t-subtotal">₹0.00</strong></div>
            <div class="total-line"><span>Discount</span><strong id="t-discount" class="text-success">-₹0.00</strong></div>
            <div class="total-line"><span>GST (CGST+SGST)</span><strong id="t-gst">₹0.00</strong></div>
            <div class="total-line grand"><span>Total</span><strong id="t-grand">₹0.00</strong></div>

            <div id="checkout-section">
                <div class="d-flex gap-2 align-items-center mb-2">
                    <label class="small fw-semibold mb-0" style="white-space:nowrap">Amount Paid (₹)</label>
                    <input type="number" id="paid-amount" class="form-control form-control-sm"
                           placeholder="0.00" step="0.01" min="0">
                </div>
                <div id="change-alert">
                    <i class="bi bi-arrow-return-left me-1"></i>Return Change: <span id="change-val">₹0.00</span>
                </div>
            </div>

            <button id="btn-checkout" disabled>
                <i class="bi bi-check-circle-fill me-2"></i>Complete Sale & Print Invoice
            </button>
        </div>
    </div>

</div>

{{-- Invoice popup modal --}}
<div class="modal fade" id="invoiceModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center py-4">
                <div class="text-success mb-3" style="font-size:48px">✓</div>
                <h5 class="fw-bold mb-1">Sale Complete!</h5>
                <p id="modal-invoice" class="text-muted mb-1"></p>
                <p id="modal-change" class="text-success fw-semibold mb-3"></p>
                <a id="modal-invoice-link" href="#" target="_blank" class="btn btn-success w-100 mb-2">
                    <i class="bi bi-printer me-2"></i>Print Invoice
                </a>
                <button class="btn btn-outline-secondary w-100" data-bs-dismiss="modal">New Sale</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
'use strict';
const CSRF  = document.querySelector('meta[name=csrf-token]').content;
const cart  = [];
let searchTimer;

function firstValidationError(errors) {
    if (!errors) return null;
    for (const key in errors) {
        const messages = errors[key];
        if (Array.isArray(messages) && messages.length) {
            return messages[0];
        }
    }
    return null;
}

async function handleJsonResponse(response) {
    const contentType = response.headers.get('content-type') || '';
    const isJson = contentType.includes('application/json');
    const payload = isJson ? await response.json() : await response.text();

    if (!response.ok) {
        const message = isJson
            ? payload.message || firstValidationError(payload.errors) || 'Sale failed. Please verify the inputs.'
            : 'Unexpected server response. Check server logs.';
        const error = new Error(message);
        error.payload = payload;
        error.status = response.status;
        throw error;
    }

    if (!isJson) {
        const error = new Error('Unexpected non-JSON response from server.');
        error.payload = payload;
        throw error;
    }

    return payload;
}

/* ── SEARCH ── */
document.getElementById('search-input').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); searchProducts(); }
});
document.getElementById('search-input').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(searchProducts, 300);
});

function searchProducts() {
    const q = document.getElementById('search-input').value.trim();
    if (!q) return;

    // Try barcode first (exact match via dedicated endpoint)
    fetch(`{{ route('admin.products.barcode') }}?q=${encodeURIComponent(q)}`)
        .then(r => r.ok ? r.json() : null)
        .then(p => {
            if (p && p.id) { addToCart(p); document.getElementById('search-input').value = ''; return; }
            // Fallback to name search
            return fetch(`{{ route('admin.products.search') }}?q=${encodeURIComponent(q)}`)
                .then(r => r.json()).then(renderProductResults);
        })
        .catch(() => {
            fetch(`{{ route('admin.products.search') }}?q=${encodeURIComponent(q)}`)
                .then(r => r.json()).then(renderProductResults);
        });
}

function renderProductResults(products) {
    const container = document.getElementById('product-results');
    if (!products.length) {
        container.innerHTML = '<div class="empty-cart"><i class="bi bi-search"></i><p class="small">No products found</p></div>';
        return;
    }
    container.innerHTML = products.map(p => {
        const stockClass = p.stock_quantity <= 0 ? 'stock-out' : (p.stock_quantity <= 10 ? 'stock-low' : '');
        const stockLabel = p.stock_quantity <= 0 ? 'Out' : `${p.stock_quantity} ${p.unit}`;
        return `<div class="prod-card" onclick="addToCart(${JSON.stringify(p).replace(/"/g,'&quot;')})">
            <div>
                <div class="prod-name">${p.name}</div>
                <div class="prod-meta">${p.sku} · ${p.category ?? ''}</div>
            </div>
            <span class="stock-badge ${stockClass}">${stockLabel}</span>
            <div class="prod-price">₹${parseFloat(p.selling_price).toFixed(2)}</div>
        </div>`;
    }).join('');
}

/* ── CART OPERATIONS ── */
function addToCart(p) {
    if (p.stock <= 0 || p.stock_quantity <= 0) {
        toastr.warning(`"${p.name}" is out of stock.`); return;
    }
    const existing = cart.find(i => i.id === p.id);
    if (existing) {
        if (existing.qty < (p.stock ?? p.stock_quantity)) { existing.qty++; }
        else { toastr.warning(`Max stock reached for "${p.name}".`); return; }
    } else {
        cart.push({
            id: p.id, name: p.name, sku: p.sku, unit: p.unit ?? 'pcs',
            price: parseFloat(p.selling_price), gst: parseFloat(p.gst_percent ?? 18),
            stock: p.stock ?? p.stock_quantity, qty: 1, disc: 0,
        });
    }
    renderCart();
    toastr.success(`Added: ${p.name}`, '', { timeOut: 800, positionClass: 'toast-bottom-right' });
}

function removeFromCart(idx) { cart.splice(idx, 1); renderCart(); }
function updateQty(idx, val)  { cart[idx].qty  = Math.max(0.001, Math.min(parseFloat(val)||1, cart[idx].stock)); renderCart(); }
function updateDisc(idx, val) { cart[idx].disc = Math.max(0, Math.min(parseFloat(val)||0, 100)); renderCart(); }

function itemTotal(item) {
    const line = item.qty * item.price;
    const disc = line * item.disc / 100;
    const gst  = (line - disc) * item.gst / 100;
    return { line, disc, gst, total: line - disc + gst };
}

function renderCart() {
    const box = document.getElementById('cart-items');
    if (!cart.length) {
        box.innerHTML = '<div class="empty-cart"><i class="bi bi-cart3"></i><p class="small mb-0">Cart is empty</p></div>';
        updateTotals(0,0,0,0); return;
    }

    box.innerHTML = cart.map((item, i) => {
        const t = itemTotal(item);
        return `<div class="cart-row">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="cr-name">${item.name}</div><div class="cr-sku">${item.sku}</div></div>
                <span class="cr-remove" onclick="removeFromCart(${i})">×</span>
            </div>
            <div class="cr-controls">
                <button class="qty-btn" onclick="updateQty(${i}, ${item.qty-1})">−</button>
                <input class="qty-input" type="number" value="${item.qty}" min="0.001" step="1"
                       onchange="updateQty(${i}, this.value)">
                <button class="qty-btn" onclick="updateQty(${i}, ${item.qty+1})">+</button>
                <span class="text-muted small mx-1">× ₹${item.price.toFixed(2)}</span>
                <input class="disc-input ms-auto" type="number" value="${item.disc}" min="0" max="100"
                       placeholder="Disc%" title="Discount %" onchange="updateDisc(${i}, this.value)">
                <span class="text-muted small">%</span>
                <span class="cr-total">₹${t.total.toFixed(2)}</span>
            </div>
            <div class="text-muted" style="font-size:10px;margin-top:3px">
                GST ${item.gst}%: ₹${t.gst.toFixed(2)}
                ${item.disc>0 ? ' · Disc: -₹'+t.disc.toFixed(2) : ''}
            </div>
        </div>`;
    }).join('');

    let sub=0, disc=0, gst=0;
    cart.forEach(item => { const t=itemTotal(item); sub+=t.line; disc+=t.disc; gst+=t.gst; });
    updateTotals(sub, disc, gst, Math.round(sub-disc+gst));

    // Apply global discount
    const globalPct = parseFloat(document.getElementById('global-disc-pct')?.value)||0;
    if (globalPct>0) {
        const extraDisc = (sub-disc)*globalPct/100;
        const newGrand  = Math.round(sub-disc-extraDisc+gst);
        updateTotals(sub, disc+extraDisc, gst, newGrand);
    }
}

function updateTotals(sub, disc, gst, grand) {
    document.getElementById('t-subtotal').textContent = '₹'+sub.toFixed(2);
    document.getElementById('t-discount').textContent = '-₹'+disc.toFixed(2);
    document.getElementById('t-gst').textContent      = '₹'+gst.toFixed(2);
    document.getElementById('t-grand').textContent    = '₹'+grand.toFixed(2);
    document.getElementById('cart-count').textContent = cart.length;
    document.getElementById('btn-checkout').disabled  = grand <= 0;
    document.getElementById('paid-amount').placeholder = grand.toFixed(2);
    checkChange();
}

function checkChange() {
    const grand = parseFloat(document.getElementById('t-grand').textContent.replace('₹',''))||0;
    const paid  = parseFloat(document.getElementById('paid-amount').value)||0;
    const change = paid - grand;
    const box = document.getElementById('change-alert');
    if (change > 0) { box.style.display='block'; document.getElementById('change-val').textContent='₹'+change.toFixed(2); }
    else            { box.style.display='none'; }
}
document.getElementById('paid-amount').addEventListener('input', checkChange);

/* ── CLEAR ── */
document.getElementById('btn-clear').addEventListener('click', () => {
    if (cart.length && !confirm('Clear cart?')) return;
    cart.length = 0; renderCart();
    document.getElementById('product-results').innerHTML =
        '<div class="empty-cart"><i class="bi bi-upc-scan"></i><p class="small">Search or scan a product</p></div>';
});

/* ── GLOBAL DISC TOGGLE ── */
document.getElementById('apply-global-disc').addEventListener('change', function() {
    document.getElementById('global-disc-wrap').style.display = this.checked ? 'block' : 'none';
    if (!this.checked) { document.getElementById('global-disc-pct').value = ''; }
    renderCart();
});
document.getElementById('global-disc-pct').addEventListener('input', renderCart);

/* ── CHECKOUT ── */
document.getElementById('btn-checkout').addEventListener('click', function() {
    if (!cart.length) return;

    const grand     = parseFloat(document.getElementById('t-grand').textContent.replace('₹',''))||0;
    const paidAmt   = parseFloat(document.getElementById('paid-amount').value)||grand;
    const isInter   = document.getElementById('is-interstate').checked;
    const payMethod = document.getElementById('payment-method').value;
    const custId    = document.getElementById('customer-select').value;

    const items = cart.map(item => ({
        product_id: item.id, quantity: item.qty,
        selling_price: item.price, gst_percent: item.gst,
        discount_percent: item.disc,
    }));

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing…';

    fetch('{{ route("admin.sales.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': CSRF,
        },
        body: JSON.stringify({
            items, customer_id: custId||null, payment_method: payMethod,
            paid_amount: paidAmt, is_interstate: isInter,
        }),
    })
    .then(handleJsonResponse)
    .then(data => {
        if (data.success) {
            document.getElementById('modal-invoice').textContent = 'Invoice: '+data.invoice_number;
            const change = data.change_amount > 0 ? 'Return Change: ₹'+data.change_amount.toFixed(2) : '';
            document.getElementById('modal-change').textContent = change;
            document.getElementById('modal-invoice-link').href = data.invoice_url;
            new bootstrap.Modal(document.getElementById('invoiceModal')).show();
            cart.length = 0; renderCart();
        } else {
            toastr.error(data.message||'Sale failed. Please try again.');
        }
    })
    .catch(err => {
        const msg = err?.message || 'Network error. Please try again.';
        toastr.error(msg);
        console.error('Sale checkout failed', err);
    })
    .finally(() => {
        this.disabled = false;
        this.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>Complete Sale & Print Invoice';
    });
});

// Dismiss invoice modal = new sale focus
document.getElementById('invoiceModal').addEventListener('hidden.bs.modal', () => {
    document.getElementById('search-input').focus();
});
</script>
@endpush

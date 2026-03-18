{{-- ═══════════════════════════════════════════════════
    resources/views/admin/sales/pos.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','POS Billing')
@section('page-title','Point of Sale')
@push('styles')
<style>
#pos-wrap { display:grid; grid-template-columns:1fr 380px; gap:16px; height:calc(100vh - 130px); }
#product-panel { background:#fff; border-radius:12px; border:1px solid #edf0f7; display:flex; flex-direction:column; overflow:hidden; }
#cart-panel    { background:#fff; border-radius:12px; border:1px solid #edf0f7; display:flex; flex-direction:column; overflow:hidden; }
#cart-items    { flex:1; overflow-y:auto; padding:12px; }
.cart-row      { background:#f8f9fc; border-radius:8px; padding:10px 12px; margin-bottom:8px; }
.cart-row:last-child { margin-bottom:0; }
.product-grid  { display:grid; grid-template-columns:repeat(auto-fill,minmax(140px,1fr)); gap:10px; overflow-y:auto; }
.prod-btn      { border:1.5px solid #edf0f7; border-radius:10px; padding:10px; cursor:pointer; transition:all .15s; text-align:center; background:#fafafa; }
.prod-btn:hover{ border-color:#4f8ef7; background:#f0f5ff; }
.prod-btn img  { width:50px; height:50px; object-fit:cover; border-radius:6px; margin-bottom:6px; }
.prod-btn .p-name { font-size:.75rem; font-weight:600; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.prod-btn .p-price { font-size:.8rem; color:#4f8ef7; font-weight:700; margin-top:4px; }
.prod-btn .p-stock  { font-size:.68rem; color:#6c757d; }
</style>
@endpush

@section('content')
<div id="pos-wrap">
    {{-- ── Product Panel ── --}}
    <div id="product-panel">
        <div class="p-3 border-bottom">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                <input type="text" id="barcodeInput" class="form-control"
                    placeholder="Scan barcode, type SKU, or search product name…" autofocus autocomplete="off">
                <button class="btn btn-primary" id="searchBtn"><i class="bi bi-search"></i></button>
            </div>
        </div>
        <div class="p-3 flex-grow-1 overflow-auto">
            <div id="productGrid" class="product-grid">
                <div class="col-12 text-center text-muted py-5" id="emptySearch">
                    <i class="bi bi-upc-scan fs-1 d-block mb-3 opacity-25"></i>
                    <p>Search or scan a product to start billing</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Cart Panel ── --}}
    <div id="cart-panel">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <div class="fw-bold"><i class="bi bi-cart3 me-2 text-primary"></i>Cart</div>
            <div class="d-flex gap-2 align-items-center">
                <select id="customerSelect" class="form-select form-select-sm" style="max-width:170px">
                    <option value="">Walk-in Customer</option>
                    @foreach($customers as $c)
                    <option value="{{ $c->id }}" data-gst="{{ $c->gst_number }}">{{ $c->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-danger" id="clearCart" title="Clear cart">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>

        <div id="cart-items">
            <div id="cartEmpty" class="text-center text-muted py-5">
                <i class="bi bi-cart3 fs-1 d-block mb-2 opacity-25"></i>
                <p class="small">Cart is empty</p>
            </div>
        </div>

        <div class="p-3 border-top bg-light">
            <div class="d-flex justify-content-between mb-1 small">
                <span class="text-muted">Subtotal</span>
                <span id="subtotalDisplay">₹0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-1 small">
                <span class="text-muted">GST</span>
                <span id="gstDisplay">₹0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-1 small">
                <span class="text-muted">Discount</span>
                <span id="discDisplay" class="text-success">-₹0.00</span>
            </div>
            <div class="d-flex justify-content-between mb-2 fw-bold fs-5 border-top pt-2">
                <span>Total</span>
                <span id="totalDisplay" class="text-primary">₹0.00</span>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-6">
                    <select id="paymentMethod" class="form-select form-select-sm">
                        <option value="cash">Cash</option>
                        <option value="upi">UPI</option>
                        <option value="card">Card</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="credit">Credit</option>
                    </select>
                </div>
                <div class="col-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">₹</span>
                        <input type="number" id="paidAmount" class="form-control" placeholder="Received" step="0.01" min="0">
                    </div>
                </div>
            </div>
            <div id="changeRow" class="alert alert-success py-2 small d-none mb-2">
                Return Change: <strong id="changeDisplay">₹0.00</strong>
            </div>
            <button id="checkoutBtn" class="btn btn-success w-100 fw-bold" disabled>
                <i class="bi bi-check-circle-fill me-2"></i>Complete Sale & Print Invoice
            </button>
        </div>
    </div>
</div>

{{-- Invoice Modal --}}
<div class="modal fade" id="invoiceModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Sale Complete!</h5>
            </div>
            <div class="modal-body text-center">
                <div id="invoiceNo" class="fw-bold fs-5 mb-2"></div>
                <div id="changeInfo" class="alert alert-info py-2"></div>
                <a id="invoiceLink" href="#" target="_blank" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-printer me-2"></i>Print Invoice
                </a>
                <button class="btn btn-outline-secondary w-100" onclick="startNewSale()">
                    <i class="bi bi-plus me-2"></i>New Sale
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const cart = [];
let grandTotal = 0;

/* ── Product search ── */
let searchTimer;
$('#barcodeInput').on('input', function() {
    clearTimeout(searchTimer);
    const q = $(this).val().trim();
    if (q.length < 2) return;
    searchTimer = setTimeout(() => searchProducts(q), 350);
}).on('keypress', function(e) {
    if (e.which === 13) {
        clearTimeout(searchTimer);
        searchByBarcode($(this).val().trim());
    }
});
$('#searchBtn').click(() => searchByBarcode($('#barcodeInput').val().trim()));

function searchProducts(q) {
    $.get('{{ route("admin.products.search") }}', { q })
        .done(products => renderProductGrid(products));
}

function searchByBarcode(q) {
    if (!q) return;
    $.get('{{ route("admin.products.barcode") }}', { q })
        .done(p => { addToCart(p); $('#barcodeInput').val('').focus(); })
        .fail(() => toastr.error('Product not found for: ' + q));
}

function renderProductGrid(products) {
    if (!products.length) {
        $('#productGrid').html('<div class="text-center text-muted py-4 col-12">No products found.</div>');
        return;
    }
    let html = '';
    products.forEach(p => {
        html += `<div class="prod-btn" onclick="addToCartById(${p.id})">
            <img src="${p.image ?? '/images/no-product.png'}" alt="${p.name}">
            <div class="p-name">${p.name}</div>
            <div class="p-price">₹${parseFloat(p.selling_price).toFixed(2)}</div>
            <div class="p-stock">Stock: ${p.stock_quantity} ${p.unit}</div>
        </div>`;
    });
    $('#productGrid').html(html);
    $('#emptySearch').hide();
}

const productCache = {};
function addToCartById(id) {
    if (productCache[id]) { addToCart(productCache[id]); return; }
    $.get(`/admin/products/barcode`, { q: id })
        .done(p => { productCache[p.id] = p; addToCart(p); });
}

/* ── Cart logic ── */
function addToCart(product) {
    const idx = cart.findIndex(i => i.id === product.id);
    if (idx > -1) {
        if (cart[idx].qty < product.stock) cart[idx].qty++;
        else toastr.warning('Maximum available stock reached');
    } else {
        cart.push({ ...product, qty: 1, discount: 0 });
    }
    renderCart();
}

function renderCart() {
    if (!cart.length) {
        $('#cart-items').html($('#cartEmpty').show());
        updateTotals(0, 0, 0, 0);
        return;
    }
    let html = '', subtotal = 0, totalGst = 0, totalDisc = 0;
    cart.forEach((item, i) => {
        const lineBase = item.qty * item.selling_price;
        const disc     = lineBase * (item.discount / 100);
        const taxable  = lineBase - disc;
        const gst      = taxable * item.gst_percent / 100;
        const lineTotal = taxable + gst;
        subtotal += lineBase; totalDisc += disc; totalGst += gst;
        html += `<div class="cart-row">
            <div class="d-flex justify-content-between align-items-start">
                <div class="fw-semibold small text-truncate pe-2" style="max-width:180px">${item.name}</div>
                <button class="btn btn-link btn-sm text-danger p-0 ms-auto" onclick="removeFromCart(${i})"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="d-flex align-items-center gap-2 mt-1">
                <div class="input-group input-group-sm" style="width:90px">
                    <button class="btn btn-outline-secondary" onclick="changeQty(${i},-1)">−</button>
                    <input type="number" class="form-control text-center" value="${item.qty}" min="1" max="${item.stock}"
                        onchange="setQty(${i},this.value)" style="width:40px">
                    <button class="btn btn-outline-secondary" onclick="changeQty(${i},1)">+</button>
                </div>
                <span class="text-muted small">× ₹${item.selling_price}</span>
                <input type="number" class="form-control form-control-sm ms-auto" style="width:65px"
                    placeholder="Disc%" value="${item.discount}" min="0" max="100" step="0.5"
                    onchange="setDiscount(${i},this.value)" title="Discount %">
                <span class="fw-bold small text-nowrap">₹${lineTotal.toFixed(2)}</span>
            </div>
        </div>`;
    });
    $('#cart-items').html(html);
    grandTotal = Math.round(subtotal + totalGst - totalDisc);
    updateTotals(subtotal, totalGst, totalDisc, grandTotal);
}

function updateTotals(sub, gst, disc, grand) {
    $('#subtotalDisplay').text('₹' + sub.toFixed(2));
    $('#gstDisplay').text('₹' + gst.toFixed(2));
    $('#discDisplay').text('-₹' + disc.toFixed(2));
    $('#totalDisplay').text('₹' + grand.toFixed(2));
    $('#checkoutBtn').prop('disabled', grand <= 0);
    if (!$('#paidAmount').val()) $('#paidAmount').attr('placeholder', grand.toFixed(2));
}

function removeFromCart(i)      { cart.splice(i, 1); renderCart(); }
function changeQty(i, d)        { cart[i].qty = Math.max(1, Math.min(cart[i].qty + d, cart[i].stock)); renderCart(); }
function setQty(i, v)           { cart[i].qty = Math.max(1, Math.min(parseInt(v)||1, cart[i].stock)); renderCart(); }
function setDiscount(i, v)      { cart[i].discount = Math.max(0, Math.min(parseFloat(v)||0, 100)); renderCart(); }
$('#clearCart').click(() => { cart.length = 0; renderCart(); });

$('#paidAmount').on('input', function() {
    const paid = parseFloat(this.value) || 0;
    const change = paid - grandTotal;
    if (change > 0) {
        $('#changeRow').removeClass('d-none');
        $('#changeDisplay').text('₹' + change.toFixed(2));
    } else {
        $('#changeRow').addClass('d-none');
    }
});

/* ── Checkout ── */
$('#checkoutBtn').click(function() {
    if (!cart.length) return;
    const paid = parseFloat($('#paidAmount').val()) || grandTotal;
    const items = cart.map(c => ({
        product_id: c.id, quantity: c.qty,
        selling_price: c.selling_price, gst_percent: c.gst_percent,
        discount_percent: c.discount
    }));
    $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Processing…');

    $.post('{{ route("admin.sales.store") }}', {
        customer_id:    $('#customerSelect').val() || null,
        payment_method: $('#paymentMethod').val(),
        paid_amount:    paid,
        items:          JSON.stringify(items),
    })
    .done(r => {
        if (r.success) {
            $('#invoiceNo').text('Invoice: ' + r.invoice_number);
            $('#changeInfo').text(r.change_amount > 0 ? 'Return Change: ₹' + r.change_amount.toFixed(2) : 'Exact payment received');
            $('#invoiceLink').attr('href', r.invoice_url);
            new bootstrap.Modal('#invoiceModal').show();
        }
    })
    .fail(e => toastr.error(e.responseJSON?.message || 'Sale failed. Please try again.'))
    .always(() => {
        $('#checkoutBtn').prop('disabled', false).html('<i class="bi bi-check-circle-fill me-2"></i>Complete Sale & Print Invoice');
    });
});

function startNewSale() {
    bootstrap.Modal.getInstance(document.getElementById('invoiceModal')).hide();
    cart.length = 0; renderCart();
    $('#barcodeInput').val('').focus();
    $('#productGrid').html('<div class="col-12 text-center text-muted py-5"><i class="bi bi-upc-scan fs-1 d-block mb-3 opacity-25"></i><p>Search or scan a product to start billing</p></div>');
    $('#paidAmount').val('');
    $('#customerSelect').val('');
    toastr.success('Ready for new sale!');
}
</script>
@endpush


{{-- ═══════════════════════════════════════════════════
    resources/views/admin/purchases/create.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Add Purchase')
@section('page-title','New Purchase Entry')
@push('styles')
<style>
.items-table input { max-width:100%; }
.remove-row { cursor:pointer; color:#dc3545; }
</style>
@endpush

@section('content')
<form method="POST" action="{{ route('admin.purchases.store') }}" id="purchaseForm">
@csrf
<div class="row g-3">

    {{-- Left: Purchase Header --}}
    <div class="col-lg-8">
        <div class="form-card mb-3">
            <div class="form-section-title">Purchase Details</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Supplier <span class="text-danger">*</span></label>
                    <select name="supplier_id" class="form-select select2" required>
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} — {{ $s->company_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Purchase Date <span class="text-danger">*</span></label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Supplier Invoice No.</label>
                    <input type="text" name="reference_number" class="form-control" placeholder="Supplier ref">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="upi">UPI</option>
                        <option value="credit">Credit</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Amount Paid (₹)</label>
                    <input type="number" name="paid_amount" id="paidAmount" class="form-control" step="0.01" min="0" placeholder="0.00">
                </div>
            </div>
        </div>

        {{-- Items Table --}}
        <div class="form-card">
            <div class="form-section-title d-flex justify-content-between">
                <span>Purchase Items</span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addRowBtn">
                    <i class="bi bi-plus-lg me-1"></i>Add Item
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width:200px">Product</th>
                            <th style="width:80px">Qty</th>
                            <th style="width:110px">Cost Price</th>
                            <th style="width:80px">GST %</th>
                            <th style="width:80px">Disc %</th>
                            <th style="width:110px">Total</th>
                            <th style="width:40px"></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                        {{-- Rows added by JS --}}
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="5" class="text-end">Grand Total:</td>
                            <td id="grandTotalDisplay">₹0.00</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Right: Summary --}}
    <div class="col-lg-4">
        <div class="form-card mb-3">
            <div class="form-section-title">Order Summary</div>
            <table class="table table-sm mb-0">
                <tr><td class="text-muted">Subtotal</td><td class="text-end fw-semibold" id="s_subtotal">₹0.00</td></tr>
                <tr><td class="text-muted">GST</td><td class="text-end" id="s_gst">₹0.00</td></tr>
                <tr><td class="text-muted">Discount</td><td class="text-end text-success" id="s_disc">-₹0.00</td></tr>
                <tr><td class="text-muted">Shipping</td>
                    <td class="text-end"><input type="number" name="shipping_cost" id="shippingCost" class="form-control form-control-sm text-end" style="width:100px;margin-left:auto" step="0.01" min="0" placeholder="0.00" oninput="recalc()"></td>
                </tr>
                <tr class="fw-bold fs-6 border-top">
                    <td>Grand Total</td>
                    <td class="text-end text-primary" id="s_total">₹0.00</td>
                </tr>
                <tr>
                    <td class="text-muted">Paid</td>
                    <td class="text-end text-success" id="s_paid">₹0.00</td>
                </tr>
                <tr class="fw-bold">
                    <td class="text-danger">Balance Due</td>
                    <td class="text-end text-danger" id="s_due">₹0.00</td>
                </tr>
            </table>
        </div>
        <div class="form-card mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="3" placeholder="Internal notes…"></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-bold">
            <i class="bi bi-check-circle-fill me-2"></i>Save Purchase & Update Stock
        </button>
        <a href="{{ route('admin.purchases.index') }}" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
const products = @json($products);
let rowIndex = 0;

function addRow(productId = '', qty = 1) {
    const i = rowIndex++;
    const options = products.map(p =>
        `<option value="${p.id}" data-price="${p.cost_price}" data-gst="${p.gst_percent}" data-unit="${p.unit}" ${p.id == productId ? 'selected' : ''}>${p.name} (${p.sku})</option>`
    ).join('');

    const row = `<tr id="row-${i}">
        <td>
            <select name="items[${i}][product_id]" class="form-select form-select-sm select2 product-select" required onchange="onProductChange(this,${i})">
                <option value="">Select Product</option>${options}
            </select>
        </td>
        <td><input type="number" name="items[${i}][quantity]" class="form-control form-control-sm qty-input" min="0.001" step="0.001" value="${qty}" oninput="recalc()"></td>
        <td><input type="number" name="items[${i}][purchase_price]" class="form-control form-control-sm price-input" step="0.01" min="0" value="0" oninput="recalc()"></td>
        <td><select name="items[${i}][gst_percent]" class="form-select form-select-sm gst-select" onchange="recalc()">
            ${[0,5,12,18,28].map(r => `<option value="${r}" ${r==18?'selected':''}>${r}%</option>`).join('')}
        </select></td>
        <td><input type="number" name="items[${i}][discount_percent]" class="form-control form-control-sm" step="0.01" min="0" max="100" value="0" oninput="recalc()"></td>
        <td class="row-total fw-semibold">₹0.00</td>
        <td><span class="remove-row" onclick="removeRow(${i})"><i class="bi bi-x-circle-fill"></i></span></td>
    </tr>`;
    $('#itemsBody').append(row);
    $(`#row-${i} .select2`).select2({ theme:'bootstrap-5', width:'100%' });
    recalc();
}

function onProductChange(sel, i) {
    const opt = $(sel).find(':selected');
    $(`#row-${i} .price-input`).val(opt.data('price') || 0);
    $(`#row-${i} .gst-select`).val(opt.data('gst') || 18);
    recalc();
}
function removeRow(i) { $(`#row-${i}`).remove(); recalc(); }

function recalc() {
    let subtotal=0, totalGst=0, totalDisc=0;
    $('#itemsBody tr').each(function() {
        const qty   = parseFloat($(this).find('.qty-input').val()) || 0;
        const price = parseFloat($(this).find('.price-input').val()) || 0;
        const gst   = parseFloat($(this).find('.gst-select').val()) || 0;
        const disc  = parseFloat($(this).find('input[name$="[discount_percent]"]').val()) || 0;
        const lineS = qty * price;
        const discA = lineS * disc / 100;
        const gstA  = (lineS - discA) * gst / 100;
        const total = lineS - discA + gstA;
        $(this).find('.row-total').text('₹' + total.toFixed(2));
        subtotal += lineS; totalGst += gstA; totalDisc += discA;
    });
    const shipping = parseFloat($('#shippingCost').val()) || 0;
    const grand    = subtotal + totalGst - totalDisc + shipping;
    const paid     = parseFloat($('#paidAmount').val()) || 0;

    $('#s_subtotal').text('₹' + subtotal.toFixed(2));
    $('#s_gst').text('₹' + totalGst.toFixed(2));
    $('#s_disc').text('-₹' + totalDisc.toFixed(2));
    $('#s_total').text('₹' + grand.toFixed(2));
    $('#s_paid').text('₹' + paid.toFixed(2));
    $('#s_due').text('₹' + Math.max(0, grand - paid).toFixed(2));
    $('#grandTotalDisplay').text('₹' + grand.toFixed(2));
}

$('#addRowBtn').click(() => addRow());
$('#paidAmount').on('input', recalc);
addRow(); // start with one row
</script>
@endpush

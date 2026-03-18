@extends('layouts.admin')
@section('title', 'Purchase ' . $purchase->invoice_number)
@section('page-title', 'Purchase Detail')

@section('content')
@include('partials._alerts')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-bold">{{ $purchase->invoice_number }}</h5>
        <small class="text-muted">
            {{ $purchase->purchase_date->format('d M Y') }}
            &nbsp;·&nbsp; {{ $purchase->supplier->name }}
            &nbsp;·&nbsp; By {{ $purchase->createdBy->name }}
        </small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.purchases.invoice', $purchase) }}"
           class="btn btn-success btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i>Download Invoice
        </a>
        <a href="{{ route('admin.purchases.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-3">

    {{-- ── Left: Items Table ── --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">
                Items Purchased
                <span class="badge bg-secondary ms-2">{{ $purchase->items->count() }} items</span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Disc</th>
                            <th class="text-end">GST</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($purchase->items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold small">{{ $item->product->name }}</div>
                            <div class="text-muted" style="font-size:11px">
                                {{ $item->product->sku }} &nbsp;·&nbsp; {{ $item->unit }}
                            </div>
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">₹{{ number_format($item->purchase_price, 2) }}</td>
                        <td class="text-end text-success">
                            {{ $item->discount_percent > 0 ? $item->discount_percent.'%' : '—' }}
                        </td>
                        <td class="text-end">
                            {{ $item->gst_percent }}%
                            <div class="text-muted" style="font-size:10px">
                                ₹{{ number_format($item->gst_amount, 2) }}
                            </div>
                        </td>
                        <td class="text-end fw-semibold">₹{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="5" class="text-end text-muted small">Subtotal</td>
                            <td colspan="2" class="text-end fw-semibold">₹{{ number_format($purchase->subtotal, 2) }}</td>
                        </tr>
                        @if($purchase->total_discount > 0)
                        <tr>
                            <td colspan="5" class="text-end text-muted small">Discount</td>
                            <td colspan="2" class="text-end text-success fw-semibold">-₹{{ number_format($purchase->total_discount, 2) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td colspan="5" class="text-end text-muted small">GST</td>
                            <td colspan="2" class="text-end fw-semibold">₹{{ number_format($purchase->total_gst, 2) }}</td>
                        </tr>
                        @if($purchase->shipping_cost > 0)
                        <tr>
                            <td colspan="5" class="text-end text-muted small">Shipping</td>
                            <td colspan="2" class="text-end fw-semibold">₹{{ number_format($purchase->shipping_cost, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="table-primary">
                            <td colspan="5" class="text-end fw-bold">Grand Total</td>
                            <td colspan="2" class="text-end fw-bold fs-6">₹{{ number_format($purchase->grand_total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if($purchase->notes)
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                <div class="fw-semibold small text-muted mb-1">Notes</div>
                <p class="mb-0 small">{{ $purchase->notes }}</p>
            </div>
        </div>
        @endif
    </div>

    {{-- ── Right: Summary + Payment ── --}}
    <div class="col-lg-4">

        {{-- Purchase Info --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Purchase Info</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Invoice No</dt>
                    <dd class="col-7 fw-semibold">{{ $purchase->invoice_number }}</dd>

                    @if($purchase->reference_number)
                    <dt class="col-5 text-muted">Supplier Ref</dt>
                    <dd class="col-7">{{ $purchase->reference_number }}</dd>
                    @endif

                    <dt class="col-5 text-muted">Date</dt>
                    <dd class="col-7">{{ $purchase->purchase_date->format('d M Y') }}</dd>

                    @if($purchase->due_date)
                    <dt class="col-5 text-muted">Due Date</dt>
                    <dd class="col-7">{{ $purchase->due_date->format('d M Y') }}</dd>
                    @endif

                    <dt class="col-5 text-muted">Supplier</dt>
                    <dd class="col-7">
                        <a href="{{ route('admin.suppliers.show', $purchase->supplier) }}"
                           class="text-decoration-none">
                            {{ $purchase->supplier->name }}
                        </a>
                    </dd>

                    <dt class="col-5 text-muted">Status</dt>
                    <dd class="col-7">{!! $purchase->status_badge !!}</dd>
                </dl>
            </div>
        </div>

        {{-- Payment Summary --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Payment</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Grand Total</span>
                    <strong>₹{{ number_format($purchase->grand_total, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Paid</span>
                    <span class="text-success fw-semibold">₹{{ number_format($purchase->paid_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted small">Balance Due</span>
                    <span class="{{ $purchase->due_amount > 0 ? 'text-danger' : 'text-success' }} fw-bold">
                        ₹{{ number_format($purchase->due_amount, 2) }}
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted small">Payment Method</span>
                    <span class="badge bg-light text-dark border">{{ strtoupper($purchase->payment_method) }}</span>
                </div>
                <div>{!! $purchase->payment_status_badge !!}</div>
            </div>
        </div>

        {{-- Add Payment (if not fully paid) --}}
        @if($purchase->payment_status !== 'paid')
        <div class="card border-0 shadow-sm border-warning">
            <div class="card-header bg-warning bg-opacity-10 fw-semibold text-warning">
                <i class="bi bi-cash-coin me-2"></i>Record Payment
            </div>
            <div class="card-body">
                <form action="{{ route('admin.purchases.payment', $purchase) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Amount (₹)</label>
                    <input type="number" name="amount" class="form-control form-control-sm"
                           step="0.01" min="0.01"
                           max="{{ $purchase->due_amount }}"
                           placeholder="Enter amount paid"
                           value="{{ $purchase->due_amount }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Payment Method</label>
                    <select name="payment_method" class="form-select form-select-sm">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="upi">UPI</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning btn-sm w-100 fw-semibold">
                    <i class="bi bi-check-circle me-1"></i>Record Payment
                </button>
                </form>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Sale ' . $sale->invoice_number)
@section('page-title', 'Sale Detail')

@section('content')
@include('partials._alerts')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-bold">{{ $sale->invoice_number }}</h5>
        <small class="text-muted">{{ $sale->sale_date->format('d M Y, h:i A') }} &nbsp;·&nbsp; {{ $sale->createdBy->name }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.sales.invoice', $sale) }}" class="btn btn-success btn-sm" target="_blank">
            <i class="bi bi-printer me-1"></i>Print Invoice
        </a>
        <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-3">
    {{-- Items --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Items Sold</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th><th>Product</th><th>HSN</th>
                            <th>Qty</th><th>Rate</th><th>Disc</th><th>GST</th><th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($sale->items as $i => $item)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->product->name }}</div>
                            <div class="text-muted" style="font-size:11px">{{ $item->product->sku }}</div>
                        </td>
                        <td class="text-muted small">{{ $item->product->hsn_code ?? '-' }}</td>
                        <td>{{ $item->quantity }} {{ $item->unit }}</td>
                        <td>₹{{ number_format($item->selling_price, 2) }}</td>
                        <td>{{ $item->discount_percent > 0 ? $item->discount_percent.'%' : '-' }}</td>
                        <td>{{ $item->gst_percent }}%
                            <div class="text-muted" style="font-size:10px">₹{{ number_format($item->gst_amount,2) }}</div>
                        </td>
                        <td class="fw-semibold">₹{{ number_format($item->total, 2) }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Summary --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Summary</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-6 text-muted">Customer</dt>
                    <dd class="col-6">{{ $sale->customer?->name ?? 'Walk-in' }}</dd>
                    <dt class="col-6 text-muted">Subtotal</dt>
                    <dd class="col-6">₹{{ number_format($sale->subtotal, 2) }}</dd>
                    <dt class="col-6 text-muted">Discount</dt>
                    <dd class="col-6 text-success">-₹{{ number_format($sale->total_discount, 2) }}</dd>
                    @if(!$sale->is_interstate)
                    <dt class="col-6 text-muted">CGST</dt>
                    <dd class="col-6">₹{{ number_format($sale->cgst, 2) }}</dd>
                    <dt class="col-6 text-muted">SGST</dt>
                    <dd class="col-6">₹{{ number_format($sale->sgst, 2) }}</dd>
                    @else
                    <dt class="col-6 text-muted">IGST</dt>
                    <dd class="col-6">₹{{ number_format($sale->igst, 2) }}</dd>
                    @endif
                    <dt class="col-6 text-muted">Round Off</dt>
                    <dd class="col-6">₹{{ number_format($sale->round_off, 2) }}</dd>
                </dl>
                <hr class="my-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold fs-6">Grand Total</span>
                    <span class="fw-bold fs-5 text-primary">₹{{ number_format($sale->grand_total, 2) }}</span>
                </div>
                <dl class="row mb-0 small">
                    <dt class="col-6 text-muted">Paid</dt>
                    <dd class="col-6 text-success fw-semibold">₹{{ number_format($sale->paid_amount, 2) }}</dd>
                    <dt class="col-6 text-muted">Change</dt>
                    <dd class="col-6">₹{{ number_format($sale->change_amount, 2) }}</dd>
                    @if($sale->due_amount > 0)
                    <dt class="col-6 text-muted">Balance Due</dt>
                    <dd class="col-6 text-danger fw-semibold">₹{{ number_format($sale->due_amount, 2) }}</dd>
                    @endif
                    <dt class="col-6 text-muted">Payment</dt>
                    <dd class="col-6">{{ strtoupper($sale->payment_method) }}</dd>
                </dl>
                <div class="mt-2">
                    {!! $sale->payment_status_badge !!} {!! $sale->status_badge !!}
                </div>
            </div>
        </div>

        {{-- GST Summary --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold small">GST Breakdown</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0 small">
                    <thead class="table-light">
                        <tr><th>HSN</th><th>Rate</th><th>Taxable</th><th>Tax</th></tr>
                    </thead>
                    <tbody>
                    @foreach($sale->items->groupBy('gst_percent') as $rate => $group)
                    <tr>
                        <td>{{ $group->first()->product->hsn_code ?? '-' }}</td>
                        <td>{{ $rate }}%</td>
                        <td>₹{{ number_format($group->sum(fn($i) => $i->subtotal - $i->discount_amount), 2) }}</td>
                        <td>₹{{ number_format($group->sum('gst_amount'), 2) }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

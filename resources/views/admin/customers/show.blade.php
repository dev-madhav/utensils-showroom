@extends('layouts.admin')
@section('title', 'Customer Detail')
@section('page-title', 'Customer Detail')
@section('content')
@include('partials._alerts')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-bold">{{ $customer->name }}</h5>
        <small class="text-muted">{{ $customer->phone }} @if($customer->email) · {{ $customer->email }} @endif</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Customer Info</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Type</dt>
                    <dd class="col-7">
                        @if($customer->customer_type === 'vip') <span class="badge bg-warning text-dark">⭐ VIP</span>
                        @elseif($customer->customer_type === 'wholesale') <span class="badge bg-info">Wholesale</span>
                        @else <span class="badge bg-secondary">Retail</span> @endif
                    </dd>
                    <dt class="col-5 text-muted">Phone</dt>
                    <dd class="col-7">{{ $customer->phone }}</dd>
                    @if($customer->email)
                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7">{{ $customer->email }}</dd>
                    @endif
                    @if($customer->gst_number)
                    <dt class="col-5 text-muted">GSTIN</dt>
                    <dd class="col-7 fw-semibold">{{ $customer->gst_number }}</dd>
                    @endif
                    @if($customer->city)
                    <dt class="col-5 text-muted">Location</dt>
                    <dd class="col-7">{{ $customer->city }}, {{ $customer->state }}</dd>
                    @endif
                </dl>
            </div>
        </div>
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Purchase Summary</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Total Orders</span>
                    <strong>{{ $customer->sales()->count() }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Total Spent</span>
                    <strong class="text-success">₹{{ number_format($customer->sales()->sum('grand_total'), 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted small">Outstanding</span>
                    <span class="text-danger fw-semibold">₹{{ number_format($customer->outstanding_balance, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Sales History</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Invoice</th><th>Date</th><th>Amount</th><th>Payment</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                    @forelse($customer->sales()->latest('sale_date')->paginate(10) as $sale)
                    <tr>
                        <td><a href="{{ route('admin.sales.show', $sale) }}" class="fw-semibold text-decoration-none">{{ $sale->invoice_number }}</a></td>
                        <td>{{ $sale->sale_date->format('d M Y') }}</td>
                        <td><strong>₹{{ number_format($sale->grand_total, 2) }}</strong></td>
                        <td>{{ strtoupper($sale->payment_method) }}</td>
                        <td>{!! $sale->payment_status_badge !!}</td>
                        <td>
                            <a href="{{ route('admin.sales.invoice', $sale) }}" target="_blank"
                               class="btn btn-sm btn-outline-success"><i class="bi bi-printer"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No sales yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

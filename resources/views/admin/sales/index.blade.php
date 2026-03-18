{{-- ══════════════════════════════════════════════════
    resources/views/admin/sales/index.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Sales')
@section('page-title','Sales Management')

@section('content')
@include('partials._alerts')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap gap-2 align-items-center">
        <h6 class="mb-0 me-auto fw-semibold">All Sales</h6>
        <a href="{{ route('admin.sales.pos') }}" class="btn btn-success btn-sm">
            <i class="bi bi-receipt-cutoff me-1"></i>New Sale (POS)
        </a>
    </div>

    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="Invoice number...">
            </div>
            <div class="col-md-2">
                <select name="payment_status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="paid"    {{ request('payment_status')=='paid'    ? 'selected':'' }}>Paid</option>
                    <option value="partial" {{ request('payment_status')=='partial' ? 'selected':'' }}>Partial</option>
                    <option value="unpaid"  {{ request('payment_status')=='unpaid'  ? 'selected':'' }}>Unpaid</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
            </div>
            <div class="col-md-2 text-end">
                <a href="{{ route('admin.reports.sales') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-file-earmark-bar-graph me-1"></i>Sales Report
                </a>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Date & Time</th>
                        <th>Items</th>
                        <th>GST</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td>
                        <a href="{{ route('admin.sales.show', $sale) }}" class="fw-semibold text-decoration-none">
                            {{ $sale->invoice_number }}
                        </a>
                        <div class="text-muted" style="font-size:11px">{{ $sale->createdBy->name }}</div>
                    </td>
                    <td>
                        @if($sale->customer)
                            <a href="{{ route('admin.customers.show', $sale->customer) }}" class="text-decoration-none">
                                {{ $sale->customer->name }}
                            </a>
                        @else
                            <span class="text-muted">Walk-in</span>
                        @endif
                    </td>
                    <td>
                        {{ $sale->sale_date->format('d M Y') }}
                        <div class="text-muted" style="font-size:11px">{{ $sale->sale_date->format('h:i A') }}</div>
                    </td>
                    <td><span class="badge bg-secondary">{{ $sale->items->count() }}</span></td>
                    <td>₹{{ number_format($sale->total_gst, 2) }}</td>
                    <td><strong>₹{{ number_format($sale->grand_total, 2) }}</strong></td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ strtoupper($sale->payment_method) }}</span>
                        {!! $sale->payment_status_badge !!}
                    </td>
                    <td>{!! $sale->status_badge !!}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.sales.show', $sale) }}"
                               class="btn btn-sm btn-outline-primary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.sales.invoice', $sale) }}"
                               class="btn btn-sm btn-outline-success" title="Invoice" target="_blank">
                                <i class="bi bi-printer"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-5">No sales found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $sales->links() }}</div>
    </div>
</div>
@endsection

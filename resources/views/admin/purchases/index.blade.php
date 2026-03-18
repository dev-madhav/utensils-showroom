{{-- ══════════════════════════════════════════════════
    resources/views/admin/purchases/index.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Purchases')
@section('page-title','Purchase Management')

@section('content')
@include('partials._alerts')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap gap-2 align-items-center">
        <h6 class="mb-0 me-auto fw-semibold">All Purchases</h6>
        <a href="{{ route('admin.purchases.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i>New Purchase
        </a>
    </div>

    {{-- Filters --}}
    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="Invoice / Reference...">
            </div>
            <div class="col-md-2">
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">All Suppliers</option>
                    @foreach($suppliers as $s)
                    <option value="{{ $s->id }}" {{ request('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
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
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Invoice</th>
                        <th>Supplier</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($purchases as $purchase)
                <tr>
                    <td>
                        <a href="{{ route('admin.purchases.show', $purchase) }}" class="fw-semibold text-decoration-none">
                            {{ $purchase->invoice_number }}
                        </a>
                        @if($purchase->reference_number)
                        <div class="text-muted" style="font-size:11px">Ref: {{ $purchase->reference_number }}</div>
                        @endif
                    </td>
                    <td>{{ $purchase->supplier->name }}</td>
                    <td>{{ $purchase->purchase_date->format('d M Y') }}</td>
                    <td><span class="badge bg-secondary">{{ $purchase->items->count() }} items</span></td>
                    <td><strong>₹{{ number_format($purchase->grand_total, 2) }}</strong></td>
                    <td class="text-success">₹{{ number_format($purchase->paid_amount, 2) }}</td>
                    <td class="{{ $purchase->due_amount > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                        ₹{{ number_format($purchase->due_amount, 2) }}
                    </td>
                    <td>{!! $purchase->payment_status_badge !!}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.purchases.show', $purchase) }}"
                               class="btn btn-sm btn-outline-primary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.purchases.invoice', $purchase) }}"
                               class="btn btn-sm btn-outline-success" title="Download Invoice" target="_blank">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-5">No purchases found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $purchases->links() }}</div>
    </div>
</div>
@endsection

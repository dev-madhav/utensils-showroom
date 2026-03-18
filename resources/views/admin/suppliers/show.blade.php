@extends('layouts.admin')
@section('title', 'Supplier Detail')
@section('page-title', 'Supplier Detail')
@section('content')
@include('partials._alerts')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0 fw-bold">{{ $supplier->name }}</h5>
        @if($supplier->company_name)
            <small class="text-muted">{{ $supplier->company_name }}</small>
        @endif
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Supplier Info</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Phone</dt>
                    <dd class="col-7">{{ $supplier->phone }}</dd>
                    @if($supplier->alternate_phone)
                    <dt class="col-5 text-muted">Alt Phone</dt>
                    <dd class="col-7">{{ $supplier->alternate_phone }}</dd>
                    @endif
                    @if($supplier->email)
                    <dt class="col-5 text-muted">Email</dt>
                    <dd class="col-7">{{ $supplier->email }}</dd>
                    @endif
                    @if($supplier->gst_number)
                    <dt class="col-5 text-muted">GSTIN</dt>
                    <dd class="col-7 fw-semibold">{{ $supplier->gst_number }}</dd>
                    @endif
                    @if($supplier->pan_number)
                    <dt class="col-5 text-muted">PAN</dt>
                    <dd class="col-7">{{ $supplier->pan_number }}</dd>
                    @endif
                    @if($supplier->city)
                    <dt class="col-5 text-muted">Location</dt>
                    <dd class="col-7">{{ $supplier->city }}, {{ $supplier->state }}</dd>
                    @endif
                    <dt class="col-5 text-muted">Status</dt>
                    <dd class="col-7">
                        @if($supplier->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Purchase Summary</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Total Purchases</span>
                    <strong>₹{{ number_format($supplier->purchases()->sum('grand_total'), 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Total Paid</span>
                    <span class="text-success fw-semibold">₹{{ number_format($supplier->purchases()->sum('paid_amount'), 2) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted small">Balance Due</span>
                    <span class="text-danger fw-semibold">₹{{ number_format($supplier->purchases()->sum('due_amount'), 2) }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Purchase History</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Invoice</th><th>Date</th><th>Items</th><th>Total</th><th>Paid</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse($purchases as $purchase)
                    <tr>
                        <td>
                            <a href="{{ route('admin.purchases.show', $purchase) }}" class="fw-semibold text-decoration-none">
                                {{ $purchase->invoice_number }}
                            </a>
                        </td>
                        <td>{{ $purchase->purchase_date->format('d M Y') }}</td>
                        <td>{{ $purchase->items->count() }}</td>
                        <td><strong>₹{{ number_format($purchase->grand_total, 2) }}</strong></td>
                        <td class="text-success">₹{{ number_format($purchase->paid_amount, 2) }}</td>
                        <td>{!! $purchase->payment_status_badge !!}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No purchases yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $purchases->links() }}</div>
        </div>
    </div>
</div>
@endsection

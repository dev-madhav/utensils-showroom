@extends('layouts.admin')
@section('title', 'Suppliers')
@section('page-title', 'Supplier Management')
@section('content')
@include('partials._alerts')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold">All Suppliers</h6>
        <a href="{{ route('admin.suppliers.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Add Supplier
        </a>
    </div>
    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="Name, phone, GST...">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active"   {{ request('status')==='active'   ? 'selected':'' }}>Active</option>
                    <option value="inactive" {{ request('status')==='inactive' ? 'selected':'' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Supplier</th><th>Phone</th><th>GST Number</th>
                        <th>City</th><th>Total Purchases</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($suppliers as $supplier)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $supplier->name }}</div>
                        @if($supplier->company_name)
                            <div class="text-muted small">{{ $supplier->company_name }}</div>
                        @endif
                        @if($supplier->email)
                            <div class="text-muted small"><i class="bi bi-envelope me-1"></i>{{ $supplier->email }}</div>
                        @endif
                    </td>
                    <td>{{ $supplier->phone }}</td>
                    <td class="text-muted small">{{ $supplier->gst_number ?? '—' }}</td>
                    <td class="text-muted small">{{ $supplier->city ?? '—' }}</td>
                    <td><strong>₹{{ number_format($supplier->purchases()->sum('grand_total'), 2) }}</strong></td>
                    <td>
                        @if($supplier->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.suppliers.show', $supplier) }}"
                               class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST"
                                  onsubmit="return confirm('Delete this supplier?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-building fs-1 d-block mb-3 opacity-25"></i>
                        No suppliers found. <a href="{{ route('admin.suppliers.create') }}">Add your first supplier</a>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $suppliers->links() }}</div>
    </div>
</div>
@endsection

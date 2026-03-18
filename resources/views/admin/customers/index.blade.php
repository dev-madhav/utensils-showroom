@extends('layouts.admin')
@section('title', 'Customers')
@section('page-title', 'Customer Management')
@section('content')
@include('partials._alerts')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold">All Customers</h6>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Add Customer
        </a>
    </div>
    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="Name, phone, email...">
            </div>
            <div class="col-md-2">
                <select name="customer_type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="retail"    {{ request('customer_type')==='retail'    ? 'selected':'' }}>Retail</option>
                    <option value="wholesale" {{ request('customer_type')==='wholesale' ? 'selected':'' }}>Wholesale</option>
                    <option value="vip"       {{ request('customer_type')==='vip'       ? 'selected':'' }}>VIP</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Customer</th><th>Phone</th><th>Type</th>
                        <th>Total Orders</th><th>Total Spent</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $customer->name }}</div>
                        @if($customer->email)
                            <div class="text-muted small">{{ $customer->email }}</div>
                        @endif
                        @if($customer->gst_number)
                            <div class="text-muted small"><i class="bi bi-building me-1"></i>{{ $customer->gst_number }}</div>
                        @endif
                    </td>
                    <td>{{ $customer->phone }}</td>
                    <td>
                        @if($customer->customer_type === 'vip')
                            <span class="badge bg-warning text-dark">⭐ VIP</span>
                        @elseif($customer->customer_type === 'wholesale')
                            <span class="badge bg-info">Wholesale</span>
                        @else
                            <span class="badge bg-secondary">Retail</span>
                        @endif
                    </td>
                    <td>{{ $customer->sales()->count() }}</td>
                    <td><strong>₹{{ number_format($customer->sales()->sum('grand_total'), 2) }}</strong></td>
                    <td>
                        @if($customer->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.customers.show', $customer) }}"
                               class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.customers.edit', $customer) }}"
                               class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                                  onsubmit="return confirm('Delete this customer?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-people fs-1 d-block mb-3 opacity-25"></i>
                        No customers found. <a href="{{ route('admin.customers.create') }}">Add your first customer</a>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $customers->links() }}</div>
    </div>
</div>
@endsection

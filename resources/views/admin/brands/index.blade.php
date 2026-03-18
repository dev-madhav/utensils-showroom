@extends('layouts.admin')
@section('title', 'Brands')
@section('page-title', 'Brand Management')
@section('content')
@include('partials._alerts')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold">All Brands</h6>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Add Brand
        </a>
    </div>
    <div class="card-body border-bottom py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="Search brand name...">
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
                <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:50px">#</th>
                        <th style="width:60px">Logo</th>
                        <th>Brand Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($brands as $brand)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($brand->logo)
                            <img src="{{ asset('storage/' . $brand->logo) }}" width="40" height="40"
                                 class="rounded border" style="object-fit:contain">
                        @else
                            <div class="rounded border bg-light d-flex align-items-center justify-content-center"
                                 style="width:40px;height:40px">
                                <i class="bi bi-award text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $brand->name }}</strong>
                        @if($brand->description)
                            <div class="text-muted small text-truncate" style="max-width:200px">
                                {{ $brand->description }}
                            </div>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $brand->slug }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $brand->products_count ?? $brand->products()->count() }} products
                        </span>
                    </td>
                    <td>
                        @if($brand->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.brands.edit', $brand) }}"
                               class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST"
                                  onsubmit="return confirm('Delete this brand?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-award fs-1 d-block mb-3 opacity-25"></i>
                        No brands found. <a href="{{ route('admin.brands.create') }}">Add your first brand</a>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $brands->firstItem() ?? 0 }}–{{ $brands->lastItem() ?? 0 }} of {{ $brands->total() }} brands
            </div>
            {{ $brands->links() }}
        </div>
    </div>
</div>
@endsection

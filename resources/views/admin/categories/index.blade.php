@extends('layouts.admin')
@section('title', 'Categories')
@section('page-title', 'Category Management')

@section('content')
@include('partials._alerts')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold">All Categories</h6>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Add Category
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px">#</th>
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Parent</th>
                        <th>Products</th>
                        <th>Sort</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}"
                                 width="36" height="36"
                                 class="rounded me-2 border object-fit-cover"
                                 style="object-fit:cover">
                        @endif
                        <strong>{{ $category->name }}</strong>
                        @if($category->children->count() > 0)
                            <span class="badge bg-info ms-1">
                                {{ $category->children->count() }} sub
                            </span>
                        @endif
                    </td>
                    <td class="text-muted small">{{ $category->slug }}</td>
                    <td>{{ $category->parent?->name ?? '—' }}</td>
                    <td>
                        <span class="badge bg-secondary">
                            {{ $category->products()->count() }} products
                        </span>
                    </td>
                    <td>{{ $category->sort_order }}</td>
                    <td>
                        @if($category->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete {{ addslashes($category->name) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-5">
                        <i class="bi bi-tags fs-1 d-block mb-3 opacity-25"></i>
                        No categories found.
                        <a href="{{ route('admin.categories.create') }}">Add your first category</a>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $categories->links() }}</div>
    </div>
</div>
@endsection

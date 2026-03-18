@extends('layouts.admin')
@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')
@include('partials._alerts')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Edit: {{ $category->name }}</span>
                <span class="badge bg-secondary">{{ $category->products()->count() }} products</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.update', $category) }}"
                      method="POST"
                      enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Category Name <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $category->name) }}"
                           class="form-control @error('name') is-invalid @enderror"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Parent Category</label>
                    <select name="parent_id" class="form-select">
                        <option value="">— None (Top Level) —</option>
                        @foreach($parents as $parent)
                        <option value="{{ $parent->id }}"
                            {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description"
                              rows="3"
                              class="form-control">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sort Order</label>
                        <input type="number"
                               name="sort_order"
                               value="{{ old('sort_order', $category->sort_order) }}"
                               class="form-control"
                               min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active"
                                {{ old('status', $category->status) === 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive"
                                {{ old('status', $category->status) === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Category Image</label>

                    @if($category->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $category->image) }}"
                             class="rounded border"
                             style="max-height:80px"
                             id="img-preview">
                        <div class="form-text">Current image — upload a new one to replace it</div>
                    </div>
                    @else
                    <div class="mb-2">
                        <img id="img-preview" src="" class="rounded border d-none" style="max-height:80px">
                    </div>
                    @endif

                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">Leave blank to keep current image. Max 1MB.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle-fill me-2"></i>Update Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}"
                       class="btn btn-outline-secondary px-4">Cancel</a>
                </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('[name=image]').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('img-preview');
        preview.src = e.target.result;
        preview.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});
</script>
@endpush

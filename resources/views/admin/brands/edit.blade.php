@extends('layouts.admin')
@section('title', 'Edit Brand')
@section('page-title', 'Edit Brand')

@section('content')
@include('partials._alerts')

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Edit: {{ $brand->name }}</span>
                <span class="badge bg-secondary">{{ $brand->products()->count() }} products</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Brand Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $brand->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="3"
                              class="form-control">{{ old('description', $brand->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="active"   {{ old('status', $brand->status) === 'active'   ? 'selected':'' }}>Active</option>
                        <option value="inactive" {{ old('status', $brand->status) === 'inactive' ? 'selected':'' }}>Inactive</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Brand Logo</label>

                    @if($brand->logo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $brand->logo) }}"
                             id="logo-preview"
                             class="rounded border"
                             style="max-height:80px">
                        <div class="form-text">Current logo — upload a new one to replace it</div>
                    </div>
                    @else
                    <div class="mb-2">
                        <img id="logo-preview" src="" class="rounded border d-none" style="max-height:80px">
                    </div>
                    @endif

                    <input type="file" name="logo" id="logo-input"
                           class="form-control" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">Leave blank to keep current logo. Max 1MB.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle-fill me-2"></i>Update Brand
                    </button>
                    <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('logo-input').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('logo-preview');
        preview.src = e.target.result;
        preview.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});
</script>
@endpush

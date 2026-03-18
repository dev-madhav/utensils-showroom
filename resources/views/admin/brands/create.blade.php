@extends('layouts.admin')
@section('title', 'Add Brand')
@section('page-title', 'Add Brand')

@section('content')
@include('partials._alerts')

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">New Brand</div>
            <div class="card-body">
                <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Brand Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="e.g. Prestige" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="3" class="form-control"
                              placeholder="Optional description...">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active"   {{ old('status','active') === 'active'   ? 'selected':'' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected':'' }}>Inactive</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Brand Logo</label>
                    <input type="file" name="logo" id="logo-input"
                           class="form-control" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">Optional. JPG, PNG or WebP. Max 1MB.</div>
                    <div class="mt-2" id="logo-preview-wrap" style="display:none">
                        <img id="logo-preview" src="" class="rounded border mt-1" style="max-height:80px">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle-fill me-2"></i>Save Brand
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
        document.getElementById('logo-preview').src = e.target.result;
        document.getElementById('logo-preview-wrap').style.display = 'block';
    };
    reader.readAsDataURL(file);
});
</script>
@endpush

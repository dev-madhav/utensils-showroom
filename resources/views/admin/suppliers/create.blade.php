@extends('layouts.admin')
@section('title', 'Add Supplier')
@section('page-title', 'Add Supplier')
@section('content')
@include('partials._alerts')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">New Supplier</div>
            <div class="card-body">
                <form action="{{ route('admin.suppliers.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Supplier Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Company Name</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Alternate Phone</label>
                        <input type="text" name="alternate_phone" value="{{ old('alternate_phone') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">GST Number</label>
                        <input type="text" name="gst_number" value="{{ old('gst_number') }}"
                               class="form-control text-uppercase" placeholder="e.g. 27ABCDE1234F1Z5">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">PAN Number</label>
                        <input type="text" name="pan_number" value="{{ old('pan_number') }}"
                               class="form-control text-uppercase">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active"   {{ old('status','active')==='active'   ? 'selected':'' }}>Active</option>
                            <option value="inactive" {{ old('status')==='inactive' ? 'selected':'' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" rows="2" class="form-control">{{ old('address') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">City</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">State</label>
                        <input type="text" name="state" value="{{ old('state') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Pincode</label>
                        <input type="text" name="pincode" value="{{ old('pincode') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Opening Balance (₹)</label>
                        <input type="number" name="opening_balance" value="{{ old('opening_balance', 0) }}"
                               class="form-control" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Balance Type</label>
                        <select name="balance_type" class="form-select">
                            <option value="payable"    {{ old('balance_type','payable')==='payable'    ? 'selected':'' }}>Payable (we owe them)</option>
                            <option value="receivable" {{ old('balance_type')==='receivable' ? 'selected':'' }}>Receivable (they owe us)</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="2" class="form-control"
                                  placeholder="Optional notes...">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle-fill me-2"></i>Save Supplier
                    </button>
                    <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

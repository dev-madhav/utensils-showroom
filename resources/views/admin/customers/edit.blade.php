@extends('layouts.admin')
@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')
@section('content')
@include('partials._alerts')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Edit: {{ $customer->name }}</div>
            <div class="card-body">
                <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $customer->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}"
                               class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" value="{{ old('email', $customer->email) }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Customer Type</label>
                        <select name="customer_type" class="form-select">
                            <option value="retail"    {{ old('customer_type',$customer->customer_type)==='retail'    ? 'selected':'' }}>Retail</option>
                            <option value="wholesale" {{ old('customer_type',$customer->customer_type)==='wholesale' ? 'selected':'' }}>Wholesale</option>
                            <option value="vip"       {{ old('customer_type',$customer->customer_type)==='vip'       ? 'selected':'' }}>VIP</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">GST Number</label>
                        <input type="text" name="gst_number" value="{{ old('gst_number', $customer->gst_number) }}"
                               class="form-control text-uppercase">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active"   {{ old('status',$customer->status)==='active'   ? 'selected':'' }}>Active</option>
                            <option value="inactive" {{ old('status',$customer->status)==='inactive' ? 'selected':'' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" rows="2" class="form-control">{{ old('address', $customer->address) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">City</label>
                        <input type="text" name="city" value="{{ old('city', $customer->city) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">State</label>
                        <input type="text" name="state" value="{{ old('state', $customer->state) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Pincode</label>
                        <input type="text" name="pincode" value="{{ old('pincode', $customer->pincode) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $customer->notes) }}</textarea>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle-fill me-2"></i>Update Customer
                    </button>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

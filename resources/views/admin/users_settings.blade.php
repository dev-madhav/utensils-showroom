{{-- ══════════════════════════════════════════════════
    resources/views/admin/users/index.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Users')
@section('page-title','User Management')

@section('content')
@include('partials._alerts')

<div class="row g-3">
    {{-- User List --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex align-items-center gap-2">
                <span class="fw-semibold me-auto">All Users</span>
                <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-plus me-1"></i>Add User
                </button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>User</th><th>Role</th><th>Last Login</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $user->avatar_url }}" width="36" height="36" class="rounded-circle">
                                <div>
                                    <div class="fw-semibold small">{{ $user->name }}</div>
                                    <div class="text-muted" style="font-size:11px">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $user->role?->name }}</span>
                        </td>
                        <td class="text-muted small">
                            {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}"
                                            title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="bi bi-{{ $user->is_active ? 'pause' : 'play' }}-fill"></i>
                                    </button>
                                </form>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Delete user {{ $user->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No users found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $users->links() }}</div>
        </div>
    </div>

    {{-- Roles --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Roles</div>
            <div class="card-body p-0">
                @foreach($roles as $role)
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <div>
                        <div class="fw-semibold small">{{ $role->name }}</div>
                        <div class="text-muted" style="font-size:11px">{{ $role->users_count ?? $role->users->count() }} users</div>
                    </div>
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-xs btn-outline-secondary btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Add User Modal --}}
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                        <select name="role_id" class="form-select" required>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" minlength="8" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">Active</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Create User</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- ══════════════════════════════════════════════════
    resources/views/admin/settings/index.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Settings')
@section('page-title','System Settings')

@section('content')
@include('partials._alerts')

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Company Information</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Company Name</label>
                        <input type="text" name="company_name" value="{{ $settings['company_name']->value ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="company_email" value="{{ $settings['company_email']->value ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="company_phone" value="{{ $settings['company_phone']->value ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">GST Number</label>
                        <input type="text" name="company_gst" value="{{ $settings['company_gst']->value ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">PAN Number</label>
                        <input type="text" name="company_pan" value="{{ $settings['company_pan']->value ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Invoice Prefix</label>
                        <input type="text" name="invoice_prefix" value="{{ $settings['invoice_prefix']->value ?? 'INV' }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="company_address" rows="2" class="form-control">{{ $settings['company_address']->value ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">City</label>
                        <input type="text" name="company_city" value="{{ $settings['company_city']->value ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">State</label>
                        <input type="text" name="company_state" value="{{ $settings['company_state']->value ?? '' }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Pincode</label>
                        <input type="text" name="company_pincode" value="{{ $settings['company_pincode']->value ?? '' }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Invoice Footer Text</label>
                        <input type="text" name="invoice_footer_text"
                               value="{{ $settings['invoice_footer_text']->value ?? 'Thank you for your business!' }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Inventory Settings</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Low Stock Threshold</label>
                        <input type="number" name="low_stock_threshold"
                               value="{{ $settings['low_stock_threshold']->value ?? 10 }}" class="form-control" min="1">
                        <div class="form-text">Alert when stock falls below this number globally</div>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="enable_barcode" value="1"
                                   id="enableBarcode" {{ ($settings['enable_barcode']->value ?? '1') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="enableBarcode">Enable Barcode Scanning</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Company Logo</div>
            <div class="card-body text-center">
                @if(isset($settings['company_logo']) && $settings['company_logo']->value)
                <img src="{{ asset('storage/'.$settings['company_logo']->value) }}" class="img-fluid mb-3 rounded" style="max-height:80px">
                @endif
                <input type="file" name="company_logo" class="form-control form-control-sm" accept="image/*">
                <div class="form-text">Shown on invoices</div>
            </div>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle-fill me-2"></i>Save Settings
            </button>
        </div>
    </div>
</div>
</form>
@endsection

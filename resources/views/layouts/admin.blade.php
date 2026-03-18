<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') — {{ setting('company_name', 'Utensils Showroom') }}</title>
<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<!-- DataTables Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<!-- Toastr -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- Select2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">

<style>
:root {
    --sidebar-width: 240px;
    --sidebar-bg: #1a1f2e;
    --sidebar-text: #8a97b8;
    --sidebar-hover-bg: rgba(255,255,255,.05);
    --sidebar-active-bg: rgba(79,142,247,.15);
    --sidebar-active-border: #4f8ef7;
    --topbar-h: 56px;
    --accent: #4f8ef7;
}
* { box-sizing: border-box; }
body { background: #f0f2f7; font-family: 'Segoe UI', system-ui, sans-serif; font-size: .875rem; }

/* ── Sidebar ─────────────────────── */
#sidebar {
    position: fixed; top: 0; left: 0;
    width: var(--sidebar-width); height: 100vh;
    background: var(--sidebar-bg);
    overflow-y: auto; overflow-x: hidden;
    display: flex; flex-direction: column;
    z-index: 1040;
    transition: transform .3s ease;
}
#sidebar::-webkit-scrollbar { width: 4px; }
#sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.1); border-radius: 2px; }

.sidebar-brand {
    padding: 18px 20px 14px;
    border-bottom: 1px solid rgba(255,255,255,.06);
    flex-shrink: 0;
}
.sidebar-brand .brand-name { color: #fff; font-weight: 700; font-size: 1rem; display: flex; align-items: center; gap: 8px; }
.sidebar-brand .brand-sub  { color: #4a556e; font-size: .72rem; margin-top: 3px; }

.nav-section {
    padding: 12px 16px 4px;
    font-size: .68rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .8px;
    color: #3d4f6b;
}
.sidebar-link {
    display: flex; align-items: center; gap: 10px;
    padding: 8px 16px;
    color: var(--sidebar-text);
    font-size: .825rem;
    text-decoration: none;
    border-left: 3px solid transparent;
    margin: 1px 0;
    transition: all .15s ease;
}
.sidebar-link:hover {
    color: #c5d0ea;
    background: var(--sidebar-hover-bg);
}
.sidebar-link.active {
    color: #fff;
    background: var(--sidebar-active-bg);
    border-left-color: var(--sidebar-active-border);
}
.sidebar-link .nav-icon { width: 18px; font-size: 1rem; text-align: center; flex-shrink: 0; }
.nav-badge { margin-left: auto; padding: 2px 6px; border-radius: 10px; font-size: .68rem; font-weight: 600; }

/* ── Main ─────────────────────────── */
#main { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }

/* ── Topbar ─────────────────────── */
#topbar {
    height: var(--topbar-h);
    background: #fff;
    border-bottom: 1px solid #e8ecf4;
    position: sticky; top: 0; z-index: 999;
    display: flex; align-items: center;
    padding: 0 24px; gap: 16px;
    flex-shrink: 0;
}
.topbar-title { font-size: .95rem; font-weight: 600; color: #2c3e50; flex: 1; }
.topbar-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    background: rgba(79,142,247,.15);
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; font-weight: 600; color: var(--accent);
}

/* ── Content ─────────────────────── */
.main-content { flex: 1; padding: 20px 24px; }

/* ── Cards ─────────────────────── */
.stat-card {
    background: #fff; border-radius: 12px;
    border: 1px solid #edf0f7; padding: 18px 20px;
    transition: transform .2s, box-shadow .2s;
}
.stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.07); }
.stat-icon {
    width: 46px; height: 46px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; flex-shrink: 0;
}
.stat-value { font-size: 1.55rem; font-weight: 700; line-height: 1.2; }
.stat-label { font-size: .78rem; color: #6c757d; margin-top: 2px; }
.stat-trend { font-size: .73rem; margin-top: 4px; }

.table-card {
    background: #fff; border-radius: 12px;
    border: 1px solid #edf0f7; padding: 20px;
}
.table-card .card-heading {
    display: flex; justify-content: space-between;
    align-items: center; margin-bottom: 16px;
}
.card-title-text { font-size: .9rem; font-weight: 600; color: #2c3e50; }

/* ── Forms ─────────────────────── */
.form-card {
    background: #fff; border-radius: 12px;
    border: 1px solid #edf0f7; padding: 24px;
}
.form-section-title {
    font-size: .8rem; font-weight: 600; text-transform: uppercase;
    letter-spacing: .5px; color: #6c757d;
    padding-bottom: 8px; border-bottom: 1px solid #edf0f7;
    margin-bottom: 16px;
}
.form-label { font-size: .82rem; font-weight: 500; color: #495057; margin-bottom: 4px; }
.form-control, .form-select {
    border-radius: 8px; border-color: #dde1eb;
    font-size: .85rem;
}
.form-control:focus, .form-select:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(79,142,247,.12);
}

/* ── Tables ─────────────────────── */
.table { font-size: .82rem; }
.table th { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; color: #6c757d; border-top: none; }
.table td { vertical-align: middle; }

/* ── Badges ─────────────────────── */
.badge { font-size: .72rem; font-weight: 500; padding: 4px 8px; border-radius: 6px; }

/* ── Alerts ─────────────────────── */
.alert { border-radius: 10px; border: none; }

/* ── Responsive ─────────────────── */
@media (max-width: 768px) {
    #sidebar { transform: translateX(-100%); }
    #sidebar.show { transform: translateX(0); }
    #main { margin-left: 0; }
}
</style>
@stack('styles')
</head>
<body>

<!-- ══ Sidebar ══ -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-name">
            <span style="background:#4f8ef7;color:#fff;width:28px;height:28px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0">U</span>
            {{ setting('company_name', 'UtensILS') }}
        </div>
        <div class="brand-sub">Showroom Management</div>
    </div>

    <div class="py-2 flex-grow-1">
        <div class="nav-section">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill nav-icon"></i> Dashboard
        </a>

        <div class="nav-section">Catalogue</div>
        <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill nav-icon"></i> Products
            @php $ls = \App\Models\Product::lowStock()->active()->count() @endphp
            @if($ls > 0)<span class="nav-badge bg-danger text-white">{{ $ls }}</span>@endif
        </a>
        <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill nav-icon"></i> Categories
        </a>
        <a href="{{ route('admin.brands.index') }}" class="sidebar-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
            <i class="bi bi-award-fill nav-icon"></i> Brands
        </a>

        <div class="nav-section">Transactions</div>
        <a href="{{ route('admin.sales.pos') }}" class="sidebar-link {{ request()->routeIs('admin.sales.pos') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff nav-icon"></i> POS / Billing
        </a>
        <a href="{{ route('admin.sales.index') }}" class="sidebar-link {{ request()->routeIs('admin.sales.index') ? 'active' : '' }}">
            <i class="bi bi-bag-check-fill nav-icon"></i> Sales
        </a>
        <a href="{{ route('admin.purchases.index') }}" class="sidebar-link {{ request()->routeIs('admin.purchases.*') ? 'active' : '' }}">
            <i class="bi bi-truck-front-fill nav-icon"></i> Purchases
        </a>

        <div class="nav-section">Parties</div>
        <a href="{{ route('admin.customers.index') }}" class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill nav-icon"></i> Customers
        </a>
        <a href="{{ route('admin.suppliers.index') }}" class="sidebar-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-building-fill nav-icon"></i> Suppliers
        </a>

        <div class="nav-section">Inventory</div>
        <a href="{{ route('admin.inventory.index') }}" class="sidebar-link {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard2-data-fill nav-icon"></i> Stock Management
        </a>

        <div class="nav-section">Reports</div>
        <a href="{{ route('admin.reports.sales') }}" class="sidebar-link {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill nav-icon"></i> Sales Report
        </a>
        <a href="{{ route('admin.reports.purchases') }}" class="sidebar-link {{ request()->routeIs('admin.reports.purchase') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph nav-icon"></i> Purchase Report
        </a>
        <a href="{{ route('admin.reports.stock') }}" class="sidebar-link {{ request()->routeIs('admin.reports.stock') ? 'active' : '' }}">
            <i class="bi bi-boxes nav-icon"></i> Stock Report
        </a>
        <a href="{{ route('admin.reports.gst') }}" class="sidebar-link {{ request()->routeIs('admin.reports.gst') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text-fill nav-icon"></i> GST Report
        </a>
        <a href="{{ route('admin.reports.profit') }}" class="sidebar-link {{ request()->routeIs('admin.reports.profit') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow nav-icon"></i> Profit Report
        </a>
        <a href="{{ route('admin.reports.daily') }}" class="sidebar-link {{ request()->routeIs('admin.reports.daily') ? 'active' : '' }}">
            <i class="bi bi-calendar-day-fill nav-icon"></i> Daily Report
        </a>

        @if(auth()->user()->isAdmin())
        <div class="nav-section">Administration</div>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear nav-icon"></i> Users
        </a>
        <a href="{{ route('admin.roles.index') }}" class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock-fill nav-icon"></i> Roles
        </a>
        <a href="{{ route('admin.audit-logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text nav-icon"></i> Audit Logs
        </a>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear-fill nav-icon"></i> Settings
        </a>
        @endif
    </div>

    <div class="px-3 py-3 border-top" style="border-color:rgba(255,255,255,.06)!important">
        <small class="text-muted d-block" style="color:#3d4f6b!important;font-size:.68rem">
            Logged in as<br>
            <span style="color:#8a97b8">{{ auth()->user()->name }}</span>
        </small>
    </div>
</nav>

<!-- ══ Main ══ -->
<div id="main">
    <!-- Topbar -->
    <div id="topbar">
        <button class="btn btn-sm btn-outline-secondary d-md-none me-2" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        <small class="text-muted d-none d-lg-inline">{{ now()->format('l, d M Y') }}</small>

        <!-- Notification bell -->
        @php $lowCount = \App\Models\Product::lowStock()->active()->count(); @endphp
        @if($lowCount > 0)
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-sm btn-outline-danger position-relative">
            <i class="bi bi-bell-fill"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">{{ $lowCount }}</span>
        </a>
        @endif

        <!-- User menu -->
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-light d-flex align-items-center gap-2 text-dark border-0"
                data-bs-toggle="dropdown">
                <div class="topbar-avatar">{{ auth()->user()->initials }}</div>
                <span class="d-none d-md-inline" style="font-size:.82rem">{{ auth()->user()->name }}</span>
                <i class="bi bi-chevron-down" style="font-size:.65rem"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:180px">
                <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->role?->name }}</span></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger">
                            <i class="bi bi-power me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <!-- Alerts -->
    <div class="main-content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// Global CSRF setup
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

// Auto DataTable
$(document).ready(function() {
    $('.data-table').each(function() {
        $(this).DataTable({
            responsive: true,
            pageLength: 25,
            order: [],
            language: { search: '', searchPlaceholder: 'Search...' },
        });
    });
    // Select2
    $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
});

// Toastr config
toastr.options = { closeButton: true, progressBar: true, positionClass: 'toast-top-right', timeOut: 4000 };

// Sidebar mobile toggle
$('#sidebarToggle').click(function() { $('#sidebar').toggleClass('show'); });

// Flash toastr from server
@if(session('toast_success'))
    toastr.success('{{ session("toast_success") }}');
@endif
@if(session('toast_error'))
    toastr.error('{{ session("toast_error") }}');
@endif
</script>
@stack('scripts')
</body>
</html>

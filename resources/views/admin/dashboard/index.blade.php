@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')

{{-- ── KPI Row 1 ── --}}
<div class="row g-3 mb-4">
    @php
    $stats_cards = [
        ['label'=>"Today's Sales",    'value'=>rupees($stats['sales_today']),        'icon'=>'currency-rupee', 'color'=>'#4f8ef7', 'bg'=>'#eef3fd', 'trend'=>$stats['orders_today'].' orders'],
        ['label'=>'Monthly Sales',    'value'=>rupees($stats['sales_month']),         'icon'=>'graph-up-arrow', 'color'=>'#43a047', 'bg'=>'#edf7ee', 'trend'=>'This month'],
        ['label'=>'Monthly Profit',   'value'=>rupees($stats['profit_month']),        'icon'=>'coin',           'color'=>'#7b1fa2', 'bg'=>'#f5eefb', 'trend'=>'Gross profit'],
        ['label'=>'Stock Value',      'value'=>rupees($stats['stock_value']),         'icon'=>'boxes',          'color'=>'#fb8c00', 'bg'=>'#fff4e6', 'trend'=>$stats['total_products'].' products'],
        ['label'=>'Low Stock Items',  'value'=>$stats['low_stock_count'],             'icon'=>'exclamation-triangle-fill','color'=>'#e53935','bg'=>'#fdecea','trend'=>$stats['out_of_stock_count'].' out of stock'],
        ['label'=>'Orders Today',     'value'=>$stats['orders_today'],               'icon'=>'receipt-cutoff', 'color'=>'#0097a7', 'bg'=>'#e0f7fa', 'trend'=>'Completed bills'],
        ['label'=>'Total Customers',  'value'=>number_format($stats['total_customers']),'icon'=>'people-fill', 'color'=>'#5e35b1', 'bg'=>'#ede7f6', 'trend'=>'+'.$stats['new_customers_month'].' this month'],
        ['label'=>'Monthly Purchase', 'value'=>rupees($stats['purchase_month']),      'icon'=>'truck-front-fill','color'=>'#d32f2f','bg'=>'#fdecea','trend'=>'Total purchased'],
    ];
    @endphp

    @foreach($stats_cards as $card)
    <div class="col-md-3 col-sm-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:{{ $card['bg'] }}">
                <i class="bi bi-{{ $card['icon'] }}" style="color:{{ $card['color'] }}"></i>
            </div>
            <div>
                <div class="stat-value">{{ $card['value'] }}</div>
                <div class="stat-label">{{ $card['label'] }}</div>
                <div class="stat-trend text-muted">{{ $card['trend'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── Charts Row ── --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-heading">
                <span class="card-title-text"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Monthly Sales & Purchase</span>
                <small class="text-muted">Last 12 months</small>
            </div>
            <div style="position:relative;height:260px">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="table-card">
            <div class="card-heading">
                <span class="card-title-text"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Category Sales</span>
                <small class="text-muted">This month</small>
            </div>
            <div style="position:relative;height:260px">
                <canvas id="catChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ── Tables Row ── --}}
<div class="row g-3">
    <div class="col-lg-5">
        <div class="table-card">
            <div class="card-heading">
                <span class="card-title-text"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Low Stock Alert</span>
                <a href="{{ route('admin.reports.stock') }}?stock=low" class="btn btn-sm btn-outline-warning">View All</a>
            </div>
            @forelse($lowStockProducts as $p)
            <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                <img src="{{ $p->image_url }}" width="36" height="36" class="rounded object-fit-cover" style="object-fit:cover">
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-semibold text-truncate" style="font-size:.82rem">{{ $p->name }}</div>
                    <small class="text-muted">{{ $p->sku }} · {{ $p->category->name }}</small>
                </div>
                <div class="text-end flex-shrink-0">
                    <div class="{{ $p->stock_quantity <= 0 ? 'text-danger' : 'text-warning' }} fw-bold" style="font-size:.85rem">
                        {{ $p->stock_quantity }} {{ $p->unit }}
                    </div>
                    <small class="text-muted">min: {{ $p->min_stock_alert }}</small>
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-4"><i class="bi bi-check-circle-fill text-success fs-2 d-block mb-2"></i>All products are well-stocked!</div>
            @endforelse
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <div class="card-heading">
                <span class="card-title-text"><i class="bi bi-bag-check-fill text-success me-2"></i>Recent Sales</span>
                <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-outline-success">View All</a>
            </div>
            <table class="table table-hover mb-0">
                <thead><tr>
                    <th>Invoice</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Status</th>
                </tr></thead>
                <tbody>
                @forelse($recentSales as $sale)
                <tr>
                    <td>
                        <a href="{{ route('admin.sales.show', $sale) }}" class="text-decoration-none fw-semibold">{{ $sale->invoice_number }}</a>
                        <div><small class="text-muted">{{ $sale->sale_date->format('d M, h:i A') }}</small></div>
                    </td>
                    <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                    <td><strong>{{ rupees($sale->grand_total) }}</strong></td>
                    <td><span class="badge bg-secondary">{{ strtoupper($sale->payment_method) }}</span></td>
                    <td>{!! $sale->payment_status_badge !!}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">No sales yet today.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const labels = @json($monthlySales->pluck('month'));
const revenue = @json($monthlySales->pluck('revenue'));
const catLabels = @json($categorySales->pluck('name'));
const catData = @json($categorySales->pluck('total'));

// Monthly sales bar chart
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            { label: 'Sales (₹)', data: revenue, backgroundColor: 'rgba(79,142,247,.8)', borderRadius: 5 },
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { ticks: { callback: v => '₹' + (v >= 1000 ? (v/1000).toFixed(0)+'k' : v), font: { size: 11 } } }
        }
    }
});

// Category doughnut
new Chart(document.getElementById('catChart'), {
    type: 'doughnut',
    data: {
        labels: catLabels,
        datasets: [{ data: catData, backgroundColor: ['#4f8ef7','#43a047','#fb8c00','#e53935','#9c27b0','#0097a7','#795548','#607d8b'], borderWidth: 3, borderColor: '#fff' }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '62%',
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 8, boxWidth: 12 } } }
    }
});
</script>
@endpush

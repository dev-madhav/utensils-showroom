{{-- ══════════════════════════════════════════════════
    resources/views/admin/reports/profit.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Profit Report')
@section('page-title','Profit & Loss Report')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="date" name="from_date" value="{{ $from->format('Y-m-d') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <input type="date" name="to_date" value="{{ $to->format('Y-m-d') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Generate</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 text-primary">₹{{ number_format($summary['total_revenue'],2) }}</div>
            <div class="text-muted small">Total Revenue</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 text-danger">₹{{ number_format($summary['total_cost'],2) }}</div>
            <div class="text-muted small">Total Cost</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 text-success">₹{{ number_format($summary['total_profit'],2) }}</div>
            <div class="text-muted small">Net Profit</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 {{ $summary['margin_pct'] > 20 ? 'text-success' : 'text-warning' }}">
                {{ $summary['margin_pct'] }}%
            </div>
            <div class="text-muted small">Profit Margin</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Product-wise Profit</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0 data-table">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Product</th><th>Category</th><th>Qty Sold</th>
                    <th>Revenue</th><th>Cost</th>
                    <th>Profit</th><th>Margin %</th>
                </tr>
            </thead>
            <tbody>
            @foreach($rows as $i => $row)
            @php $margin = $row->net_revenue > 0 ? round(($row->profit/$row->net_revenue)*100,1) : 0; @endphp
            <tr>
                <td>{{ $i+1 }}</td>
                <td>
                    <div class="fw-semibold small">{{ $row->product_name }}</div>
                    <div class="text-muted" style="font-size:10px">{{ $row->sku }}</div>
                </td>
                <td><span class="badge bg-secondary">{{ $row->category_name }}</span></td>
                <td>{{ number_format($row->total_qty,2) }}</td>
                <td>₹{{ number_format($row->net_revenue,2) }}</td>
                <td>₹{{ number_format($row->total_cost,2) }}</td>
                <td class="{{ $row->profit >= 0 ? 'text-success' : 'text-danger' }} fw-semibold">
                    ₹{{ number_format($row->profit,2) }}
                </td>
                <td>
                    <div class="d-flex align-items-center gap-1">
                        <div class="progress flex-grow-1" style="height:6px">
                            <div class="progress-bar {{ $margin > 20 ? 'bg-success' : ($margin > 10 ? 'bg-warning' : 'bg-danger') }}"
                                 style="width:{{ min(100,$margin) }}%"></div>
                        </div>
                        <small>{{ $margin }}%</small>
                    </div>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

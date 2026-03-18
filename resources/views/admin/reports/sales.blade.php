{{-- ══════════════════════════════════════════════════
    resources/views/admin/reports/sales.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','Sales Report')
@section('page-title','Sales Report')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date', $from->format('Y-m-d')) }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date', $to->format('Y-m-d')) }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Generate</button>
                <button type="submit" name="export" value="pdf" class="btn btn-danger btn-sm">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </button>
                <button type="submit" name="export" value="excel" class="btn btn-success btn-sm">
                    <i class="bi bi-file-excel me-1"></i>Excel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-3">
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold fs-5 text-primary">
                {{ $summary['total_orders'] ?? 0 }}
            </div>
            <div class="text-muted small">Total Orders</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-success" style="font-size:15px">
                ₹{{ number_format($summary['total_sales'] ?? 0, 2) }}
            </div>
            <div class="text-muted small">Total Sales</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-info" style="font-size:15px">
                ₹{{ number_format($summary['total_gst'] ?? 0, 2) }}
            </div>
            <div class="text-muted small">Total GST</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-warning" style="font-size:15px">
                ₹{{ number_format($summary['total_discount'] ?? 0, 2) }}
            </div>
            <div class="text-muted small">Total Discount</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-success" style="font-size:15px">
                ₹{{ number_format($summary['total_profit'] ?? 0, 2) }}
            </div>
            <div class="text-muted small">Net Profit</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold" style="font-size:15px">
                ₹{{ number_format($summary['avg_order_value'] ?? 0, 2) }}
            </div>
            <div class="text-muted small">Avg Order</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">
        Sales from {{ $from->format('d M Y') }} to {{ $to->format('d M Y') }}
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0 data-table">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Invoice</th><th>Date</th><th>Customer</th>
                    <th>Subtotal</th><th>GST</th><th>Discount</th>
                    <th>Total</th><th>Payment</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
            @foreach($sales as $i => $sale)
            <tr>
                <td>{{ $i+1 }}</td>
                <td><a href="{{ route('admin.sales.show',$sale) }}">{{ $sale->invoice_number }}</a></td>
                <td>{{ $sale->sale_date->format('d/m/Y') }}</td>
                <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                <td>₹{{ number_format($sale->subtotal,2) }}</td>
                <td>₹{{ number_format($sale->total_gst,2) }}</td>
                <td>₹{{ number_format($sale->total_discount,2) }}</td>
                <td><strong>₹{{ number_format($sale->grand_total,2) }}</strong></td>
                <td>{{ strtoupper($sale->payment_method) }}</td>
                <td>{!! $sale->payment_status_badge !!}</td>
            </tr>
            @endforeach
            </tbody>
            <tfoot class="table-primary fw-semibold">
                <tr>
                    <td colspan="4">Totals</td>
                    <td>₹{{ number_format($sales->sum('subtotal'),2) }}</td>
                    <td>₹{{ number_format($sales->sum('total_gst'),2) }}</td>
                    <td>₹{{ number_format($sales->sum('total_discount'),2) }}</td>
                    <td>₹{{ number_format($sales->sum('grand_total'),2) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection


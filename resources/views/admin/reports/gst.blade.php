{{-- ══════════════════════════════════════════════════
    resources/views/admin/reports/gst.blade.php
══════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title','GST Report')
@section('page-title','GST Report')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">From</label>
                <input type="date" name="from_date" value="{{ $from->format('Y-m-d') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">To</label>
                <input type="date" name="to_date" value="{{ $to->format('Y-m-d') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Generate</button>
                <button type="submit" name="export" value="pdf" class="btn btn-danger btn-sm">PDF</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-primary">₹{{ number_format($totals['taxable'],2) }}</div>
            <div class="text-muted small">Taxable Value</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-success">₹{{ number_format($totals['cgst'],2) }}</div>
            <div class="text-muted small">CGST Collected</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-success">₹{{ number_format($totals['sgst'],2) }}</div>
            <div class="text-muted small">SGST Collected</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-info">₹{{ number_format($totals['igst'],2) }}</div>
            <div class="text-muted small">IGST Collected</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold text-danger">₹{{ number_format($totals['input_gst'],2) }}</div>
            <div class="text-muted small">Input GST (Purchases)</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="fw-bold {{ $totals['gst_payable'] > 0 ? 'text-danger' : 'text-success' }}">
                ₹{{ number_format(abs($totals['gst_payable']),2) }}
            </div>
            <div class="text-muted small">{{ $totals['gst_payable'] > 0 ? 'GST Payable' : 'GST Credit' }}</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Output GST (Sales)</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>HSN</th><th>Rate</th><th>Taxable</th><th>CGST</th><th>SGST</th><th>IGST</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                    @foreach($salesGst as $row)
                    <tr>
                        <td>{{ $row->hsn_code ?? '-' }}</td>
                        <td>{{ $row->gst_percent }}%</td>
                        <td>₹{{ number_format($row->taxable_value,2) }}</td>
                        <td>₹{{ number_format($row->cgst,2) }}</td>
                        <td>₹{{ number_format($row->sgst,2) }}</td>
                        <td>₹{{ number_format($row->igst,2) }}</td>
                        <td><strong>₹{{ number_format($row->total_gst,2) }}</strong></td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="table-success fw-semibold">
                        <tr>
                            <td colspan="2">Total</td>
                            <td>₹{{ number_format($totals['taxable'],2) }}</td>
                            <td>₹{{ number_format($totals['cgst'],2) }}</td>
                            <td>₹{{ number_format($totals['sgst'],2) }}</td>
                            <td>₹{{ number_format($totals['igst'],2) }}</td>
                            <td>₹{{ number_format($totals['total_gst'],2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Input GST (Purchases)</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>HSN</th><th>Rate</th><th>Taxable</th><th>Input GST</th></tr>
                    </thead>
                    <tbody>
                    @foreach($purchaseGst as $row)
                    <tr>
                        <td>{{ $row->hsn_code ?? '-' }}</td>
                        <td>{{ $row->gst_percent }}%</td>
                        <td>₹{{ number_format($row->taxable_value,2) }}</td>
                        <td>₹{{ number_format($row->total_gst,2) }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="table-danger fw-semibold">
                        <tr>
                            <td colspan="3">Total Input GST</td>
                            <td>₹{{ number_format($totals['input_gst'],2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

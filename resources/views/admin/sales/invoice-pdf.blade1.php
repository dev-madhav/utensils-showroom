<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: "DejaVu Sans", sans-serif; font-size:10px; color:#333; }
.page { padding:20px; max-width:800px; margin:auto; }

.header { display:table; width:100%; padding-bottom:12px; border-bottom:2px solid #1a1f2e; margin-bottom:12px; }
.header-left  { display:table-cell; width:60%; vertical-align:top; }
.header-right { display:table-cell; width:40%; vertical-align:top; text-align:right; }
.company-name { font-size:17px; font-weight:bold; color:#1a1f2e; margin-bottom:3px; }
.company-meta { font-size:9px; color:#666; line-height:1.6; }
.invoice-title { font-size:18px; font-weight:bold; color:#1a1f2e; margin-bottom:4px; }
.inv-number { font-size:13px; font-weight:bold; color:#4f8ef7; }
.inv-date { font-size:9px; color:#888; margin-top:3px; }

.parties { display:table; width:100%; margin:12px 0; }
.party { display:table-cell; width:50%; vertical-align:top; padding-right:10px; }
.party-title { font-size:8px; text-transform:uppercase; letter-spacing:.8px; color:#888;
    border-bottom:1px solid #eee; padding-bottom:3px; margin-bottom:5px; }
.party-name { font-size:12px; font-weight:bold; margin-bottom:2px; }
.party-detail { font-size:9px; color:#555; line-height:1.6; }

table.items { width:100%; border-collapse:collapse; margin:12px 0; }
table.items thead tr { background:#1a1f2e; color:#fff; }
table.items th { padding:6px 8px; font-size:9px; text-align:left; }
table.items td { padding:5px 8px; font-size:9px; border-bottom:1px solid #f0f0f0; }
table.items tbody tr:nth-child(even) { background:#fafafa; }
.text-right { text-align:right; }
.text-center { text-align:center; }

.totals-wrap { display:table; width:100%; margin-top:8px; }
.totals-left  { display:table-cell; width:55%; vertical-align:bottom; }
.totals-right { display:table-cell; width:45%; vertical-align:top; }
.total-row { display:table; width:100%; padding:3px 0; }
.total-label { display:table-cell; text-align:right; padding-right:10px; color:#555; }
.total-value { display:table-cell; width:100px; text-align:right; font-weight:bold; }
.grand-row .total-label,
.grand-row .total-value { font-size:13px; font-weight:bold; color:#1a1f2e;
    border-top:2px solid #1a1f2e; padding-top:5px; }

.amount-words { background:#f8f9fa; border-radius:4px; padding:7px 10px; margin:10px 0; font-size:9px; }

.gst-section { margin:10px 0; }
.gst-title { font-size:8px; text-transform:uppercase; letter-spacing:.8px; color:#888; margin-bottom:5px; }
table.gst-table { width:100%; border-collapse:collapse; }
table.gst-table th,
table.gst-table td { border:1px solid #ddd; padding:4px 7px; font-size:9px; text-align:right; }
table.gst-table th { background:#f5f5f5; text-align:center; font-weight:bold; }

.footer { display:table; width:100%; margin-top:18px; padding-top:12px; border-top:1px solid #eee; }
.footer-left  { display:table-cell; width:65%; vertical-align:bottom; }
.footer-right { display:table-cell; width:35%; text-align:center; vertical-align:bottom; }
.terms { font-size:8px; color:#999; line-height:1.7; }
.sig-line { border-top:1px solid #333; padding-top:4px; font-size:9px; font-weight:bold; margin-top:35px; }

.stamp-paid   { position:absolute; top:100px; right:30px; border:3px solid #28a745; color:#28a745;
    font-size:24px; font-weight:bold; padding:4px 12px; transform:rotate(-15deg); opacity:.35; }
.stamp-unpaid { position:absolute; top:100px; right:30px; border:3px solid #dc3545; color:#dc3545;
    font-size:18px; font-weight:bold; padding:4px 10px; transform:rotate(-15deg); opacity:.35; }
</style>
</head>
<body>
<div class="page" style="position:relative">

@if($sale->payment_status === 'paid')
    <div class="stamp-paid">PAID</div>
@elseif($sale->payment_status === 'unpaid')
    <div class="stamp-unpaid">UNPAID</div>
@endif

{{-- Header --}}
<div class="header">
    <div class="header-left">
        @if(isset($settings['company_logo']) && $settings['company_logo'])
        <img src="{{ public_path('storage/'.$settings['company_logo']) }}" style="max-height:45px;margin-bottom:5px"><br>
        @endif
        <div class="company-name">{{ $settings['company_name'] ?? 'Utensils Showroom' }}</div>
        <div class="company-meta">
            {{ $settings['company_address'] ?? '' }}<br>
            Phone: {{ $settings['company_phone'] ?? '' }} &nbsp;|&nbsp; Email: {{ $settings['company_email'] ?? '' }}<br>
            GSTIN: <strong>{{ $settings['company_gst'] ?? '' }}</strong> &nbsp;|&nbsp; PAN: {{ $settings['company_pan'] ?? '' }}
        </div>
    </div>
    <div class="header-right">
        <div class="invoice-title">TAX INVOICE</div>
        <div class="inv-number">{{ $sale->invoice_number }}</div>
        <div class="inv-date">Date: {{ $sale->sale_date->format('d/m/Y h:i A') }}</div>
        <div style="margin-top:6px;background:#e8f4fd;padding:3px 8px;border-radius:3px;display:inline-block;font-size:9px">
            Payment: <strong>{{ strtoupper($sale->payment_method) }}</strong>
        </div>
    </div>
</div>

{{-- Bill To --}}
<div class="parties">
    <div class="party">
        <div class="party-title">Bill To</div>
        @if($sale->customer)
            <div class="party-name">{{ $sale->customer->name }}</div>
            <div class="party-detail">
                {{ $sale->customer->phone }}<br>
                {{ $sale->customer->address }}<br>
                @if($sale->customer->gst_number)
                    GSTIN: <strong>{{ $sale->customer->gst_number }}</strong>
                @endif
            </div>
        @else
            <div class="party-name">Walk-in Customer</div>
        @endif
    </div>
    <div class="party">
        <div class="party-title">Invoice Details</div>
        <div class="party-detail">
            Invoice No: <strong>{{ $sale->invoice_number }}</strong><br>
            Date: {{ $sale->sale_date->format('d M Y') }}<br>
            Billed by: {{ $sale->createdBy->name }}<br>
            GST Type: {{ $sale->is_interstate ? 'Inter-State (IGST)' : 'Intra-State (CGST+SGST)' }}
        </div>
    </div>
</div>

{{-- Items --}}
<table class="items">
    <thead>
        <tr>
            <th>#</th>
            <th>Product Description</th>
            <th>HSN</th>
            <th class="text-center">Qty</th>
            <th class="text-right">Rate (₹)</th>
            <th class="text-right">Disc</th>
            <th class="text-right">GST%</th>
            <th class="text-right">GST Amt</th>
            <th class="text-right">Total (₹)</th>
        </tr>
    </thead>
    <tbody>
    @foreach($sale->items as $i => $item)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $item->product->name }}</td>
        <td>{{ $item->product->hsn_code ?? '-' }}</td>
        <td class="text-center">{{ $item->quantity }} {{ $item->unit }}</td>
        <td class="text-right">{{ number_format($item->selling_price, 2) }}</td>
        <td class="text-right">{{ $item->discount_percent > 0 ? $item->discount_percent.'%' : '-' }}</td>
        <td class="text-right">{{ $item->gst_percent }}%</td>
        <td class="text-right">{{ number_format($item->gst_amount, 2) }}</td>
        <td class="text-right"><strong>{{ number_format($item->total, 2) }}</strong></td>
    </tr>
    @endforeach
    </tbody>
</table>

{{-- Totals --}}
<div class="totals-wrap">
    <div class="totals-left">
        <div class="amount-words">
            <strong>Amount in Words:</strong>
            {{ \App\Helpers\NumberHelper::toWords($sale->grand_total) }}
        </div>
    </div>
    <div class="totals-right">
        <div class="total-row"><div class="total-label">Subtotal</div><div class="total-value">₹{{ number_format($sale->subtotal,2) }}</div></div>
        @if($sale->total_discount > 0)
        <div class="total-row"><div class="total-label">Discount</div><div class="total-value" style="color:#28a745">-₹{{ number_format($sale->total_discount,2) }}</div></div>
        @endif
        @if(!$sale->is_interstate)
        <div class="total-row"><div class="total-label">CGST</div><div class="total-value">₹{{ number_format($sale->cgst,2) }}</div></div>
        <div class="total-row"><div class="total-label">SGST</div><div class="total-value">₹{{ number_format($sale->sgst,2) }}</div></div>
        @else
        <div class="total-row"><div class="total-label">IGST</div><div class="total-value">₹{{ number_format($sale->igst,2) }}</div></div>
        @endif
        @if($sale->round_off != 0)
        <div class="total-row"><div class="total-label">Round Off</div><div class="total-value">₹{{ number_format($sale->round_off,2) }}</div></div>
        @endif
        <div class="total-row grand-row">
            <div class="total-label">Grand Total</div>
            <div class="total-value">₹{{ number_format($sale->grand_total,2) }}</div>
        </div>
        @if($sale->paid_amount > 0)
        <div class="total-row"><div class="total-label" style="color:#28a745">Paid</div><div class="total-value" style="color:#28a745">₹{{ number_format($sale->paid_amount,2) }}</div></div>
        @endif
        @if($sale->due_amount > 0)
        <div class="total-row"><div class="total-label" style="color:#dc3545">Balance Due</div><div class="total-value" style="color:#dc3545">₹{{ number_format($sale->due_amount,2) }}</div></div>
        @endif
    </div>
</div>

{{-- GST Summary Table --}}
<div class="gst-section">
    <div class="gst-title">GST Summary</div>
    <table class="gst-table">
        <thead>
            <tr>
                <th>HSN Code</th><th>Taxable Value</th><th>GST %</th>
                @if(!$sale->is_interstate)
                <th>CGST</th><th>SGST</th>
                @else
                <th>IGST</th>
                @endif
                <th>Total Tax</th>
            </tr>
        </thead>
        <tbody>
        @foreach($sale->items->groupBy('gst_percent') as $rate => $group)
        <tr>
            <td style="text-align:left">{{ $group->first()->product->hsn_code ?? 'N/A' }}</td>
            <td>₹{{ number_format($group->sum(fn($i) => $i->subtotal - $i->discount_amount),2) }}</td>
            <td style="text-align:center">{{ $rate }}%</td>
            @if(!$sale->is_interstate)
            <td>₹{{ number_format($group->sum('gst_amount')/2,2) }}</td>
            <td>₹{{ number_format($group->sum('gst_amount')/2,2) }}</td>
            @else
            <td>₹{{ number_format($group->sum('gst_amount'),2) }}</td>
            @endif
            <td><strong>₹{{ number_format($group->sum('gst_amount'),2) }}</strong></td>
        </tr>
        @endforeach
        <tr style="font-weight:bold;background:#f5f5f5">
            <td style="text-align:left">Total</td>
            <td>₹{{ number_format($sale->subtotal - $sale->total_discount,2) }}</td>
            <td></td>
            @if(!$sale->is_interstate)
            <td>₹{{ number_format($sale->cgst,2) }}</td>
            <td>₹{{ number_format($sale->sgst,2) }}</td>
            @else
            <td>₹{{ number_format($sale->igst,2) }}</td>
            @endif
            <td>₹{{ number_format($sale->total_gst,2) }}</td>
        </tr>
        </tbody>
    </table>
</div>

{{-- Footer --}}
<div class="footer">
    <div class="footer-left">
        <div class="terms">
            <strong>Terms & Conditions:</strong><br>
            • Goods once sold will not be taken back or exchanged.<br>
            • Subject to local jurisdiction only.<br>
            • This is a computer-generated invoice, does not require a physical signature.<br>
            • {{ $settings['invoice_footer_text'] ?? 'Thank you for your business!' }}
        </div>
    </div>
    <div class="footer-right">
        <div class="sig-line">
            Authorised Signatory<br>
            <small style="font-weight:normal">{{ $settings['company_name'] ?? '' }}</small>
        </div>
    </div>
</div>

</div>
</body>
</html>

<?php
// ═══════════════════════════════════════════════════════
// app/Exports/SalesReportExport.php
// ═══════════════════════════════════════════════════════
namespace App\Exports;

use App\Models\Sale;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\{
    FromCollection, WithHeadings, WithMapping,
    WithStyles, WithTitle, ShouldAutoSize
};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\{Fill, Alignment};

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        protected Carbon $from,
        protected Carbon $to
    ) {}

    public function collection()
    {
        return Sale::with(['customer', 'createdBy'])
            ->completed()
            ->whereBetween('sale_date', [$this->from, $this->to])
            ->latest('sale_date')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Invoice No', 'Date & Time', 'Customer', 'Payment Method',
            'Subtotal (₹)', 'Discount (₹)', 'GST (₹)',
            'Grand Total (₹)', 'Paid (₹)', 'Due (₹)', 'Status',
        ];
    }

    public function map($sale): array
    {
        return [
            $sale->invoice_number,
            $sale->sale_date->format('d/m/Y h:i A'),
            $sale->customer?->name ?? 'Walk-in Customer',
            strtoupper($sale->payment_method),
            number_format($sale->subtotal, 2),
            number_format($sale->total_discount, 2),
            number_format($sale->total_gst, 2),
            number_format($sale->grand_total, 2),
            number_format($sale->paid_amount, 2),
            number_format($sale->due_amount, 2),
            strtoupper($sale->payment_status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'size' => 11, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1A1F2E']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function title(): string { return 'Sales Report'; }
}

// ═══════════════════════════════════════════════════════
// app/Exports/StockReportExport.php
// ═══════════════════════════════════════════════════════
class StockReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return \App\Models\Product::with(['category', 'brand'])
            ->active()
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'SKU', 'Product Name', 'Category', 'Brand',
            'Unit', 'Stock Qty', 'Min Alert', 'Status',
            'Cost Price (₹)', 'Selling Price (₹)', 'Stock Value (₹)',
        ];
    }

    public function map($product): array
    {
        return [
            $product->sku,
            $product->name,
            $product->category->name,
            $product->brand?->name ?? '-',
            $product->unit,
            $product->stock_quantity,
            $product->min_stock_alert,
            $product->stock_status === 'out_of_stock' ? 'OUT OF STOCK'
                : ($product->stock_status === 'low_stock' ? 'LOW STOCK' : 'OK'),
            number_format($product->cost_price, 2),
            number_format($product->selling_price, 2),
            number_format($product->stock_quantity * $product->cost_price, 2),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11]],
        ];
    }

    public function title(): string { return 'Stock Report'; }
}

// ═══════════════════════════════════════════════════════
// app/Exports/PurchaseReportExport.php
// ═══════════════════════════════════════════════════════
class PurchaseReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        protected Carbon $from,
        protected Carbon $to
    ) {}

    public function collection()
    {
        return \App\Models\Purchase::with(['supplier', 'createdBy'])
            ->whereBetween('purchase_date', [$this->from, $this->to])
            ->latest('purchase_date')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Invoice No', 'Ref No', 'Date', 'Supplier',
            'Subtotal (₹)', 'GST (₹)', 'Shipping (₹)',
            'Grand Total (₹)', 'Paid (₹)', 'Due (₹)',
            'Payment Status', 'Order Status',
        ];
    }

    public function map($purchase): array
    {
        return [
            $purchase->invoice_number,
            $purchase->reference_number ?? '-',
            $purchase->purchase_date->format('d/m/Y'),
            $purchase->supplier->name,
            number_format($purchase->subtotal, 2),
            number_format($purchase->total_gst, 2),
            number_format($purchase->shipping_cost, 2),
            number_format($purchase->grand_total, 2),
            number_format($purchase->paid_amount, 2),
            number_format($purchase->due_amount, 2),
            strtoupper($purchase->payment_status),
            strtoupper($purchase->status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true, 'size' => 11]]];
    }

    public function title(): string { return 'Purchase Report'; }
}

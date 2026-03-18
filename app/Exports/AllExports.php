<?php
// =========================================================
// app/Exports/SalesReportExport.php
// =========================================================
namespace App\Exports;

use App\Models\Sale;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\{
    FromCollection, WithHeadings, WithMapping,
    WithStyles, WithTitle, ShouldAutoSize
};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(
        private Carbon $from,
        private Carbon $to
    ) {}

    public function collection()
    {
        return Sale::with(['customer', 'createdBy'])
            ->whereBetween('sale_date', [$this->from, $this->to->endOfDay()])
            ->completed()
            ->latest('sale_date')
            ->get();
    }

    public function headings(): array
    {
        return [
            '#', 'Invoice No', 'Date', 'Customer', 'Subtotal (₹)',
            'GST (₹)', 'Discount (₹)', 'Grand Total (₹)',
            'Paid (₹)', 'Due (₹)', 'Payment', 'Status', 'Billed By',
        ];
    }

    public function map($sale): array
    {
        static $i = 0;
        $i++;
        return [
            $i,
            $sale->invoice_number,
            $sale->sale_date->format('d/m/Y H:i'),
            $sale->customer?->name ?? 'Walk-in',
            number_format($sale->subtotal, 2),
            number_format($sale->total_gst, 2),
            number_format($sale->total_discount, 2),
            number_format($sale->grand_total, 2),
            number_format($sale->paid_amount, 2),
            number_format($sale->due_amount, 2),
            strtoupper($sale->payment_method),
            strtoupper($sale->payment_status),
            $sale->createdBy?->name,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1a1f2e']],
                  'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']]],
        ];
    }

    public function title(): string { return 'Sales Report'; }
}

// =========================================================
// app/Exports/PurchaseReportExport.php
// =========================================================
namespace App\Exports;

use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PurchaseReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function __construct(private \Carbon\Carbon $from, private \Carbon\Carbon $to) {}

    public function collection()
    {
        return Purchase::with(['supplier', 'createdBy'])
            ->whereBetween('purchase_date', [$this->from, $this->to])
            ->latest('purchase_date')->get();
    }

    public function headings(): array
    {
        return ['#', 'Invoice No', 'Date', 'Supplier', 'Subtotal', 'GST', 'Grand Total', 'Paid', 'Due', 'Status'];
    }

    public function map($p): array
    {
        static $i = 0; $i++;
        return [
            $i, $p->invoice_number,
            $p->purchase_date->format('d/m/Y'),
            $p->supplier?->name,
            number_format($p->subtotal, 2),
            number_format($p->total_gst, 2),
            number_format($p->grand_total, 2),
            number_format($p->paid_amount, 2),
            number_format($p->due_amount, 2),
            strtoupper($p->payment_status),
        ];
    }

    public function styles(Worksheet $s): array { return [1 => ['font' => ['bold' => true]]]; }
    public function title(): string { return 'Purchase Report'; }
}

// =========================================================
// app/Exports/StockReportExport.php
// =========================================================
namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return Product::with(['category', 'brand'])->active()->orderBy('name')->get();
    }

    public function headings(): array
    {
        return [
            '#', 'SKU', 'Product Name', 'Category', 'Brand',
            'Stock Qty', 'Unit', 'Min Alert', 'Status',
            'Cost Price', 'Selling Price', 'Stock Value',
        ];
    }

    public function map($p): array
    {
        static $i = 0; $i++;
        return [
            $i, $p->sku, $p->name,
            $p->category?->name, $p->brand?->name,
            $p->stock_quantity, $p->unit, $p->min_stock_alert,
            $p->stock_status,
            number_format($p->cost_price, 2),
            number_format($p->selling_price, 2),
            number_format($p->stock_quantity * $p->cost_price, 2),
        ];
    }

    public function styles(Worksheet $s): array { return [1 => ['font' => ['bold' => true]]]; }
    public function title(): string { return 'Stock Report'; }
}

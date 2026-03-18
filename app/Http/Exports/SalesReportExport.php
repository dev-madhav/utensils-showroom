<?php
namespace App\Exports;

use App\Models\Sale;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        protected Carbon $from,
        protected Carbon $to
    ) {}

    public function collection()
    {
        return Sale::with(['customer', 'createdBy'])
            ->whereBetween('sale_date', [$this->from, $this->to])
            ->where('status', 'completed')
            ->get();
    }

    public function headings(): array
    {
        return ['Invoice No', 'Date', 'Customer', 'Subtotal', 'GST', 'Discount', 'Grand Total', 'Payment', 'Status'];
    }

    public function map($sale): array
    {
        return [
            $sale->invoice_number,
            $sale->sale_date->format('d/m/Y'),
            $sale->customer?->name ?? 'Walk-in',
            $sale->subtotal,
            $sale->total_gst,
            $sale->total_discount,
            $sale->grand_total,
            strtoupper($sale->payment_method),
            strtoupper($sale->payment_status),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true, 'size' => 12]]];
    }

    public function title(): string { return 'Sales Report'; }
}

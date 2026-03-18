<?php
// ═══════════════════════════════════════════════════════
// app/Services/StockService.php
// ═══════════════════════════════════════════════════════
namespace App\Services;

use App\Models\{Product, StockMovement};
use Illuminate\Database\Eloquent\Model;

class StockService
{
    /**
     * Central method to record every stock change.
     */
    public function adjustStock(
        Product $product,
        float $quantity,
        string $type,
        string $direction,
        ?string $notes = null,
        ?string $refType = null,
        ?int $refId = null,
        ?float $unitPrice = null
    ): StockMovement {
        $before = (int) $product->stock_quantity;
        $after  = $direction === 'in'
            ? $before + $quantity
            : max(0, $before - $quantity);

        $product->update(['stock_quantity' => $after]);

        return StockMovement::create([
            'product_id'      => $product->id,
            'created_by'      => auth()->id() ?? 1,
            'type'            => $type,
            'direction'       => $direction,
            'quantity'        => $quantity,
            'before_quantity' => $before,
            'after_quantity'  => (int) $after,
            'unit_price'      => $unitPrice,
            'reference_type'  => $refType,
            'reference_id'    => $refId,
            'notes'           => $notes,
        ]);
    }

    /**
     * Bulk update stock from a collection of items.
     * Direction: 'in' for purchases, 'out' for sales.
     */
    public function bulkAdjust(
        array $items,
        string $type,
        string $direction,
        string $refType,
        int $refId,
        string $notePrefix = ''
    ): void {
        foreach ($items as $item) {
            $product = Product::find($item['product_id']);
            if (! $product) continue;
            $this->adjustStock(
                $product,
                (float) $item['quantity'],
                $type,
                $direction,
                "{$notePrefix} #{$refId}",
                $refType,
                $refId,
                $item['unit_price'] ?? null
            );
        }
    }

    /**
     * Get products below their min_stock_alert threshold.
     */
    public function getLowStockProducts(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::with('category')
            ->lowStock()
            ->active()
            ->orderBy('stock_quantity')
            ->get();
    }

    /**
     * Get total inventory value.
     */
    public function getInventoryValue(): float
    {
        return (float) Product::active()
            ->selectRaw('SUM(stock_quantity * cost_price) as value')
            ->value('value');
    }
}

// ═══════════════════════════════════════════════════════
// app/Services/GstService.php
// ═══════════════════════════════════════════════════════
class GstService
{
    /**
     * Calculate GST split for a line item.
     * Returns array with cgst, sgst, igst amounts.
     */
    public function calculate(
        float $taxableAmount,
        float $gstPercent,
        bool $isInterstate = false
    ): array {
        $totalGst = round($taxableAmount * $gstPercent / 100, 2);

        if ($isInterstate) {
            return [
                'cgst'         => 0,
                'sgst'         => 0,
                'igst'         => $totalGst,
                'total_gst'    => $totalGst,
                'cgst_percent' => 0,
                'sgst_percent' => 0,
                'igst_percent' => $gstPercent,
            ];
        }

        $half = round($totalGst / 2, 2);
        return [
            'cgst'         => $half,
            'sgst'         => $half,
            'igst'         => 0,
            'total_gst'    => $totalGst,
            'cgst_percent' => $gstPercent / 2,
            'sgst_percent' => $gstPercent / 2,
            'igst_percent' => 0,
        ];
    }

    /**
     * Calculate line item totals including GST and discount.
     */
    public function lineItem(
        float $qty,
        float $price,
        float $gstPercent,
        float $discountPercent = 0,
        bool $isInterstate = false
    ): array {
        $subtotal    = round($qty * $price, 2);
        $discountAmt = round($subtotal * $discountPercent / 100, 2);
        $taxable     = $subtotal - $discountAmt;
        $gst         = $this->calculate($taxable, $gstPercent, $isInterstate);
        $total       = round($taxable + $gst['total_gst'], 2);

        return array_merge($gst, [
            'subtotal'         => $subtotal,
            'discount_amount'  => $discountAmt,
            'taxable_amount'   => $taxable,
            'total'            => $total,
        ]);
    }
}

// ═══════════════════════════════════════════════════════
// app/Services/InvoiceService.php
// ═══════════════════════════════════════════════════════
class InvoiceService
{
    public function saleInvoicePdf(\App\Models\Sale $sale): \Illuminate\Http\Response
    {
        $sale->load(['customer', 'items.product', 'createdBy']);
        $company = \App\Models\Setting::group('company');

        return \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'admin.sales.invoice-pdf',
            compact('sale', 'company')
        )
        ->setPaper('A4', 'portrait')
        ->setOption('defaultFont', 'dejavu sans')
        ->stream("Invoice-{$sale->invoice_number}.pdf");
    }

    public function purchaseInvoicePdf(\App\Models\Purchase $purchase): \Symfony\Component\HttpFoundation\Response
    {
        $purchase->load(['supplier', 'items.product', 'createdBy']);
        $company = \App\Models\Setting::group('company');

        return \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'admin.purchases.invoice-pdf',
            compact('purchase', 'company')
        )
        ->setPaper('A4', 'portrait')
        ->download("PurchaseInvoice-{$purchase->invoice_number}.pdf");
    }
}

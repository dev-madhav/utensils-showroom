<?php
// =========================================================
// app/Services/StockService.php
// =========================================================
namespace App\Services;

use App\Models\{Product, Sale, Purchase, StockMovement};

class StockService
{
    public function decrementStock(Product $product, float $qty, Sale $sale): void
    {
        $before = $product->stock_quantity;
        $product->decrementStock($qty);

        StockMovement::create([
            'product_id'      => $product->id,
            'created_by'      => auth()->id() ?? 1,
            'type'            => 'sale',
            'direction'       => 'out',
            'quantity'        => $qty,
            'before_quantity' => $before,
            'after_quantity'  => $before - $qty,
            'unit_price'      => null,
            'reference_type'  => Sale::class,
            'reference_id'    => $sale->id,
        ]);
    }

    public function incrementStock(Product $product, float $qty, object $reference, string $type = 'purchase'): void
    {
        $before = $product->stock_quantity;
        $product->incrementStock($qty);

        StockMovement::create([
            'product_id'      => $product->id,
            'created_by'      => auth()->id() ?? 1,
            'type'            => $type,
            'direction'       => 'in',
            'quantity'        => $qty,
            'before_quantity' => $before,
            'after_quantity'  => $before + $qty,
            'unit_price'      => null,
            'reference_type'  => get_class($reference),
            'reference_id'    => $reference->id,
        ]);
    }

    public function adjust(Product $product, float $qty, string $adjustType, string $notes = ''): void
    {
        $before = (int) $product->stock_quantity;

        $after = match ($adjustType) {
            'add'      => $before + abs($qty),
            'subtract' => max(0, $before - abs($qty)),
            'set'      => max(0, (int) $qty),
        };

        $direction = $after >= $before ? 'in' : 'out';
        $movement  = abs($after - $before);

        $product->update(['stock_quantity' => $after]);

        if ($movement > 0) {
            StockMovement::create([
                'product_id'      => $product->id,
                'created_by'      => auth()->id() ?? 1,
                'type'            => 'adjustment',
                'direction'       => $direction,
                'quantity'        => $movement,
                'before_quantity' => $before,
                'after_quantity'  => $after,
                'notes'           => $notes,
            ]);
        }
    }

    public function recordPurchaseStock(Product $product, float $qty, float $unitPrice, Purchase $purchase): void
    {
        $before = $product->stock_quantity;
        $product->incrementStock($qty);

        StockMovement::create([
            'product_id'      => $product->id,
            'created_by'      => auth()->id() ?? 1,
            'type'            => 'purchase',
            'direction'       => 'in',
            'quantity'        => $qty,
            'before_quantity' => $before,
            'after_quantity'  => $before + $qty,
            'unit_price'      => $unitPrice,
            'reference_type'  => Purchase::class,
            'reference_id'    => $purchase->id,
        ]);
    }
}

// =========================================================
// app/Services/InvoiceService.php
// =========================================================
namespace App\Services;

use App\Models\{Sale, Purchase, Setting};
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    public function salePdf(Sale $sale): \Illuminate\Http\Response
    {
        $sale->load(['customer', 'items.product', 'createdBy']);
        $settings = Setting::where('group', 'company')->pluck('value', 'key');

        return Pdf::loadView('admin.sales.invoice-pdf', compact('sale', 'settings'))
            ->setPaper('A4', 'portrait')
            ->setOption('defaultFont', 'dejavu sans')
            ->stream("Invoice-{$sale->invoice_number}.pdf");
    }

    public function purchasePdf(Purchase $purchase): \Illuminate\Http\Response
    {
        $purchase->load(['supplier', 'items.product', 'createdBy']);
        $settings = Setting::where('group', 'company')->pluck('value', 'key');

        return Pdf::loadView('admin.purchases.invoice-pdf', compact('purchase', 'settings'))
            ->setPaper('A4', 'portrait')
            ->setOption('defaultFont', 'dejavu sans')
            ->download("Purchase-{$purchase->invoice_number}.pdf");
    }
}

// =========================================================
// app/Services/GstService.php
// =========================================================
namespace App\Services;

class GstService
{
    /**
     * Split GST amount into CGST + SGST or IGST
     */
    public function split(float $gstPercent, float $taxableAmount, bool $isInterstate): array
    {
        $total = round($taxableAmount * $gstPercent / 100, 2);

        if ($isInterstate) {
            return ['cgst' => 0, 'sgst' => 0, 'igst' => $total, 'total' => $total,
                    'cgst_percent' => 0, 'sgst_percent' => 0, 'igst_percent' => $gstPercent];
        }

        $half = round($total / 2, 2);
        return ['cgst' => $half, 'sgst' => $half, 'igst' => 0, 'total' => $total,
                'cgst_percent' => $gstPercent / 2, 'sgst_percent' => $gstPercent / 2, 'igst_percent' => 0];
    }

    /**
     * Validate GST number format (India)
     */
    public function validateGstin(string $gstin): bool
    {
        return (bool) preg_match(
            '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
            strtoupper($gstin)
        );
    }
}

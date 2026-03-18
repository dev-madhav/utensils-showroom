<?php
// =========================================================
// app/Services/StockService.php
// =========================================================
namespace App\Services;

use App\Models\{Product, Sale, Purchase, StockMovement};
use Illuminate\Database\Eloquent\Collection;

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
    
    public function adjustStock(
        Product $product,
        float $quantity,
        string $type,
        string $direction,
        ?string $notes = null,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?float $unitPrice = null
    ): StockMovement {
        $before = $product->stock_quantity;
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
            'after_quantity'  => $after,
            'unit_price'      => $unitPrice,
            'reference_type'  => $referenceType,
            'reference_id'    => $referenceId,
            'notes'           => $notes,
        ]);
    }

    public function getLowStockProducts(?int $threshold = null): Collection
    {
        return Product::with('category')
            ->when($threshold !== null, function ($query) use ($threshold) {
                $query->where('stock_quantity', '<=', $threshold);
            }, function ($query) {
                $query->whereColumn('stock_quantity', '<=', 'min_stock_alert');
            })
            ->active()
            ->orderBy('stock_quantity')
            ->get();
    }
}

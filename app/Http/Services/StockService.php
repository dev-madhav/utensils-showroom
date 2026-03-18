<?php
namespace App\Services;

use App\Models\{Product, StockMovement};

class StockService
{
    public function adjustStock(
        Product $product,
        float $quantity,
        string $type,      // purchase, sale, adjustment, return, damage
        string $direction, // in, out
        ?string $notes = null,
        ?string $refType = null,
        ?int $refId = null,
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
            'reference_type'  => $refType,
            'reference_id'    => $refId,
            'notes'           => $notes,
        ]);
    }

    public function getLowStockProducts(int $threshold = null): \Illuminate\Database\Eloquent\Collection
    {
        return Product::with('category')
            ->whereColumn('stock_quantity', '<=', $threshold
                ? \DB::raw($threshold)
                : 'min_stock_alert')
            ->active()
            ->orderBy('stock_quantity')
            ->get();
    }
}

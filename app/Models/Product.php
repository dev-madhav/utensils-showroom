<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'brand_id', 'name', 'slug', 'sku', 'barcode',
        'description', 'cost_price', 'selling_price', 'mrp',
        'gst_percent', 'hsn_code', 'stock_quantity', 'min_stock_alert',
        'unit', 'image', 'gallery', 'status', 'is_featured',
    ];

    protected $casts = [
        'cost_price'    => 'decimal:2',
        'selling_price' => 'decimal:2',
        'mrp'           => 'decimal:2',
        'gst_percent'   => 'decimal:2',
        'is_featured'   => 'boolean',
        'gallery'       => 'array',
    ];

    /* ── Relationships ── */
    public function category()       { return $this->belongsTo(Category::class); }
    public function brand()          { return $this->belongsTo(Brand::class); }
    public function purchaseItems()  { return $this->hasMany(PurchaseItem::class); }
    public function saleItems()      { return $this->hasMany(SaleItem::class); }
    public function stockMovements() { return $this->hasMany(StockMovement::class); }

    /* ── Scopes ── */
    public function scopeActive($q)     { return $q->where('status', 'active'); }
    public function scopeLowStock($q)   { return $q->whereColumn('stock_quantity', '<=', 'min_stock_alert'); }
    public function scopeOutOfStock($q) { return $q->where('stock_quantity', '<=', 0); }
    public function scopeFeatured($q)   { return $q->where('is_featured', true); }

    /* ── Accessors ── */
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= $this->min_stock_alert;
    }

    public function getIsOutOfStockAttribute(): bool
    {
        return $this->stock_quantity <= 0;
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->selling_price <= 0) return 0;
        return round((($this->selling_price - $this->cost_price) / $this->selling_price) * 100, 2);
    }

    public function getSellingPriceWithGstAttribute(): float
    {
        return round($this->selling_price * (1 + $this->gst_percent / 100), 2);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/no-product.png');
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->stock_quantity <= 0)                 return 'out_of_stock';
        if ($this->stock_quantity <= $this->min_stock_alert) return 'low_stock';
        return 'in_stock';
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'out_of_stock' => '<span class="badge bg-danger">Out of Stock</span>',
            'low_stock'    => '<span class="badge bg-warning text-dark">Low Stock</span>',
            default        => '<span class="badge bg-success">In Stock</span>',
        };
    }

    /* ── Stock helpers ── */
    public function incrementStock(float $qty): void { $this->increment('stock_quantity', $qty); }
    public function decrementStock(float $qty): void { $this->decrement('stock_quantity', $qty); }

    /* ── Static helpers ── */
    public static function generateSku(string $prefix = 'UTN'): string
    {
        $last = static::withTrashed()->max('id') ?? 0;
        return $prefix . '-' . str_pad($last + 1, 6, '0', STR_PAD_LEFT);
    }

    public static function findByBarcode(string $code): ?self
    {
        return static::where('barcode', $code)->orWhere('sku', $code)->active()->first();
    }
}

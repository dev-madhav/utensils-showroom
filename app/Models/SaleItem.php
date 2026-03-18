<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id', 'product_id', 'quantity', 'unit',
        'selling_price', 'cost_price',
        'gst_percent', 'cgst_percent', 'sgst_percent', 'igst_percent',
        'gst_amount', 'discount_percent', 'discount_amount',
        'subtotal', 'total',
    ];

    protected $casts = ['quantity' => 'decimal:3'];

    public function sale()    { return $this->belongsTo(Sale::class); }
    public function product() { return $this->belongsTo(Product::class); }

    public function getItemProfitAttribute(): float
    {
        return ($this->selling_price - $this->cost_price) * $this->quantity;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id', 'product_id', 'quantity', 'unit',
        'purchase_price', 'gst_percent', 'gst_amount',
        'discount_percent', 'discount_amount', 'subtotal', 'total',
    ];

    protected $casts = ['quantity' => 'decimal:3'];

    public function purchase() { return $this->belongsTo(Purchase::class); }
    public function product()  { return $this->belongsTo(Product::class); }
}

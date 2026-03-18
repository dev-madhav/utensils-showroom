<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'created_by',
        'type',
        'direction',
        'quantity',
        'before_quantity',
        'after_quantity',
        'unit_price',
        'reference_type',
        'reference_id',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'purchase'   => '<i class="bi bi-truck-front-fill text-success"></i>',
            'sale'       => '<i class="bi bi-cart-check-fill text-primary"></i>',
            'adjustment' => '<i class="bi bi-sliders text-warning"></i>',
            'return'     => '<i class="bi bi-arrow-return-left text-info"></i>',
            'damage'     => '<i class="bi bi-exclamation-triangle-fill text-danger"></i>',
            default      => '<i class="bi bi-box-seam text-secondary"></i>',
        };
    }
}

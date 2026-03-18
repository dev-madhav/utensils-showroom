<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'alternate_phone',
        'address', 'city', 'state', 'pincode',
        'gst_number', 'pan_number', 'dob', 'customer_type',
        'loyalty_points', 'credit_limit', 'outstanding_balance',
        'status', 'notes',
    ];

    protected $casts = [
        'dob'                 => 'date',
        'loyalty_points'      => 'decimal:2',
        'credit_limit'        => 'decimal:2',
        'outstanding_balance' => 'decimal:2',
    ];

    /* ── Relationships ── */
    public function sales() { return $this->hasMany(Sale::class); }

    /* ── Scopes ── */
    public function scopeActive($q) { return $q->where('status', 'active'); }

    /* ── Accessors ── */
    public function getTotalPurchasedAttribute(): float
    {
        return $this->sales()->completed()->sum('grand_total');
    }

    public function getTotalOrdersAttribute(): int
    {
        return $this->sales()->completed()->count();
    }

    public function getFullAddressAttribute(): string
    {
        return collect([$this->address, $this->city, $this->state, $this->pincode])
            ->filter()->implode(', ');
    }

    public function getTypeBadgeAttribute(): string
    {
        return match ($this->customer_type) {
            'vip'       => '<span class="badge bg-warning text-dark">⭐ VIP</span>',
            'wholesale' => '<span class="badge bg-info">Wholesale</span>',
            default     => '<span class="badge bg-secondary">Retail</span>',
        };
    }
}

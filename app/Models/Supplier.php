<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'company_name', 'email', 'phone', 'alternate_phone',
        'address', 'city', 'state', 'pincode',
        'gst_number', 'pan_number',
        'opening_balance', 'balance_type', 'status', 'notes',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
    ];

    /* ── Relationships ── */
    public function purchases() { return $this->hasMany(Purchase::class); }

    /* ── Scopes ── */
    public function scopeActive($q) { return $q->where('status', 'active'); }

    /* ── Accessors ── */
    public function getTotalPurchasesAttribute(): float
    {
        return $this->purchases()->sum('grand_total');
    }

    public function getTotalPaidAttribute(): float
    {
        return $this->purchases()->sum('paid_amount');
    }

    public function getTotalDueAttribute(): float
    {
        return $this->purchases()->sum('due_amount');
    }

    public function getFullAddressAttribute(): string
    {
        return collect([$this->address, $this->city, $this->state, $this->pincode])
            ->filter()
            ->implode(', ');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number', 'customer_id', 'created_by', 'sale_date',
        'subtotal', 'total_gst', 'cgst', 'sgst', 'igst',
        'total_discount', 'round_off', 'grand_total',
        'paid_amount', 'change_amount', 'due_amount',
        'payment_status', 'payment_method',
        'is_gst_invoice', 'is_interstate', 'sale_type', 'status', 'notes',
    ];

    protected $casts = [
        'sale_date'      => 'datetime',
        'is_gst_invoice' => 'boolean',
        'is_interstate'  => 'boolean',
    ];

    /* ── Relationships ── */
    public function customer()  { return $this->belongsTo(Customer::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
    public function items()     { return $this->hasMany(SaleItem::class); }

    /* ── Scopes ── */
    public function scopeCompleted($q)  { return $q->where('status', 'completed'); }
    public function scopeToday($q)      { return $q->whereDate('sale_date', today()); }
    public function scopeThisMonth($q)
    {
        return $q->whereMonth('sale_date', now()->month)
                 ->whereYear('sale_date', now()->year);
    }

    /* ── Accessors ── */
    public function getProfitAttribute(): float
    {
        return $this->items->sum(
            fn ($item) => ($item->selling_price - $item->cost_price) * $item->quantity
        );
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return match ($this->payment_status) {
            'paid'    => '<span class="badge bg-success">Paid</span>',
            'partial' => '<span class="badge bg-warning text-dark">Partial</span>',
            default   => '<span class="badge bg-danger">Unpaid</span>',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'completed'      => '<span class="badge bg-success">Completed</span>',
            'returned'       => '<span class="badge bg-danger">Returned</span>',
            'partial_return' => '<span class="badge bg-warning text-dark">Partial Return</span>',
            default          => '<span class="badge bg-secondary">Cancelled</span>',
        };
    }

    /* ── Static helpers ── */
    public static function generateInvoiceNumber(): string
    {
        $last   = static::withTrashed()->max('id') ?? 0;
        $prefix = Setting::get('invoice_prefix', config('showroom.invoice_prefix', 'INV'));
        return $prefix . '-' . date('Y') . '-' . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number', 'supplier_id', 'created_by',
        'purchase_date', 'due_date',
        'subtotal', 'total_gst', 'total_discount', 'shipping_cost',
        'grand_total', 'paid_amount', 'due_amount',
        'payment_status', 'payment_method', 'status',
        'notes', 'reference_number',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'due_date'      => 'date',
    ];

    /* ── Relationships ── */
    public function supplier()  { return $this->belongsTo(Supplier::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
    public function items()     { return $this->hasMany(PurchaseItem::class); }

    /* ── Scopes ── */
    public function scopeUnpaid($q)  { return $q->where('payment_status', '!=', 'paid'); }
    public function scopeThisMonth($q)
    {
        return $q->whereMonth('purchase_date', now()->month)
                 ->whereYear('purchase_date', now()->year);
    }

    /* ── Accessors ── */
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
            'received'  => '<span class="badge bg-success">Received</span>',
            'partial'   => '<span class="badge bg-info">Partial</span>',
            'cancelled' => '<span class="badge bg-danger">Cancelled</span>',
            default     => '<span class="badge bg-secondary">Pending</span>',
        };
    }

    /* ── Static helpers ── */
    public static function generateInvoiceNumber(): string
    {
        $last = static::withTrashed()->max('id') ?? 0;
        $prefix = config('showroom.purchase_prefix', 'PUR');
        return $prefix . '-' . date('Y') . '-' . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }
}

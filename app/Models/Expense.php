<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Expense extends Model
{
    use HasFactory;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'created_by', 'category', 'title',
        'amount', 'expense_date', 'payment_method', 'receipt', 'notes',
    ];

    protected $casts = ['expense_date' => 'date'];

    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

    public function scopeThisMonth($q)
    {
        return $q->whereMonth('expense_date', now()->month)
                 ->whereYear('expense_date', now()->year);
    }
}

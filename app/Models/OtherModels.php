<?php namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/* ═══════════════════════════════════════════ StockMovement ═══ */
class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'created_by', 'type', 'direction',
        'quantity', 'before_quantity', 'after_quantity',
        'unit_price', 'reference_type', 'reference_id', 'notes',
    ];

    protected $casts = ['quantity' => 'decimal:3'];

    public function product()   { return $this->belongsTo(Product::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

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

/* ══════════════════════════════════════════════ AuditLog ═══ */
class AuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'action', 'model_type', 'model_id',
        'old_values', 'new_values', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }

    /* Write audit entry from anywhere */
    public static function log(
        string $action,
        ?Model $model = null,
        array $old = [],
        array $new = []
    ): void {
        static::create([
            'user_id'    => auth()->id(),
            'action'     => $action,
            'model_type' => $model ? get_class($model) : null,
            'model_id'   => $model?->id,
            'old_values' => $old ?: null,
            'new_values' => $new ?: null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}

/* ═══════════════════════════════════════════════ Setting ═══ */
class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'group'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return cache()->rememberForever("setting.{$key}", function () use ($key, $default) {
            return static::where('key', $key)->value('value') ?? $default;
        });
    }

    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
        cache()->forget("setting.{$key}");
    }

    public static function group(string $group): array
    {
        return static::where('group', $group)->pluck('value', 'key')->toArray();
    }
}

/* ═══════════════════════════════════════════════ Expense ═══ */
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

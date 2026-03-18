<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'parent_id', 'name', 'slug', 'description',
        'image', 'status', 'sort_order',
    ];

    /* ── Relationships ── */
    public function parent()   { return $this->belongsTo(Category::class, 'parent_id'); }
    public function children() { return $this->hasMany(Category::class, 'parent_id'); }
    public function products() { return $this->hasMany(Product::class); }

    /* ── Scopes ── */
    public function scopeActive($q) { return $q->where('status', 'active'); }
    public function scopeRoot($q)   { return $q->whereNull('parent_id'); }

    /* ── Accessors ── */
    public function getProductCountAttribute(): int
    {
        return $this->products()->count();
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/no-category.png');
    }
}

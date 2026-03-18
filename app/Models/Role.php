<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'permissions', 'description', 'is_active'];

    protected $casts = [
        'permissions' => 'array',
        'is_active'   => 'boolean',
    ];

    /* ── Relationships ── */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /* ── Helpers ── */
    public function hasPermission(string $permission): bool
    {
        $perms = $this->permissions ?? [];
        return in_array('*', $perms) || in_array($permission, $perms);
    }

    public function grantPermission(string $permission): void
    {
        $perms = $this->permissions ?? [];
        if (! in_array($permission, $perms)) {
            $perms[] = $permission;
            $this->update(['permissions' => $perms]);
        }
    }

    public function revokePermission(string $permission): void
    {
        $this->update([
            'permissions' => array_values(array_filter(
                $this->permissions ?? [],
                fn ($p) => $p !== $permission
            )),
        ]);
    }
}

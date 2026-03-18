<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;


class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    /**
     * Get a setting value by key
     * Usage: Setting::get('company_name', 'Default')
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            return cache()->rememberForever("setting.{$key}", function () use ($key, $default) {
                $row = static::where('key', $key)->first();
                return $row ? $row->value : $default;
            });
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Set a setting value by key
     * Usage: Setting::set('company_name', 'My Showroom')
     */
    public static function set(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
        cache()->forget("setting.{$key}");
    }

    /**
     * Get all settings in a group as key=>value array
     * Usage: Setting::group('company')
     */
    public static function group(string $group): array
    {
        return static::where('group', $group)
            ->pluck('value', 'key')
            ->toArray();
    }
}

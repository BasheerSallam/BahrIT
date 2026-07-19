<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    protected static $cache = [];

    public static function get(string $key, $default = null)
    {
        if (array_key_exists($key, static::$cache)) {
            return static::$cache[$key] ?? $default;
        }
        $setting = static::where('key', $key)->first();
        static::$cache[$key] = $setting ? $setting->value : null;
        return static::$cache[$key] ?? $default;
    }

    protected static function booted(): void
    {
        static::saved(fn() => static::$cache = []);
        static::deleted(fn() => static::$cache = []);
    }
}

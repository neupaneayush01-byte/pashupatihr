<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember('site_settings_map', 3600, function () {
            return self::query()->pluck('value', 'key')->all();
        });

        return $settings[$key] ?? $default;
    }

    public static function allMap(): array
    {
        return Cache::remember('site_settings_map', 3600, function () {
            return self::query()->pluck('value', 'key')->all();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('site_settings_map');
    }
}

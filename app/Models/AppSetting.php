<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = static::allKeyed();

        return $settings[$key] ?? $default;
    }

    /**
     * @return array<string, string|null>
     */
    public static function allKeyed(): array
    {
        return Cache::remember('app_settings_all', 300, function (): array {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('app_settings_all');
    }
}

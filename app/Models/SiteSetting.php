<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'group',
        'value',
        'type',
        'label',
        'description',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::saved(function (SiteSetting $setting) {
            Cache::forget("site_setting_{$setting->key}");
            Cache::forget('site_settings_all_cached');
        });

        static::deleted(function (SiteSetting $setting) {
            Cache::forget("site_setting_{$setting->key}");
            Cache::forget('site_settings_all_cached');
        });
    }

    /**
     * Clear all cached site settings.
     */
    public static function clearCache(): void
    {
        Cache::forget('site_settings_all_cached');
    }

    /**
     * Get a setting by key with a fallback default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("site_setting_{$key}", now()->addHours(24), function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            if (! $setting || is_null($setting->value)) {
                return $default;
            }

            if ($setting->type === 'boolean') {
                return filter_var($setting->value, FILTER_VALIDATE_BOOLEAN);
            }

            if ($setting->type === 'json') {
                $decoded = json_decode($setting->value, true);

                return json_last_error() === JSON_ERROR_NONE ? $decoded : $default;
            }

            if ($setting->type === 'number') {
                return is_numeric($setting->value) ? (float) $setting->value : $default;
            }

            return $setting->value;
        });
    }

    /**
     * Set a setting value and clear its cache.
     */
    public static function set(string $key, mixed $value, ?string $group = 'general', ?string $type = 'text', ?string $label = null): static
    {
        $storedValue = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value;

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'group' => $group ?? 'general',
                'value' => $storedValue,
                'type' => $type ?? 'text',
                'label' => $label,
            ]
        );

        Cache::forget("site_setting_{$key}");
        Cache::forget('site_settings_all_cached');

        return $setting;
    }

    /**
     * Return all settings as key-value pairs.
     *
     * @return array<string, mixed>
     */
    public static function allKeyed(): array
    {
        return Cache::remember('site_settings_all_cached', now()->addHours(24), function () {
            $all = static::all();
            $result = [];
            foreach ($all as $item) {
                if ($item->type === 'boolean') {
                    $result[$item->key] = filter_var($item->value, FILTER_VALIDATE_BOOLEAN);
                } elseif ($item->type === 'json') {
                    $decoded = json_decode($item->value, true);
                    $result[$item->key] = json_last_error() === JSON_ERROR_NONE ? $decoded : $item->value;
                } elseif ($item->type === 'number') {
                    $result[$item->key] = is_numeric($item->value) ? (float) $item->value : $item->value;
                } else {
                    $result[$item->key] = $item->value;
                }
            }

            return $result;
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    private const CACHE_KEY = 'site_settings';

    /**
     * Not forever: on a busy site a visitor's request can read the old values
     * just before a save and store them just after it. This puts that right.
     */
    private const CACHE_SECONDS = 60;

    /**
     * Every stored setting, cached as a single map and memoised for the rest
     * of the request. Defaults are deliberately left out: they belong to the
     * caller, so caching one would leak it to callers with a different one.
     */
    private static function stored(): array
    {
        return Cache::memo()->remember(
            self::CACHE_KEY,
            self::CACHE_SECONDS,
            fn () => static::query()->pluck('value', 'key')->all(),
        );
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $stored = static::stored();

        return array_key_exists($key, $stored) ? $stored[$key] : $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::memo()->forget(self::CACHE_KEY);
    }

    public static function getMany(array $keys): array
    {
        return collect($keys)->mapWithKeys(fn ($key) => [$key => static::get($key)])->all();
    }

    /**
     * Like get(), but for admin-authored content that can have a per-locale
     * variant stored under "{$key}_{$locale}". Falls back to the base key
     * when no locale, or an empty one, was set for the current locale.
     */
    /**
     * How a booth is drawn: its artwork and where the logo and name sit on it.
     */
    public static function boothSettings(): array
    {
        return self::getMany([
            'booth_template_path', 'booth_logo_x', 'booth_logo_y', 'booth_logo_width',
            'booth_logo_max_height', 'booth_name_curve', 'booth_name_x', 'booth_name_y',
        ]);
    }

    public static function getLocalized(string $key, mixed $default = null): mixed
    {
        $locale = app()->getLocale();

        if ($locale !== 'en') {
            $localized = static::get("{$key}_{$locale}");

            if (filled($localized)) {
                return $localized;
            }
        }

        return static::get($key, $default);
    }

    public static function setMany(array $values): void
    {
        // All or nothing, so visitors never see a half-saved mix.
        DB::transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                static::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        });

        Cache::memo()->forget(self::CACHE_KEY);
    }
}

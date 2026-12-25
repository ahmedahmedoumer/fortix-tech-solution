<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SiteSettings
{
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = self::all();

        return $settings[$key] ?? $default;
    }

    public static function all(): array
    {
        return Cache::remember('site_settings', 3600, function () {
            return SiteSetting::query()
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    public static function set(string $key, mixed $value): void
    {
        self::setMany([$key => $value]);
    }

    public static function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            $setting = SiteSetting::query()->firstOrNew(['key' => $key]);
            // The label column is required, also for settings that were never seeded.
            $setting->label ??= Str::headline($key);
            $setting->value = $value;
            $setting->save();
        }

        Cache::forget('site_settings');
    }

    public static function forget(): void
    {
        Cache::forget('site_settings');
    }
}

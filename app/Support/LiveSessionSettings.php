<?php

namespace App\Support;

use App\Services\SiteSettings;
use Illuminate\Support\Arr;

/**
 * What the admin saved under "Session settings", laid over config/live_session.php.
 * Only values that differ from the file are stored, as one JSON setting.
 */
class LiveSessionSettings
{
    private const KEY = 'live_session_overrides';

    /** The parts of config/live_session.php that can be changed in the admin panel. */
    public const EDITABLE = [
        'enabled', 'id', 'name', 'starts_at', 'duration_minutes', 'days', 'platform', 'join_url',
        'hero.eyebrow', 'hero.headline', 'hero.headline_accent', 'hero.sub', 'hero.note',
        'try.enabled', 'try.title', 'try.intro',
        'learn.title', 'learn.intro', 'learn.items',
        'ways.title', 'ways.intro', 'ways.cards',
        'checklist.title', 'checklist.intro', 'checklist.items',
        'tools.title', 'tools.free_title', 'tools.free', 'tools.build_title', 'tools.build',
        'teachers', 'gifts', 'testimonials', 'faq',
        'seo.title', 'seo.description',
    ];

    public static function apply(): void
    {
        config()->set('live_session_defaults', config('live_session_defaults') ?? config('live_session'));

        foreach (self::saved() as $path => $value) {
            config()->set("live_session.{$path}", $value);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function current(): array
    {
        return self::pick(config('live_session'));
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return self::pick(config('live_session_defaults') ?? config('live_session'));
    }

    /**
     * @param  array<string, mixed>  $values  nested like config/live_session.php
     */
    public static function save(array $values): void
    {
        $defaults = self::defaults();
        $changed = [];

        foreach (self::EDITABLE as $path) {
            // Empty text fields arrive as null, the file uses null or ''. Both mean "hidden".
            if (Arr::has($values, $path) && Arr::get($values, $path) != Arr::get($defaults, $path)) {
                $changed[$path] = Arr::get($values, $path);
            }
        }

        SiteSettings::set(self::KEY, json_encode($changed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }

    public static function restoreDefaults(): void
    {
        SiteSettings::set(self::KEY, null);
        config()->set('live_session', config('live_session_defaults') ?? config('live_session'));
    }

    /**
     * @return array<string, mixed>
     */
    private static function saved(): array
    {
        $saved = json_decode((string) SiteSettings::get(self::KEY, ''), true);

        return is_array($saved) ? Arr::only($saved, self::EDITABLE) : [];
    }

    /**
     * @param  array<string, mixed>  $config
     * @return array<string, mixed>
     */
    private static function pick(array $config): array
    {
        $picked = [];

        foreach (self::EDITABLE as $path) {
            Arr::set($picked, $path, Arr::get($config, $path));
        }

        return $picked;
    }
}

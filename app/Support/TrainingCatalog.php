<?php

namespace App\Support;

use App\Services\SiteSettings;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class TrainingCatalog
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function sessions(): array
    {
        return array_map(
            fn (array $session) => self::decorate($session),
            config('training.sessions', [])
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $id): ?array
    {
        foreach (self::sessions() as $session) {
            if ($session['id'] === $id) {
                return $session;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function nextUpcoming(): ?array
    {
        $upcoming = array_values(array_filter(
            self::sessions(),
            fn (array $session) => $session['is_upcoming'] === true
        ));

        usort($upcoming, function (array $a, array $b) {
            return $a['starts_at']->getTimestamp() <=> $b['starts_at']->getTimestamp();
        });

        return $upcoming[0] ?? null;
    }

    /**
     * @return array<int, string>
     */
    public static function openSessionIds(): array
    {
        return array_values(array_map(
            fn (array $session) => $session['id'],
            array_filter(self::sessions(), fn (array $session) => $session['is_past'] !== true)
        ));
    }

    public static function titleFor(string $id): string
    {
        return self::find($id)['title_en'] ?? $id;
    }

    /**
     * @param  array<string, mixed>  $session
     * @return array<string, mixed>
     */
    public static function decorate(array $session): array
    {
        $start = self::parseStart($session['start_iso'] ?? null);

        $session['starts_at'] = $start;
        $session['is_past'] = $start?->isPast() ?? false;
        $session['is_upcoming'] = $start?->isFuture() ?? false;
        $session['date_label'] = $session['date_label'] ?? '[SESSION 3 DATE]';
        $session['duration'] = $session['duration'] ?? '[ADD DURATION]';
        $session['seats'] = $session['seats'] ?? '[ADD SEATS LEFT]';
        $session['learn'] = $session['learn'] ?? ['[ADD WHAT YOU WILL LEARN]'];
        $session['learn_am'] = $session['learn_am'] ?? ['[ADD WHAT YOU WILL LEARN]'];
        $session['platform_link'] = $session['platform_link'] ?? '';

        return $session;
    }

    public static function googleCalendarUrl(array $session): ?string
    {
        $start = $session['starts_at'] ?? null;

        if (! $start instanceof CarbonInterface) {
            return null;
        }

        $end = $start->copy()->addMinutes(self::durationMinutes($session));
        $dates = $start->copy()->utc()->format('Ymd\THis\Z').'/'.$end->copy()->utc()->format('Ymd\THis\Z');
        $details = trim($session['title_en']."\n".$session['title_am']."\nDuration: ".$session['duration']);

        if ($session['platform_link'] !== '') {
            $details .= "\n".$session['platform_link'];
        }

        return 'https://calendar.google.com/calendar/render?action=TEMPLATE'
            .'&text='.rawurlencode($session['title_en'])
            .'&dates='.$dates
            .'&details='.rawurlencode($details)
            .(($session['days'] ?? 1) > 1 ? '&recur='.rawurlencode('RRULE:FREQ=DAILY;COUNT='.$session['days']) : '')
            .'&ctz=Africa%2FAddis_Ababa';
    }

    public static function ics(array $session): string
    {
        $start = $session['starts_at'];
        $end = $start->copy()->utc()->addMinutes(self::durationMinutes($session));
        $stamp = now()->utc()->format('Ymd\THis\Z');
        $uid = $session['id'].'@fortixtechsolution.com';
        $summary = self::escapeIcs($session['title_en'].' / '.$session['title_am']);
        $description = self::escapeIcs(trim(
            "Duration: {$session['duration']}\n".$session['platform_link']
        ));

        return implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Fortix Tech Solutions//Training//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:'.$uid,
            'DTSTAMP:'.$stamp,
            'DTSTART:'.$start->copy()->utc()->format('Ymd\THis\Z'),
            'DTEND:'.$end->format('Ymd\THis\Z'),
            ...(($session['days'] ?? 1) > 1 ? ['RRULE:FREQ=DAILY;COUNT='.$session['days']] : []),
            'SUMMARY:'.$summary,
            'DESCRIPTION:'.$description,
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);
    }

    /**
     * Seeded types, then any types added in admin, then the write-in choice.
     *
     * @return array<int, string>
     */
    public static function businessTypes(): array
    {
        $names = [];

        foreach (array_merge(config('training.business_types', []), self::extraBusinessTypes()) as $name) {
            $name = trim((string) $name);
            if ($name === '' || strcasecmp($name, 'Other') === 0) {
                continue;
            }
            $names[$name] = $name;
        }

        return array_merge(array_values($names), ['Other']);
    }

    public static function businessTypeLabel(string $type): string
    {
        if ($type === 'Other') {
            return 'Add your business · የራስዎን ንግድ ይጨምሩ';
        }

        $am = config('training.business_type_am.'.$type);

        return is_string($am) && $am !== '' ? $type.' · '.$am : $type;
    }

    /**
     * @return array<int, string>
     */
    public static function extraBusinessTypes(): array
    {
        $raw = SiteSettings::get('training_extra_business_types', '');
        if (! is_string($raw) || trim($raw) === '') {
            return [];
        }

        return preg_split('/\r\n|\r|\n/', $raw) ?: [];
    }

    /**
     * @param  array<string, mixed>  $session
     */
    private static function durationMinutes(array $session): int
    {
        $minutes = $session['duration_minutes'] ?? (int) ($session['duration_hours'] ?? 2) * 60;

        return max(1, (int) $minutes);
    }

    private static function parseStart(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}T/', $value)) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private static function escapeIcs(string $value): string
    {
        return str_replace(
            ['\\', ';', ',', "\r\n", "\n", "\r"],
            ['\\\\', '\\;', '\\,', '\\n', '\\n', '\\n'],
            $value
        );
    }
}

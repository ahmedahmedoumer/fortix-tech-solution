<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Reads config/live_session.php and works out dates, clocks and calendar links.
 */
class LiveSession
{
    /** Icons bundled in resources/js/app.js that session cards can use. */
    public const ICONS = [
        'lightbulb', 'code-2', 'compass', 'badge-check', 'gift', 'trending-up', 'wrench',
        'shopping-bag', 'sparkles', 'briefcase', 'map', 'message-circle', 'store', 'smartphone', 'boxes', 'shield',
    ];

    private const TIMEZONE = 'Africa/Addis_Ababa';

    private const MONTHS_AM = [
        'መስከረም', 'ጥቅምት', 'ኅዳር', 'ታኅሣሥ', 'ጥር', 'የካቲት', 'መጋቢት',
        'ሚያዝያ', 'ግንቦት', 'ሰኔ', 'ሐምሌ', 'ነሐሴ', 'ጳጉሜን',
    ];

    private const DAYS_AM = ['እሑድ', 'ሰኞ', 'ማክሰኞ', 'ረቡዕ', 'ሐሙስ', 'ዓርብ', 'ቅዳሜ'];

    public static function enabled(): bool
    {
        return (bool) config('live_session.enabled');
    }

    public static function id(): string
    {
        return (string) config('live_session.id');
    }

    public static function startsAt(): ?CarbonImmutable
    {
        return self::parseStart(config('live_session.starts_at'));
    }

    public static function parseStart(mixed $value): ?CarbonImmutable
    {
        return filled($value) ? CarbonImmutable::parse((string) $value, self::TIMEZONE) : null;
    }

    public static function endsAt(): ?CarbonImmutable
    {
        return self::startsAt()?->addDays(self::days() - 1)->addMinutes(self::durationMinutes());
    }

    /**
     * How many days in a row the session runs, at the same time each day.
     */
    public static function days(): int
    {
        return min(7, max(1, (int) config('live_session.days', 1)));
    }

    /**
     * Start and end of each day, for the countdown.
     *
     * @return array<int, array{start: string, end: string}>
     */
    public static function schedule(): array
    {
        $start = self::startsAt();

        return $start ? array_map(fn (int $day) => [
            'start' => $start->addDays($day)->toIso8601String(),
            'end' => $start->addDays($day)->addMinutes(self::durationMinutes())->toIso8601String(),
        ], range(0, self::days() - 1)) : [];
    }

    public static function hasEnded(): bool
    {
        return self::endsAt()?->isPast() ?? false;
    }

    public static function registrationOpen(): bool
    {
        return self::enabled() && ! self::hasEnded();
    }

    public static function joinUrl(): ?string
    {
        return config('live_session.join_url') ?: null;
    }

    /**
     * Types from the config, then any added under "Business types" in the admin panel, then "Other".
     *
     * @return array<string, array{en: string, am: string}>
     */
    public static function businessTypes(): array
    {
        $types = config('live_session.form.business_types');

        foreach (TrainingCatalog::extraBusinessTypes() as $name) {
            if (($name = trim($name)) !== '') {
                $types[$name] = ['en' => $name, 'am' => $name];
            }
        }

        return [...$types, 'other' => config('live_session.form.business_type_other')];
    }

    /**
     * Pictures uploaded in the admin panel are on the storage disk, others in public/.
     */
    public static function imageUrl(string $path): string
    {
        return asset(is_file(public_path($path)) ? $path : 'storage/'.$path);
    }

    /**
     * One day, two days ("January 1 & 2") or first to last day.
     *
     * @return array{en: string, am: string}|null
     */
    public static function dateLabel(?CarbonImmutable $start = null, ?int $days = null): ?array
    {
        $start ??= self::startsAt();
        $days ??= self::days();

        if (! $start) {
            return null;
        }

        $last = $start->addDays($days - 1);
        [$year, $month, $day] = self::ethiopianDate($start);
        [$lastYear, $lastMonth, $lastDay] = self::ethiopianDate($last);

        $en = $start->format('l, F j, Y');
        $am = self::DAYS_AM[$start->dayOfWeek].'፣ '.self::MONTHS_AM[$month - 1]." {$day}፣ {$year} ዓ.ም";

        if ($days === 2) {
            $weekdays = $start->format('l').' & '.$last->format('l');
            $en = match (true) {
                $start->isSameMonth($last) => "{$weekdays}, ".$start->format('F j').' & '.$last->format('j, Y'),
                $start->isSameYear($last) => "{$weekdays}, ".$start->format('F j').' & '.$last->format('F j, Y'),
                default => "{$en} & ".$last->format('l, F j, Y'),
            };
            $lastAm = $month === $lastMonth ? $lastDay : self::MONTHS_AM[$lastMonth - 1].' '.$lastDay;
            $am = self::DAYS_AM[$start->dayOfWeek].' እና '.self::DAYS_AM[$last->dayOfWeek].'፣ '
                .self::MONTHS_AM[$month - 1]." {$day}".($year === $lastYear ? '' : "፣ {$year}")." እና {$lastAm}፣ {$lastYear} ዓ.ም";
        } elseif ($days > 2) {
            $en .= ' to '.$last->format('l, F j, Y');
            $am = "ከ{$am} እስከ ".self::DAYS_AM[$last->dayOfWeek].'፣ '.self::MONTHS_AM[$lastMonth - 1]." {$lastDay}፣ {$lastYear} ዓ.ም";
        }

        return ['en' => $en, 'am' => $am];
    }

    /**
     * Start and end on both clocks, in both languages, from one start time.
     *
     * @return array{en: string, am: string}|null
     */
    public static function timeLabel(?CarbonImmutable $start = null, ?int $minutes = null): ?array
    {
        $start ??= self::startsAt();

        if (! $start) {
            return null;
        }

        $end = $start->addMinutes($minutes ?? self::durationMinutes());
        $international = $start->format('g:i A').' - '.$end->format('g:i A');
        [$clock, $period] = self::ethiopianClock($start);
        [$endClock, $endPeriod] = self::ethiopianClock($end);
        $am = $period === $endPeriod ? "{$clock} - {$endClock} {$period}" : "{$clock} {$period} - {$endClock} {$endPeriod}";

        return [
            'en' => "{$international} ({$clock} - {$endClock} Ethiopian time)",
            'am' => "{$am} ({$international})",
        ];
    }

    /**
     * The Ethiopian clock counts from 6:00, so 14:00 is 8:00 and 20:00 is 2:00.
     *
     * @return array{0: string, 1: string} clock, part of the day in Amharic
     */
    public static function ethiopianClock(CarbonInterface $time): array
    {
        $hour = ($time->hour + 6) % 12 ?: 12;

        $period = match (true) {
            $time->hour < 6 => 'ሌሊት',
            $time->hour < 12 => 'ጠዋት',
            $time->hour < 18 => 'ከሰዓት',
            default => 'ምሽት',
        };

        return [$hour.':'.$time->format('i'), $period];
    }

    /**
     * @return array{0: int, 1: int, 2: int} year, month, day
     */
    public static function ethiopianDate(CarbonInterface $date): array
    {
        $unixDays = intdiv(gmmktime(0, 0, 0, $date->month, $date->day, $date->year), 86400);
        $days = $unixDays + 2440588 - 1723856; // Julian day number, counted from the Ethiopian epoch
        $cycle = intdiv($days, 1461);
        $rest = $days % 1461;
        $dayOfYear = $rest % 365 + 365 * intdiv($rest, 1460);

        return [
            4 * $cycle + intdiv($rest, 365) - intdiv($rest, 1460),
            intdiv($dayOfYear, 30) + 1,
            $dayOfYear % 30 + 1,
        ];
    }

    public static function googleCalendarUrl(): ?string
    {
        return self::startsAt() ? TrainingCatalog::googleCalendarUrl(self::calendarEvent()) : null;
    }

    public static function ics(): string
    {
        return TrainingCatalog::ics(self::calendarEvent());
    }

    public static function shareUrl(): string
    {
        return route('home').'#register';
    }

    /**
     * Saves every accepted spelling of a number in one form, so duplicates are found.
     * Accepts 09 (Ethio telecom) and 07 (Safaricom), with or without +251.
     */
    public static function normalizePhone(string $phone): ?string
    {
        $digits = preg_replace('/[\s().\-]+/', '', $phone);

        return preg_match('/^(?:(?:\+|00)?251)?0?([79]\d{8})$/', (string) $digits, $match)
            ? '+251'.$match[1]
            : null;
    }

    private static function durationMinutes(): int
    {
        return max(1, (int) config('live_session.duration_minutes', 120));
    }

    /**
     * The shape TrainingCatalog's calendar helpers expect.
     *
     * @return array<string, mixed>
     */
    private static function calendarEvent(): array
    {
        return [
            'id' => self::id(),
            'title_en' => config('live_session.name.en'),
            'title_am' => config('live_session.name.am') ?: config('live_session.name.en'),
            'starts_at' => self::startsAt(),
            'duration' => self::durationMinutes().' min',
            'duration_minutes' => self::durationMinutes(),
            'days' => self::days(),
            'platform_link' => (string) self::joinUrl(),
        ];
    }
}

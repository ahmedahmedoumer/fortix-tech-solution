<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Reads config/live_session.php and works out dates, clocks and calendar links.
 */
class LiveSession
{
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
        $value = config('live_session.starts_at');

        return filled($value) ? CarbonImmutable::parse((string) $value, self::TIMEZONE) : null;
    }

    public static function endsAt(): ?CarbonImmutable
    {
        return self::startsAt()?->addMinutes(self::durationMinutes());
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
     * @return array{en: string, am: string}|null
     */
    public static function dateLabel(): ?array
    {
        $start = self::startsAt();

        if (! $start) {
            return null;
        }

        [$year, $month, $day] = self::ethiopianDate($start);

        return [
            'en' => $start->format('l, F j, Y'),
            'am' => self::DAYS_AM[$start->dayOfWeek].'፣ '.self::MONTHS_AM[$month - 1].' '.$day.'፣ '.$year.' ዓ.ም',
        ];
    }

    /**
     * Both clocks, in both languages, from one start time.
     *
     * @return array{en: string, am: string}|null
     */
    public static function timeLabel(): ?array
    {
        $start = self::startsAt();

        if (! $start) {
            return null;
        }

        $international = $start->format('g:i A');
        [$clock, $period] = self::ethiopianClock($start);

        return [
            'en' => "{$international} ({$clock} Ethiopian time)",
            'am' => "{$clock} {$period} ({$international})",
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
            'title_am' => config('live_session.name.am'),
            'starts_at' => self::startsAt(),
            'duration' => self::durationMinutes().' min',
            'duration_minutes' => self::durationMinutes(),
            'platform_link' => (string) self::joinUrl(),
        ];
    }
}

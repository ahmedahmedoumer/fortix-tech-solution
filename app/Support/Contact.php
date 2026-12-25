<?php

namespace App\Support;

use App\Services\SiteSettings;

/**
 * Public contact details: Web Settings first, then config/live_session.php.
 */
class Contact
{
    public static function email(): string
    {
        $email = trim((string) SiteSettings::get('email', ''));

        // fortixtech.com accepts no mail, so an old saved address there would bounce.
        if ($email === '' || str_ends_with(strtolower($email), '@fortixtech.com')) {
            return (string) config('live_session.contact.email');
        }

        return $email;
    }

    /**
     * Null when only a placeholder number is known.
     */
    public static function phone(): ?string
    {
        foreach ([SiteSettings::get('phone'), config('live_session.contact.phone')] as $phone) {
            $phone = trim((string) $phone);

            if ($phone !== '' && ! preg_match('/x/i', $phone) && ! preg_match('/0{3,}\s*0{3,}/', $phone)) {
                return $phone;
            }
        }

        return null;
    }

    public static function telegramUrl(): string
    {
        return (string) (config('training.telegram_url')
            ?: SiteSettings::get('telegram')
            ?: config('live_session.contact.telegram'));
    }
}

<?php

namespace App\Providers;

use App\Http\Controllers\LiveSessionRegistrationController;
use App\Support\LiveSession;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Mobile networks put many people behind one IP address, so the IP limit
        // is generous and the strict limit is per phone number.
        RateLimiter::for('live-session', function (Request $request) {
            $tooMany = fn () => LiveSessionRegistrationController::backToForm('too_many');
            $limits = [Limit::perMinute(60)->by('ip:'.$request->ip())->response($tooMany)];

            if ($phone = LiveSession::normalizePhone((string) $request->string('phone'))) {
                $limits[] = Limit::perMinute(6)->by('phone:'.$phone)->response($tooMany);
            }

            return $limits;
        });
    }
}

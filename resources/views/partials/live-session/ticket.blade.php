{{-- The visitor's ticket. The form fills in the name while they type, see initTicket() in live-session.js. --}}
@php
    use App\Support\LiveSession;

    $t = config('live_session.ticket');
    $date = LiveSession::dateLabel();
    $time = LiveSession::timeLabel();
@endphp
<div class="my-ticket" data-ticket data-ticket-tilt data-url="{{ parse_url(route('home'), PHP_URL_HOST) }}" data-logo="{{ asset('images/fortix-logo-dark.webp') }}">
    <div class="min-w-0 flex-1 p-4 sm:p-6">
        <p class="text-sm font-semibold text-fortix-gold"><x-t :text="config('live_session.name')" data-ticket-title /></p>
        <p class="mt-1 truncate font-display text-2xl font-bold leading-snug text-white sm:text-3xl">
            <span data-ticket-name @if (blank($name)) hidden @endif>{{ $name }}</span>
            <span class="text-white/45" data-ticket-placeholder @if (filled($name)) hidden @endif><x-t :text="$t['your_name']" /></span>
        </p>
        @if ($date)
            <p class="mt-2 text-sm text-white"><x-t :text="$date" data-ticket-date /></p>
            <p class="text-sm text-white/75"><x-t :text="$time" data-ticket-time /></p>
        @else
            <p class="mt-2 text-sm text-white/75"><x-t :text="config('live_session.labels.date_soon')" data-ticket-date /></p>
        @endif
    </div>
    <div class="my-ticket-stub" aria-hidden="true">
        <span><x-t :text="$t['label']" data-ticket-label /></span>
    </div>
    <span hidden><x-t :text="$t['joining']" data-ticket-joining /></span>
</div>

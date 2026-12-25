@php
    use App\Support\LiveSession;

    $s = config('live_session');
    $startsAt = LiveSession::startsAt();
    $dateLabel = LiveSession::dateLabel();
    $timeLabel = LiveSession::timeLabel();
    $hasEnded = LiveSession::hasEnded();
@endphp
<section id="home" class="session-hero relative overflow-hidden pb-16 pt-10 lg:pb-24 lg:pt-20">
    <div class="session-hero-grid" aria-hidden="true"></div>

    <div class="container-fortix relative grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
        <div class="lg:col-span-7">
            <p class="inline-flex items-center gap-2 rounded-full border border-fortix-gold/40 bg-fortix-gold/10 px-3 py-1 text-sm font-semibold text-fortix-gold">
                <span class="h-2 w-2 rounded-full bg-fortix-gold" aria-hidden="true"></span>
                <x-t :text="$s['hero']['eyebrow']" />
            </p>

            <h1 class="session-headline mt-5 max-w-3xl font-display font-bold text-white">
                <x-t :text="$s['hero']['headline']" />
                @if (filled($s['hero']['headline_accent']['en'] ?? null))
                    <x-t :text="$s['hero']['headline_accent']" class="brand-gradient" />
                @endif
            </h1>

            <p class="lead mt-5 max-w-xl"><x-t :text="$s['hero']['sub']" /></p>

            @if ($dateLabel && ! $hasEnded)
                <p class="mt-5 flex items-start gap-2 font-semibold text-white lg:hidden">
                    <i data-lucide="calendar-days" class="mt-1 h-5 w-5 shrink-0 text-fortix-gold"></i>
                    <span><x-t :text="$dateLabel" class="block" /><x-t :text="$timeLabel" class="block" /></span>
                </p>
            @endif

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="#register" class="btn-primary !px-8 !text-lg">
                    <x-t :text="$s['hero']['register']" />
                    <i data-lucide="arrow-right" class="h-5 w-5"></i>
                </a>
                <a href="#services" class="btn-secondary"><x-t :text="$s['hero']['services']" /></a>
            </div>
            <p class="mt-4 text-sm text-fortix-muted"><x-t :text="$s['hero']['note']" /></p>
        </div>

        <div class="lg:col-span-5">
            <div class="session-ticket p-5 sm:p-7" data-ticket-tilt>
                @unless ($startsAt)
                {{-- A small drawing of a business dashboard, for looks only. --}}
                <svg class="session-art mb-5 hidden w-full sm:block" viewBox="0 0 400 120" fill="none" aria-hidden="true">
                    <rect x="0.5" y="0.5" width="399" height="119" rx="14" fill="#060b11" stroke="rgba(255,255,255,.1)" />
                    <circle cx="18" cy="17" r="4" fill="#e6b325" /><circle cx="32" cy="17" r="4" fill="#2dd4a0" /><circle cx="46" cy="17" r="4" fill="rgba(255,255,255,.25)" />
                    <g fill="rgba(255,255,255,.1)"><rect x="16" y="38" width="62" height="9" rx="4.5" /><rect x="16" y="56" width="46" height="9" rx="4.5" /><rect x="16" y="74" width="56" height="9" rx="4.5" /><rect x="16" y="92" width="38" height="9" rx="4.5" /></g>
                    <g class="session-bars" fill="#2dd4a0"><rect x="104" y="78" width="16" height="26" rx="4" opacity=".45" /><rect x="130" y="66" width="16" height="38" rx="4" opacity=".6" /><rect x="156" y="72" width="16" height="32" rx="4" opacity=".5" /><rect x="182" y="54" width="16" height="50" rx="4" opacity=".8" /><rect x="208" y="42" width="16" height="62" rx="4" /></g>
                    <path class="session-line" d="M250 92 C275 90 280 66 303 70 S335 58 346 48 S368 40 382 30" stroke="#e6b325" stroke-width="3.5" stroke-linecap="round" pathLength="1" />
                    <circle cx="382" cy="30" r="5" fill="#e6b325" />
                </svg>
                @endunless
                <h2 class="text-xl font-bold leading-snug text-white"><x-t :text="$s['name']" /></h2>

                @if ($hasEnded)
                    <p class="mt-4 text-white/85"><x-t :text="$s['labels']['ended']" /></p>
                    <a href="{{ \App\Support\Contact::telegramUrl() }}" target="_blank" rel="noopener" class="btn-primary mt-5 w-full"><x-t :text="$s['success']['telegram']" /></a>
                @elseif ($startsAt)
                    <div class="mt-5" data-session-countdown="{{ json_encode(LiveSession::schedule()) }}" role="timer">
                        <p class="text-sm font-semibold text-fortix-muted" data-countdown-first><x-t :text="$s['labels']['starts_in']" /></p>
                        <p class="text-sm font-semibold text-fortix-gold" data-countdown-next hidden><x-t :text="$s['labels']['next_in']" /></p>
                        <div class="flip-clock mt-2" data-countdown-running>
                            @foreach (['days', 'hours', 'minutes', 'seconds'] as $unit)
                                <div class="text-center">
                                    <span class="flip-digits" data-unit="{{ $unit }}"><span class="flip-digit">0</span><span class="flip-digit">0</span></span>
                                    <x-t :text="$s['labels'][$unit]" class="mt-1.5 block text-xs text-fortix-muted" />
                                </div>
                            @endforeach
                        </div>
                        <p class="live-pill" data-countdown-live hidden><span class="live-dot" aria-hidden="true"></span><x-t :text="$s['labels']['live_now']" /></p>
                        <p class="mt-2 text-white/85" data-countdown-over hidden><x-t :text="$s['labels']['ended']" /></p>
                    </div>
                    @if (LiveSession::days() > 1)
                        <ol class="mt-4 grid grid-cols-2 gap-2">
                            @foreach (range(0, LiveSession::days() - 1) as $day)
                                @php $label = LiveSession::dateLabel($startsAt->addDays($day), 1); @endphp
                                <li class="evening" data-evening="{{ $day }}">
                                    <span class="text-xs font-semibold text-fortix-gold"><x-t :text="['en' => $s['labels']['evening']['en'].' '.($day + 1), 'am' => $s['labels']['evening']['am'].' '.($day + 1)]" /></span>
                                    <span class="block text-sm font-semibold leading-snug text-white"><x-t :text="['en' => $startsAt->addDays($day)->format('D, M j'), 'am' => \Illuminate\Support\Str::beforeLast($label['am'], '፣')]" /></span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                @else
                    <p class="mt-4 rounded-xl border border-fortix-emerald/30 bg-fortix-emerald/10 px-4 py-3 text-white"><x-t :text="$s['labels']['date_soon']" /></p>
                @endif

                <dl class="mt-5 divide-y divide-white/10">
                    @foreach ([
                        ['calendar-days', 'date', $hasEnded ? null : $dateLabel],
                        ['clock', 'time', $hasEnded ? null : $timeLabel],
                        ['monitor-smartphone', 'where', $s['platform']],
                        ['badge-check', 'price', $s['price']],
                    ] as [$icon, $label, $value])
                        @if ($value)
                            <div class="flex items-start gap-3 py-3">
                                <i data-lucide="{{ $icon }}" class="mt-1 h-5 w-5 shrink-0 text-fortix-emerald"></i>
                                <dt class="w-14 shrink-0 text-fortix-muted"><x-t :text="$s['labels'][$label]" /></dt>
                                <dd class="min-w-0 font-semibold text-white"><x-t :text="$value" /></dd>
                            </div>
                        @endif
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
</section>

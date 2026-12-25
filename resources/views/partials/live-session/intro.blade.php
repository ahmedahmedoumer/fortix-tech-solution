@php $s = config('live_session'); @endphp

{{-- WHO IS THIS FOR --}}
<section id="audience" class="section-compact scroll-mt-24">
    <div class="container-fortix">
        <h2 class="heading-session reveal"><x-t :text="$s['audience']['title']" /></h2>
        <div class="mt-8 grid gap-5 lg:grid-cols-2">
            @foreach ($s['audience']['cards'] as $card)
                <article class="card card-hover reveal flex flex-col p-6 sm:p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-fortix-gold/15 text-fortix-gold">
                        <i data-lucide="{{ $card['icon'] }}" class="h-6 w-6"></i>
                    </div>
                    <h3 class="mt-5 text-xl font-bold leading-snug text-white"><x-t :text="$card['title']" /></h3>
                    <p class="mt-3 text-white/85"><x-t :text="$card['text']" /></p>
                    @if (! empty($card['path']))
                        <ol class="mt-5 flex flex-wrap items-center gap-x-2 gap-y-2 text-sm font-semibold text-white" lang="en">
                            @foreach ($card['path'] as $step)
                                <li class="flex items-center gap-2">
                                    <span class="rounded-lg border border-fortix-emerald/30 bg-fortix-emerald/10 px-2.5 py-1">{{ $step }}</span>
                                    @unless ($loop->last)<span class="text-fortix-muted" aria-hidden="true">→</span>@endunless
                                </li>
                            @endforeach
                        </ol>
                    @endif
                    <ul class="mb-7 mt-5 space-y-2 text-white/85">
                        @foreach ($card['points'] as $point)
                            <li class="flex gap-3"><i data-lucide="check" class="mt-1 h-5 w-5 shrink-0 text-fortix-emerald"></i><span><x-t :text="$point" /></span></li>
                        @endforeach
                    </ul>
                    <a href="{{ route('home', ['audience' => $card['role']]) }}#register" data-audience="{{ $card['role'] }}" class="btn-primary mt-auto w-full"><x-t :text="$card['button']" /></a>
                </article>
            @endforeach
        </div>
        <div class="reveal mt-5 flex flex-col gap-4 rounded-2xl border border-white/10 bg-white/5 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p class="text-white"><x-t :text="$s['audience']['services_line']" /></p>
            <a href="#contact" class="btn-secondary shrink-0"><x-t :text="$s['audience']['services_button']" /></a>
        </div>
    </div>
</section>

{{-- WHAT YOU WILL LEARN --}}
<section id="training" class="section-compact scroll-mt-24">
    <div class="container-fortix">
        <h2 class="heading-session reveal"><x-t :text="$s['learn']['title']" /></h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($s['learn']['items'] as $item)
                <div class="card reveal flex gap-4 p-5 sm:block sm:p-6">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-fortix-emerald/15 text-fortix-emerald">
                        <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <h3 class="font-bold leading-snug text-white sm:mt-4 sm:text-lg"><x-t :text="$item['title']" /></h3>
                        <p class="mt-1.5 text-[0.9375rem] text-fortix-muted"><x-t :text="$item['text']" /></p>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($s['gifts'])
            <div class="reveal mt-5 rounded-2xl border border-fortix-gold/30 bg-fortix-gold/10 p-5 sm:p-6">
                <h3 class="flex items-center gap-2 font-bold text-fortix-gold"><i data-lucide="gift" class="h-5 w-5"></i><x-t :text="$s['gifts_title']" /></h3>
                <ul class="mt-3 space-y-2 text-white">
                    @foreach ($s['gifts'] as $gift)
                        <li class="flex gap-3"><i data-lucide="check" class="mt-1 h-5 w-5 shrink-0 text-fortix-gold"></i><span><x-t :text="$gift" /></span></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>

{{-- TEACHERS --}}
@if ($s['teachers'])
<section id="teachers" class="section-compact scroll-mt-24">
    <div class="container-fortix">
        <h2 class="heading-session reveal"><x-t :text="$s['teachers_title']" /></h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($s['teachers'] as $teacher)
                <article class="card reveal flex items-center gap-4 p-5">
                    @if (! empty($teacher['photo']))
                        <img src="{{ asset($teacher['photo']) }}" alt="" width="88" height="88" loading="lazy" decoding="async" class="h-22 w-22 shrink-0 rounded-2xl object-cover">
                    @else
                        <span class="flex h-22 w-22 shrink-0 items-center justify-center rounded-2xl bg-fortix-forest font-display text-3xl font-bold text-white" aria-hidden="true">{{ mb_substr($teacher['name']['en'], 0, 1) }}</span>
                    @endif
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-white"><x-t :text="$teacher['name']" /></h3>
                        <p class="text-sm text-white/85"><x-t :text="$teacher['role']" /></p>
                        @if (! empty($teacher['company']))
                            <p class="text-sm font-semibold text-fortix-gold">{{ $teacher['company'] }}</p>
                        @endif
                        @if (! empty($teacher['years']))
                            <p class="text-sm text-fortix-muted">{{ $teacher['years'] }}+ <x-t :text="$s['teachers_years']" /></p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

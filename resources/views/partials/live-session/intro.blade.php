@php $s = config('live_session'); @endphp

{{-- WHAT WE WILL COVER --}}
@if ($s['learn']['items'])
<section id="training" class="section-compact scroll-mt-24">
    <div class="container-fortix">
        <div class="reveal max-w-2xl">
            <h2 class="heading-session"><x-t :text="$s['learn']['title']" /></h2>
            <p class="mt-3 text-white/85"><x-t :text="$s['learn']['intro']" /></p>
        </div>
        <ol class="agenda mt-8">
            @foreach ($s['learn']['items'] as $item)
                <li class="agenda-card spotlight reveal">
                    <span class="agenda-number" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-fortix-emerald/15 text-fortix-emerald">
                        <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5"></i>
                    </span>
                    <div class="relative">
                        <h3 class="text-lg font-bold leading-snug text-white"><x-t :text="$item['title']" /></h3>
                        <p class="mt-1.5 text-[0.9375rem] text-fortix-muted"><x-t :text="$item['text']" /></p>
                    </div>
                </li>
            @endforeach
        </ol>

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
@endif

{{-- THREE WAYS TO GET SOFTWARE --}}
@if ($s['ways']['cards'])
<section id="ways" class="section-compact scroll-mt-24">
    <div class="container-fortix">
        <div class="reveal max-w-2xl">
            <h2 class="heading-session"><x-t :text="$s['ways']['title']" /></h2>
            <p class="mt-3 text-white/85"><x-t :text="$s['ways']['intro']" /></p>
        </div>
        <div class="mt-8 grid gap-5 lg:grid-cols-3">
            @foreach ($s['ways']['cards'] as $card)
                <article class="card reveal flex flex-col p-6">
                    <div class="flex items-center gap-4">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-fortix-gold/15 text-fortix-gold"><i data-lucide="{{ $card['icon'] }}" class="h-6 w-6"></i></span>
                        <h3 class="text-xl font-bold leading-snug text-white"><x-t :text="$card['title']" /></h3>
                    </div>
                    <dl class="mb-6 mt-5 divide-y divide-white/10">
                        @foreach (['best' => 'text-fortix-emerald', 'cost' => 'text-white', 'watch' => 'text-fortix-gold'] as $key => $color)
                            <div class="py-3">
                                <dt class="text-sm font-semibold {{ $color }}"><x-t :text="$s['ways']['labels'][$key]" /></dt>
                                <dd class="mt-1 text-white/85"><x-t :text="$card[$key]" /></dd>
                            </div>
                        @endforeach
                    </dl>
                    <a href="{{ route('home', ['interest' => $card['interest']]) }}#register" data-interest="{{ $card['interest'] }}" class="btn-secondary mt-auto w-full"><x-t :text="$card['button']" /><i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- BUYING CHECKLIST --}}
@if ($s['checklist']['items'])
<section id="checklist" class="section-compact scroll-mt-24">
    <div class="container-fortix">
        <div class="reveal checklist-panel grid gap-8 p-5 sm:p-8 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:gap-12 lg:p-10" data-checklist>
            <div>
                <h2 class="heading-session"><x-t :text="$s['checklist']['title']" /></h2>
                <p class="mt-3 text-white/85"><x-t :text="$s['checklist']['intro']" /></p>
                <div class="mt-6 hidden lg:block">@include('partials.live-session.checklist-result')</div>
            </div>
            <div>
                <ul class="grid gap-2">
                    @foreach ($s['checklist']['items'] as $item)
                        <li>
                            <label class="check-row">
                                <input type="checkbox" class="h-6 w-6 shrink-0 accent-fortix-emerald" autocomplete="off">
                                <span><x-t :text="$item" /></span>
                            </label>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-6 lg:hidden">@include('partials.live-session.checklist-result')</div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- TOOLS --}}
<section id="tools" class="section-compact scroll-mt-24">
    <div class="container-fortix">
        @if ($s['tools']['free'] || $s['tools']['build'])
            <h2 class="heading-session reveal"><x-t :text="$s['tools']['title']" /></h2>
            <div class="mt-8 grid gap-8 lg:grid-cols-2 lg:gap-12">
                @foreach (['free' => 'gift', 'build' => 'wrench'] as $list => $icon)
                    @if ($s['tools'][$list])
                        <div class="reveal">
                            <h3 class="flex items-center gap-3 text-lg font-bold text-white"><i data-lucide="{{ $icon }}" class="h-5 w-5 text-fortix-gold"></i><x-t :text="$s['tools'][$list.'_title']" /></h3>
                            <ul class="mt-4 divide-y divide-white/10 border-y border-white/10">
                                @foreach ($s['tools'][$list] as $tool)
                                    <li class="py-4">
                                        <p class="font-semibold text-fortix-emerald">{{ $tool['name'] }}</p>
                                        <p class="mt-1 text-[0.9375rem] text-white/85"><x-t :text="$tool['text']" /></p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
        <div class="reveal mt-8 flex flex-col gap-4 rounded-2xl border border-white/10 bg-white/5 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p class="text-white"><x-t :text="$s['tools']['services_line']" /></p>
            <a href="#contact" class="btn-secondary shrink-0"><x-t :text="$s['tools']['services_button']" /></a>
        </div>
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
                        <img src="{{ \App\Support\LiveSession::imageUrl($teacher['photo']) }}" alt="" width="88" height="88" loading="lazy" decoding="async" class="h-22 w-22 shrink-0 rounded-2xl object-cover">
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

{{-- Two small tools: software finder and cost calculator. Nothing here is sent or saved. --}}
@php
    $try = config('live_session.try');
    $finder = $try['finder'];
    $calc = $try['calculator'];
@endphp
<section id="try" class="section-compact scroll-mt-24">
    <div class="container-fortix">
        <div class="reveal max-w-2xl">
            <h2 class="heading-session"><x-t :text="$try['title']" /></h2>
            <p class="mt-3 text-white/85"><x-t :text="$try['intro']" /></p>
        </div>

        <div class="mt-8 grid gap-5 lg:grid-cols-2">
            <div class="try-card try-card-emerald reveal" data-finder>
                <h3 class="text-xl font-bold text-white"><x-t :text="$finder['title']" /></h3>
                <div class="mt-4 flex gap-2" aria-hidden="true">
                    @foreach ($finder['questions'] as $question)
                        <span class="finder-step" data-finder-dot></span>
                    @endforeach
                </div>

                <div class="mt-5 flex-1">
                    @foreach ($finder['questions'] as $key => $question)
                        <fieldset data-finder-question="{{ $key }}" @unless ($loop->first) hidden @endunless>
                            <legend class="text-lg text-white" tabindex="-1">
                                <span class="mb-1 block text-sm text-fortix-muted"><x-t :text="$finder['question']" /> {{ $loop->iteration }} / {{ $loop->count }}</span>
                                <x-t :text="$question['text']" />
                            </legend>
                            <div class="mt-4 grid gap-2.5">
                                @foreach ($question['answers'] as $value => $answer)
                                    <button type="button" class="finder-answer" value="{{ $value }}"><x-t :text="$answer" /><i data-lucide="arrow-right" class="h-4 w-4 shrink-0 text-fortix-emerald"></i></button>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach

                    @foreach ($finder['results'] as $interest => $result)
                        <div data-finder-result="{{ $interest }}" tabindex="-1" class="finder-result" hidden>
                            <p class="text-sm font-semibold text-fortix-emerald"><x-t :text="$finder['result']" /></p>
                            <p class="mt-2 font-display text-2xl font-bold leading-snug text-white sm:text-3xl"><x-t :text="$result['title']" /></p>
                            <p class="mt-3 text-white/85"><x-t :text="$result['text']" /></p>
                            <a href="{{ route('home', ['interest' => $interest]) }}#register" data-interest="{{ $interest }}" class="btn-primary mt-6 w-full sm:w-auto"><x-t :text="$finder['button']" /></a>
                            <button type="button" data-finder-again class="mt-3 flex min-h-11 items-center text-sm font-semibold text-white underline underline-offset-4"><x-t :text="$finder['again']" /></button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="try-card try-card-gold reveal" data-calculator>
                <h3 class="text-xl font-bold text-white"><x-t :text="$calc['title']" /></h3>
                <p class="mt-2 text-white/85"><x-t :text="$calc['intro']" /></p>
                <div class="mt-5 space-y-4">
                    @foreach ($calc['fields'] as $key => $field)
                        @php [$min, $max, $step, $value] = $field['range']; @endphp
                        <label class="block">
                            <span class="flex items-baseline justify-between gap-4 text-white">
                                <span><x-t :text="$field['label']" /></span>
                                <output class="font-display text-xl font-bold tabular-nums text-fortix-gold" data-calc-value="{{ $key }}">{{ $value }}</output>
                            </span>
                            <input type="range" min="{{ $min }}" max="{{ $max }}" step="{{ $step }}" value="{{ $value }}" class="calc-range" data-calc="{{ $key }}" autocomplete="off">
                        </label>
                    @endforeach
                </div>
                <div class="mt-6 rounded-2xl bg-black/30 p-5" aria-live="polite" aria-atomic="true">
                    <p class="text-white"><span class="block font-display text-4xl font-bold tabular-nums text-fortix-gold sm:text-5xl" data-calc-birr></span><x-t :text="$calc['result']" /></p>
                    <p class="mt-2 text-white/85"><span class="font-semibold tabular-nums text-white" data-calc-hours></span> <x-t :text="$calc['hours_result']" /></p>
                </div>
                <p class="mt-4 text-sm text-fortix-muted"><x-t :text="$calc['note']" /></p>
            </div>
        </div>
    </div>
</section>

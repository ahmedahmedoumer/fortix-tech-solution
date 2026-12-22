@php
    use App\Models\TrainingRegistration;
    use App\Support\TrainingCatalog;

    $trainingSessions = TrainingCatalog::sessions();
    $nextTrainingSession = TrainingCatalog::nextUpcoming();
    $clients = config('training.clients', []);
    $giftSpots = max(1, (int) config('training.gift_spots', 3));
    $giftClaimed = TrainingRegistration::giftClaimCount();
    $giftPercent = (int) min(100, round((min($giftClaimed, $giftSpots) / $giftSpots) * 100));
    $selectedSessions = old('sessions', array_values(array_filter([request('session')])));
    if (! is_array($selectedSessions)) {
        $selectedSessions = [$selectedSessions];
    }
    $selectedBusiness = old('business_type', request('business_type'));
    $giftChecked = (string) old('claims_stock_gift', '1') === '1';
@endphp

<section id="training" class="section scroll-mt-24">
    <div class="container-fortix lg:grid lg:grid-cols-[minmax(0,1fr)_17rem] lg:items-start lg:gap-8">
        <div>
        <div class="mx-auto max-w-3xl text-center reveal">
            <span class="eyebrow">Free Training Series · ነፃ የስልጠና ተከታታይ</span>
            <h2 class="heading am mt-4">ነፃ የስልጠና ተከታታይ</h2>
            <p class="lead mt-4">Pick a session. Each card is one class in the series, with the Amharic title first.</p>
        </div>

        @if ($nextTrainingSession)
            <div class="card mx-auto mt-8 max-w-xl p-5 text-center reveal">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-fortix-gold">Next session</p>
                <p class="am mt-2 text-lg font-semibold text-white">{{ $nextTrainingSession['title_am'] }}</p>
                <p class="mt-1 text-sm text-fortix-muted">{{ $nextTrainingSession['title_en'] }} · {{ $nextTrainingSession['date_label'] }}</p>
                <p class="mt-4 font-display text-3xl font-bold text-fortix-emerald" data-countdown="{{ $nextTrainingSession['starts_at']->toIso8601String() }}" aria-live="polite">--</p>
            </div>
        @endif

        <div class="mt-10 grid gap-5 md:grid-cols-2">
            @foreach ($trainingSessions as $session)
                <article class="card card-hover reveal flex flex-col p-5 sm:p-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-fortix-gold px-3 py-1 text-xs font-bold text-[#030508]">{{ $session['date_label'] }}</span>
                        <span class="text-xs text-fortix-muted">{{ $session['duration'] }}</span>
                        @if ($session['is_past'])
                            <span class="rounded-full border border-white/15 px-3 py-1 text-xs text-white">Recording coming soon</span>
                        @endif
                    </div>
                    <h3 class="am mt-4 text-xl font-bold leading-snug text-white">{{ $session['title_am'] }}</h3>
                    <p class="mt-2 text-sm text-fortix-muted">{{ $session['title_en'] }}</p>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-[0.12em] text-fortix-emerald">What you will learn</p>
                    <ul class="check-list mt-3 space-y-2 text-sm text-white/85">
                        @foreach ($session['learn_am'] as $point)
                            <li class="am flex gap-2">
                                <span class="check-pop mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-fortix-emerald/15 text-fortix-emerald" aria-hidden="true">✓</span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                        @foreach ($session['learn'] as $point)
                            <li class="flex gap-2">
                                <span class="check-pop mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-fortix-emerald/15 text-fortix-emerald" aria-hidden="true">✓</span>
                                <span>{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-4 text-sm text-fortix-gold">{{ $session['seats'] }}</p>
                    @if (preg_match('/(\d+)\s*\/\s*(\d+)/', (string) $session['seats'], $seatMatch) && (int) $seatMatch[2] > 0)
                        @php $seatPercent = (int) min(100, round(((int) $seatMatch[1] / (int) $seatMatch[2]) * 100)); @endphp
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-valuemin="0" aria-valuemax="{{ (int) $seatMatch[2] }}" aria-valuenow="{{ (int) $seatMatch[1] }}" aria-label="Seats filled">
                            <div class="h-full rounded-full bg-fortix-gold" style="width: {{ $seatPercent }}%"></div>
                        </div>
                    @endif
                    <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:flex-wrap">
                        @if ($session['is_past'])
                            <span class="text-sm text-fortix-muted">ቅጂ በቅርቡ ይመጣል</span>
                        @else
                            <a href="{{ route('home', ['session' => $session['id']]) }}#register" data-select-session="{{ $session['id'] }}" class="btn-primary w-full sm:w-auto">Register</a>
                        @endif
                        @if ($session['starts_at'])
                            <a href="{{ route('training.ics', $session['id']) }}" class="btn-secondary w-full sm:w-auto">Add to calendar</a>
                            <a href="{{ \App\Support\TrainingCatalog::googleCalendarUrl($session) }}" target="_blank" rel="noopener" class="btn-secondary w-full sm:w-auto">Google Calendar</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <article id="stock-gift" class="card relative mt-8 overflow-hidden p-5 sm:p-8">
            <span class="gift-ribbon absolute right-0 top-0 rounded-bl-2xl bg-fortix-gold px-4 py-2 text-xs font-bold uppercase tracking-wide text-[#030508]" data-loop>Free gift</span>
            <div class="max-w-2xl">
                <p class="eyebrow"><i data-lucide="gift" class="h-4 w-4"></i> Stock Management System</p>
                <h3 class="heading am mt-3 text-2xl sm:text-3xl">የስቶክ አስተዳደር ስርዓት</h3>
                <p class="lead mt-3">Register for the series and claim a spot for the Stock Management System. The ታህሳስ 24 class explains how to get free software, how price is managed, and how to use it.</p>
                <p class="mt-4 text-sm font-semibold text-white">{{ $giftClaimed }} of {{ $giftSpots }} spots claimed</p>
                <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $giftSpots }}" aria-valuenow="{{ min($giftClaimed, $giftSpots) }}" aria-label="Gift spots claimed">
                    <div class="gift-bar h-full origin-left rounded-full bg-fortix-gold" style="transform: scaleX({{ $giftPercent / 100 }})"></div>
                </div>
            </div>
        </article>
        </div>
        <aside class="sticky top-28 mt-8 hidden lg:block">
            <div class="card p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-fortix-gold">Register</p>
                <p class="am mt-3 text-lg font-semibold text-white">ነፃ ስልጠና ይመዝገቡ</p>
                @if ($nextTrainingSession)
                    <p class="mt-2 text-sm text-fortix-muted">{{ $nextTrainingSession['date_label'] }}</p>
                @endif
                <a href="#register" class="btn-primary mt-4 w-full">Register</a>
            </div>
        </aside>
    </div>
</section>

<section id="software-quiz" class="section scroll-mt-24">
    <div class="container-fortix">
        <div class="mx-auto max-w-2xl reveal">
            <span class="eyebrow">Quiz</span>
            <h2 class="heading am mt-4">የትኛው ሶፍትዌር ያስፈልግዎታል?</h2>
            <p class="lead mt-3">Which software do you need? Four short questions, then a recommendation you can send into the form.</p>
            <div class="card mt-8 p-5 sm:p-6" data-quiz>
                <p class="text-xs font-semibold text-fortix-muted" data-quiz-progress>Question 1 of 4</p>
                <div data-quiz-step="1">
                    <h3 class="mt-3 text-lg font-bold text-white">What kind of business do you run?</h3>
                    <p class="am text-sm text-fortix-muted">ንግድዎ ምን ዓይነት ነው?</p>
                    <div class="mt-4 grid gap-2">
                        @foreach (\App\Support\TrainingCatalog::businessTypes() as $value)
                            <button type="button" class="quiz-choice" data-quiz-key="business_type" data-quiz-value="{{ $value }}">{{ \App\Support\TrainingCatalog::businessTypeLabel($value) }}</button>
                        @endforeach
                    </div>
                </div>
                <div data-quiz-step="2" hidden>
                    <h3 class="mt-3 text-lg font-bold text-white">What is the biggest pain?</h3>
                    <p class="am text-sm text-fortix-muted">ዋናው ችግር ምንድን ነው?</p>
                    <div class="mt-4 grid gap-2">
                        @foreach (config('training.pains') as $value)
                            <button type="button" class="quiz-choice" data-quiz-key="pain" data-quiz-value="{{ $value }}">{{ $value }}</button>
                        @endforeach
                    </div>
                </div>
                <div data-quiz-step="3" hidden>
                    <h3 class="mt-3 text-lg font-bold text-white">How big is the team?</h3>
                    <p class="am text-sm text-fortix-muted">ቡድኑ ምን ያህል ነው?</p>
                    <div class="mt-4 grid gap-2">
                        @foreach (config('training.team_sizes') as $value)
                            <button type="button" class="quiz-choice" data-quiz-key="team_size" data-quiz-value="{{ $value }}">{{ $value }}</button>
                        @endforeach
                    </div>
                </div>
                <div data-quiz-step="4" hidden>
                    <h3 class="mt-3 text-lg font-bold text-white">What budget range fits now?</h3>
                    <p class="am text-sm text-fortix-muted">አሁን የትኛው በጀት ይሆናል?</p>
                    <div class="mt-4 grid gap-2">
                        @foreach (config('training.budgets') as $value)
                            <button type="button" class="quiz-choice" data-quiz-key="budget" data-quiz-value="{{ $value }}">{{ $value }}</button>
                        @endforeach
                    </div>
                </div>
                <div data-quiz-result hidden>
                    <h3 class="am mt-3 text-lg font-bold text-white" data-quiz-title></h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/85" data-quiz-body></p>
                    <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                        <button type="button" class="btn-primary w-full sm:w-auto" data-quiz-apply>Use this in the form</button>
                        <button type="button" class="btn-secondary w-full sm:w-auto" data-quiz-restart>Start again</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="our-work" class="section scroll-mt-24">
    <div class="container-fortix">
        <div class="mx-auto max-w-2xl text-center reveal">
            <span class="eyebrow">Our Work · ስራችን</span>
            <h2 class="heading mt-4">Work with businesses we already build for</h2>
            <p class="lead mt-4">Three clients. The result line and the quote stay empty until the client approves the wording.</p>
        </div>
        <div class="work-track mt-12" data-work-track tabindex="0">
            @foreach ($clients as $client)
                @php
                    $showResult = ! empty($client['result']) && ! str_contains((string) $client['result'], '[ADD');
                    $showQuote = ! empty($client['quote']) && ! str_contains((string) $client['quote'], '[ADD');
                @endphp
                <article class="card card-hover flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-white/10 px-5 py-4">
                        @include('partials.client-logo', ['client' => $client])
                        <span class="shrink-0 rounded-full border border-fortix-emerald/30 px-3 py-1 text-xs text-fortix-emerald">{{ $client['industry_en'] }}</span>
                    </div>
                    {{-- TODO: supply a compressed WebP screenshot at public/{{ $client['screenshot'] }} --}}
                    <div class="aspect-[16/10] bg-[#0c121c]">
                        @if (! empty($client['screenshot']) && is_file(public_path($client['screenshot'])))
                            <img src="{{ asset($client['screenshot']) }}" alt="{{ $client['name'] }} screenshot" width="640" height="400" class="h-full w-full object-cover" loading="lazy" decoding="async">
                        @else
                            <div class="flex h-full items-center justify-center px-4 text-center text-sm text-fortix-muted">Screenshot slot</div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="am text-lg font-bold text-white">{{ $client['name_am'] }}</h3>
                        <p class="text-sm text-fortix-muted">{{ $client['name'] }} · {{ $client['industry_en'] }}</p>
                        <div class="mt-4 space-y-3 text-sm">
                            <div>
                                <p class="font-semibold text-fortix-gold">Challenge · <span class="am">ፈተና</span></p>
                                <p class="mt-1 text-white/85">{{ $client['challenge_en'] }}</p>
                                <p class="am mt-1 text-white/70">{{ $client['challenge_am'] }}</p>
                            </div>
                            <div>
                                <p class="font-semibold text-fortix-gold">Solution · <span class="am">መፍትሄ</span></p>
                                <p class="mt-1 text-white/85">{{ $client['solution_en'] }}</p>
                                <p class="am mt-1 text-white/70">{{ $client['solution_am'] }}</p>
                            </div>
                            @if ($showResult)
                                <div>
                                    <p class="font-semibold text-fortix-gold">Result · <span class="am">ውጤት</span></p>
                                    <p class="mt-1 text-white">{{ $client['result'] }}</p>
                                </div>
                            @endif
                            @if ($showQuote)
                                <p class="text-white/70">{{ $client['quote'] }}</p>
                            @endif
                        </div>
                        <a href="{{ route('home', ['business_type' => $client['business_type']]) }}#register" class="btn-primary mt-6 w-full">Build something like this</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="register" class="section scroll-mt-24">
    <div class="container-fortix">
        <div class="mx-auto max-w-2xl">
            <div class="reveal">
                <span class="eyebrow">Register · ይመዝገቡ</span>
                <h2 class="heading am mt-4">ነፃ ስልጠና ይመዝገቡ</h2>
                <p class="lead mt-3">Choose one or more sessions. We store the session ids with your registration.</p>
            </div>

            @if (session('training_registered'))
                <div class="card mt-6 p-6 text-center" role="status">
                    <div class="success-check" aria-hidden="true">✓</div>
                    <p class="am text-2xl font-bold text-white">ተመዝግበዋል</p>
                    <p class="mt-2 text-white/85">You are registered. We will use this list for reminders and the session you picked.</p>
                    @php $successTelegram = config('training.telegram_url') ?: ($settings['telegram'] ?? ''); @endphp
                    @if ($successTelegram)
                        <a href="{{ $successTelegram }}" target="_blank" rel="noopener" class="btn-primary mt-5">Join Telegram</a>
                    @endif
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm text-white" role="alert">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="post" action="{{ route('training.register') }}" id="training-form" class="card mt-8 space-y-4 p-5 sm:p-6" data-draft="fortix-training-draft" @if($errors->any() || old('name')) data-skip-draft="1" @endif>
                @csrf
                <input type="hidden" name="source" value="{{ old('source', 'form') }}">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-fortix-gold" data-step-label>Step 1 of 3</p>
                <div class="h-1 overflow-hidden rounded-full bg-white/10" aria-hidden="true"><div class="step-bar" data-step-bar style="transform: scaleX(0.34)"></div></div>
                <div data-reg-step="1" class="space-y-4">
                <label class="block text-sm font-semibold text-white">
                    Name · <span class="am font-normal">ስም</span>
                    <input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="form-input mt-2">
                </label>
                <label class="block text-sm font-semibold text-white">
                    Phone · <span class="am font-normal">ስልክ</span>
                    <input name="phone" value="{{ old('phone') }}" required maxlength="40" autocomplete="tel" inputmode="tel" class="form-input mt-2">
                </label>
                <label class="block text-sm font-semibold text-white">
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" required maxlength="160" autocomplete="email" class="form-input mt-2">
                </label>
                <p class="hidden text-sm text-fortix-gold" data-step-error role="alert"></p>
                <button type="button" class="btn-primary" data-step-next>Continue</button>
                </div>
                <div data-reg-step="2" class="hidden space-y-4">
                <label class="block text-sm font-semibold text-white">
                    Business type · <span class="am font-normal">የንግድ አይነት</span>
                    <select name="business_type" required class="form-input mt-2">
                        @foreach (\App\Support\TrainingCatalog::businessTypes() as $type)
                            <option value="{{ $type }}" @selected($selectedBusiness === $type)>{{ \App\Support\TrainingCatalog::businessTypeLabel($type) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-semibold text-white {{ $selectedBusiness === 'Other' ? '' : 'hidden' }}" data-business-other>
                    Your business name · <span class="am font-normal">የንግድ ስም</span>
                    <input name="business_type_other" value="{{ old('business_type_other') }}" maxlength="80" class="form-input mt-2" placeholder="Pharmacy, construction, cafe">
                </label>
                <p class="hidden text-sm text-fortix-gold" data-step-error role="alert"></p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" class="btn-secondary" data-step-back>Back</button>
                    <button type="button" class="btn-primary" data-step-next>Continue</button>
                </div>
                </div>
                <div data-reg-step="3" class="hidden space-y-4">
                <fieldset>
                    <legend class="text-sm font-semibold text-white">Which sessions do you want to join?</legend>
                    <p class="am mt-1 text-sm text-fortix-muted">የትኞቹን ክፍለ ጊዜዎች መቀላቀል ይፈልጋሉ?</p>
                    <div class="mt-3 space-y-2">
                        @foreach ($trainingSessions as $session)
                            <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/5 px-3 py-3 text-sm">
                                <input
                                    type="checkbox"
                                    name="sessions[]"
                                    value="{{ $session['id'] }}"
                                    class="mt-1 h-4 w-4 shrink-0"
                                    @disabled($session['is_past'])
                                    @checked(in_array($session['id'], $selectedSessions, true))
                                >
                                <span class="min-w-0">
                                    <span class="am block font-semibold text-white">{{ $session['title_am'] }}</span>
                                    <span class="block text-fortix-muted">{{ $session['title_en'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <label class="flex items-start gap-3 text-sm text-white">
                    <input type="hidden" name="claims_stock_gift" value="0">
                    <input type="checkbox" name="claims_stock_gift" value="1" class="mt-1 h-4 w-4 shrink-0" @checked($giftChecked)>
                    <span>Claim a free Stock Management System spot. <span class="am">የስቶክ ስርዓቱን ነፃ ቦታ ይያዙ።</span></span>
                </label>
                <p class="hidden text-sm text-fortix-gold" data-step-error role="alert"></p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" class="btn-secondary" data-step-back>Back</button>
                    <button type="submit" class="btn-primary">ነፃ ስልጠና ይመዝገቡ</button>
                </div>
                </div>
            </form>
        </div>
    </div>
</section>

@php
    use App\Support\Contact;
    use App\Support\LiveSession;

    $s = config('live_session');
    $f = $s['form'];
    $registered = session('live_session_registered');
    $showSuccess = ($registered['id'] ?? null) === LiveSession::id() && ! $errors->any() && ! request()->boolean('another');
    $selectedType = old('business_type');
    $selectedInterest = old('interest', request('interest'));
    $openOptional = $errors->hasAny(['business_name', 'email', 'telegram', 'learning_goal']) || old('business_name') || old('email') || old('telegram') || old('learning_goal');
    $dateLabel = LiveSession::dateLabel();
    $timeLabel = LiveSession::timeLabel();
@endphp
<section id="register" class="section-compact scroll-mt-20">
    <div class="container-fortix">
        <div class="mx-auto max-w-xl">
            @if (! LiveSession::registrationOpen())
                <div class="card p-6 text-center">
                    <p class="text-lg text-white"><x-t :text="$s['labels']['ended']" /></p>
                    <a href="{{ Contact::telegramUrl() }}" target="_blank" rel="noopener" class="btn-primary mt-5"><x-t :text="$s['success']['telegram']" /></a>
                </div>
            @elseif ($showSuccess)
                <div class="card border-fortix-emerald/40 p-6 text-center sm:p-8" role="status" @unless ($registered['already']) data-celebrate @endunless>
                    <div class="success-check" aria-hidden="true"><i data-lucide="check" class="h-6 w-6"></i></div>
                    <h2 class="text-2xl font-bold text-white sm:text-3xl"><x-t :text="$s['success']['title']" /></h2>
                    <p class="mt-3 text-white/85"><x-t :text="$s['success'][$registered['already'] ? 'already' : 'text']" /></p>

                    <div class="mt-6 text-left">@include('partials.live-session.ticket', ['name' => $registered['name'] ?? ''])</div>

                    <div class="mt-6 grid gap-3">
                        <button type="button" class="btn-primary w-full" data-ticket-picture><i data-lucide="gift" class="h-5 w-5"></i><x-t :text="$s['ticket']['save']" /></button>
                        <a href="{{ Contact::telegramUrl() }}" target="_blank" rel="noopener" class="btn-secondary w-full"><i data-lucide="send" class="h-5 w-5"></i><x-t :text="$s['success']['telegram']" /></a>
                        @if (LiveSession::joinUrl())
                            <a href="{{ LiveSession::joinUrl() }}" target="_blank" rel="noopener" class="btn-secondary w-full"><i data-lucide="monitor-smartphone" class="h-5 w-5"></i><x-t :text="$s['success']['join']" /></a>
                        @endif
                        @if ($dateLabel)
                            <div class="grid gap-3 sm:grid-cols-2">
                                <a href="{{ LiveSession::googleCalendarUrl() }}" target="_blank" rel="noopener" class="btn-secondary w-full !px-4"><i data-lucide="calendar-plus" class="h-5 w-5"></i><x-t :text="$s['success']['google']" /></a>
                                <a href="{{ route('live-session.ics') }}" class="btn-secondary w-full !px-4"><i data-lucide="calendar-plus" class="h-5 w-5"></i><x-t :text="$s['success']['ics']" /></a>
                            </div>
                        @endif
                        {{-- Opens the phone's share menu when there is one, otherwise Telegram sharing. --}}
                        <a
                            href="https://t.me/share/url?url={{ rawurlencode(LiveSession::shareUrl()) }}&text={{ rawurlencode($s['success']['share_message']['en']."\n".$s['success']['share_message']['am']) }}"
                            target="_blank" rel="noopener" class="btn-secondary w-full"
                            data-share-url="{{ LiveSession::shareUrl() }}"
                            data-share-en="{{ $s['success']['share_message']['en'] }}"
                            data-share-am="{{ $s['success']['share_message']['am'] }}"
                        ><i data-lucide="share-2" class="h-5 w-5"></i><x-t :text="$s['success']['share']" /></a>
                    </div>
                    @unless (LiveSession::joinUrl())
                        <p class="mt-5 text-sm text-fortix-muted"><x-t :text="$s['success']['join_soon']" /></p>
                    @endunless
                    <a href="{{ route('home', ['another' => 1]) }}#register" class="mt-4 inline-flex min-h-11 items-center text-sm font-semibold text-fortix-emerald underline underline-offset-4"><x-t :text="$s['success']['another']" /></a>
                </div>
            @else
                <h2 class="heading-session"><x-t :text="$f['title']" /></h2>
                <p class="mt-3 text-white/85"><x-t :text="$f['intro']" /></p>

                <div class="mt-6">
                    @include('partials.live-session.ticket', ['name' => old('full_name', '')])
                    <p class="mt-2 text-sm text-fortix-muted"><x-t :text="$s['ticket']['hint']" /></p>
                </div>

                <form method="post" action="{{ route('live-session.register') }}" id="live-session-form" class="card mt-6 space-y-5 p-5 sm:p-7" data-no-toast>
                    @csrf
                    <input type="hidden" name="locale" value="{{ old('locale', 'en') }}">
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label>Fax <input type="text" name="fax_number" tabindex="-1" autocomplete="off"></label>
                    </div>

                    @include('partials.live-session.error', ['field' => 'form'])

                    <div>
                        <label for="ls-name" class="field-label"><x-t :text="$f['name']" /></label>
                        <input id="ls-name" name="full_name" value="{{ old('full_name') }}" required minlength="2" maxlength="120" autocomplete="name" class="form-input" aria-describedby="error-full_name" @error('full_name') aria-invalid="true" @enderror>
                        @include('partials.live-session.error', ['field' => 'full_name'])
                    </div>

                    <div>
                        <label for="ls-phone" class="field-label"><x-t :text="$f['phone']" /></label>
                        <input id="ls-phone" type="tel" name="phone" value="{{ old('phone') }}" required maxlength="20" autocomplete="tel" inputmode="tel" class="form-input" aria-describedby="hint-phone error-phone" @error('phone') aria-invalid="true" @enderror>
                        <p id="hint-phone" class="mt-1.5 text-sm text-fortix-muted"><x-t :text="$f['phone_hint']" /></p>
                        @include('partials.live-session.error', ['field' => 'phone'])
                    </div>

                    <fieldset aria-describedby="error-business_type">
                        <legend class="field-label"><x-t :text="$f['business_type']" /></legend>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach (LiveSession::businessTypes() as $key => $label)
                                <label class="role-option">
                                    <input type="radio" name="business_type" value="{{ $key }}" required class="h-5 w-5 shrink-0 accent-fortix-emerald" @checked($selectedType === (string) $key)>
                                    <span class="min-w-0"><x-t :text="$label" /></span>
                                </label>
                            @endforeach
                        </div>
                        @include('partials.live-session.error', ['field' => 'business_type'])
                    </fieldset>

                    <fieldset>
                        <legend class="field-label"><x-t :text="$f['interest']" /></legend>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($f['interests'] as $key => $label)
                                <label class="role-option">
                                    <input type="radio" name="interest" value="{{ $key }}" class="h-5 w-5 shrink-0 accent-fortix-emerald" @checked($selectedInterest === (string) $key)>
                                    <span class="min-w-0"><x-t :text="$label" /></span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <details class="rounded-xl border border-white/10 px-4" @if ($openOptional) open @endif>
                        <summary class="flex min-h-12 cursor-pointer items-center font-semibold text-fortix-emerald"><x-t :text="$f['optional']" /></summary>
                        <div class="space-y-5 pb-5 pt-2">
                            <div>
                                <label for="ls-business" class="field-label"><x-t :text="$f['business_name']" /></label>
                                <input id="ls-business" name="business_name" value="{{ old('business_name') }}" maxlength="120" autocomplete="organization" class="form-input" aria-describedby="error-business_name" @error('business_name') aria-invalid="true" @enderror>
                                @include('partials.live-session.error', ['field' => 'business_name'])
                            </div>
                            <div>
                                <label for="ls-email" class="field-label"><x-t :text="$f['email']" /></label>
                                <input id="ls-email" type="email" name="email" value="{{ old('email') }}" maxlength="160" autocomplete="email" class="form-input" aria-describedby="error-email" @error('email') aria-invalid="true" @enderror>
                                @include('partials.live-session.error', ['field' => 'email'])
                            </div>
                            <div>
                                <label for="ls-telegram" class="field-label"><x-t :text="$f['telegram']" /></label>
                                <input id="ls-telegram" name="telegram" value="{{ old('telegram') }}" maxlength="60" autocomplete="off" autocapitalize="none" spellcheck="false" placeholder="@username" class="form-input" aria-describedby="error-telegram" @error('telegram') aria-invalid="true" @enderror>
                                @include('partials.live-session.error', ['field' => 'telegram'])
                            </div>
                            <div>
                                <label for="ls-goal" class="field-label"><x-t :text="$f['goal']" /></label>
                                <input id="ls-goal" name="learning_goal" value="{{ old('learning_goal') }}" maxlength="200" class="form-input" aria-describedby="error-learning_goal" @error('learning_goal') aria-invalid="true" @enderror>
                                @include('partials.live-session.error', ['field' => 'learning_goal'])
                            </div>
                        </div>
                    </details>

                    <div>
                        <label class="flex cursor-pointer items-start gap-3 text-[0.9375rem] text-white">
                            <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-6 w-6 shrink-0 accent-fortix-emerald" aria-describedby="error-consent" @checked(old('consent'))>
                            <span><x-t :text="$f['consent']" /></span>
                        </label>
                        @include('partials.live-session.error', ['field' => 'consent'])
                    </div>

                    <button type="submit" class="btn-primary w-full !py-4 !text-lg">
                        <span data-submit-idle><x-t :text="$f['submit']" /></span>
                        <span data-submit-busy hidden><x-t :text="$f['sending']" /></span>
                    </button>
                </form>
                <script type="application/json" id="live-session-errors">@json($s['errors'])</script>
            @endif
        </div>
    </div>
</section>

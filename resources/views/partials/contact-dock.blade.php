@php
    $telegramUrl = \App\Support\Contact::telegramUrl();
    $whatsappDigits = preg_replace('/\D+/', '', (string) config('training.whatsapp_phone'));
    $whatsappUrl = $whatsappDigits !== '' ? 'https://wa.me/'.$whatsappDigits : '';
@endphp

<div class="contact-dock fixed bottom-24 right-3 z-40 flex flex-col gap-2 md:bottom-6 md:right-5">
    @if ($whatsappUrl !== '')
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg" aria-label="WhatsApp">
            <i data-lucide="message-circle" class="h-5 w-5"></i>
        </a>
    @endif
    <a href="{{ $telegramUrl }}" target="_blank" rel="noopener" class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#229ED9] text-white shadow-lg" aria-label="Telegram">
        <i data-lucide="send" class="h-5 w-5"></i>
    </a>
</div>

<nav class="sticky-register fixed inset-x-0 bottom-0 z-[45] border-t border-white/10 bg-[#030508]/95 px-3 py-2 md:hidden" aria-label="Quick actions" data-sticky-register>
    <div class="mx-auto flex max-w-lg gap-2">
        @if (\App\Support\LiveSession::enabled())
            <a href="{{ route('home') }}#register" class="btn-primary min-h-12 flex-[2] !px-3"><span class="text-center leading-tight"><x-t :text="config('live_session.hero.register')" />
                @if (\App\Support\LiveSession::startsAt() && ! \App\Support\LiveSession::hasEnded())
                    <span class="block text-xs font-medium tabular-nums" data-countdown-mini hidden></span>
                @endif
            </span></a>
        @else
            <a href="{{ route('home') }}#contact" class="btn-primary min-h-12 flex-[2] !px-3"><x-t :text="['en' => 'Get in Touch', 'am' => 'ያግኙን']" /></a>
        @endif
        <a href="{{ $telegramUrl }}" target="_blank" rel="noopener" class="btn-secondary min-h-12 flex-1 !px-3"><x-t :text="['en' => 'Telegram', 'am' => 'ቴሌግራም']" /></a>
    </div>
</nav>

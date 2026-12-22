@php
    $telegramUrl = config('training.telegram_url') ?: ($settings['telegram'] ?? '');
    $whatsappDigits = preg_replace('/\D+/', '', (string) config('training.whatsapp_phone'));
    $whatsappUrl = $whatsappDigits !== '' ? 'https://wa.me/'.$whatsappDigits : '';
@endphp

<div class="contact-dock fixed bottom-24 right-3 z-40 flex flex-col gap-2 md:bottom-6 md:right-5">
    @if ($whatsappUrl !== '')
        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg" aria-label="WhatsApp">
            <i data-lucide="message-circle" class="h-5 w-5"></i>
        </a>
    @endif
    <a href="{{ $telegramUrl !== '' ? $telegramUrl : '#contact' }}" @if($telegramUrl !== '') target="_blank" rel="noopener" @endif class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#229ED9] text-white shadow-lg" aria-label="Telegram">
        <i data-lucide="send" class="h-5 w-5"></i>
    </a>
</div>

<nav class="fixed inset-x-0 bottom-0 z-[45] border-t border-white/10 bg-[#030508]/95 px-3 py-2 backdrop-blur-md md:hidden" aria-label="Quick actions">
    <div class="mx-auto flex max-w-lg gap-2">
        <a href="{{ route('home') }}#register" class="btn-primary min-h-11 flex-1 px-3 text-sm">Register</a>
        <a href="{{ $telegramUrl !== '' ? $telegramUrl : '#contact' }}" @if($telegramUrl !== '') target="_blank" rel="noopener" @endif class="btn-secondary min-h-11 flex-1 px-3 text-sm">Telegram</a>
    </div>
</nav>

@foreach (config('live_session.faq') as $faq)
    <details class="faq-item card group">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6">
            <span class="font-semibold text-fortix-text"><x-t :text="$faq['q']" /></span>
            <span class="faq-mark" aria-hidden="true"></span>
        </summary>
        <div class="border-t border-fortix-border px-5 pb-5 pt-4 leading-relaxed text-white/85 sm:px-6"><x-t :text="$faq['a']" /></div>
    </details>
@endforeach

<footer class="site-footer border-t border-fortix-border bg-[rgba(3,5,8,0.9)] backdrop-blur-xl text-white mt-20">
    <div class="container-fortix py-16 lg:py-20">
        @php
            $footerEmail = \App\Support\Contact::email();
            $footerPhone = \App\Support\Contact::phone();
            $footerTelegram = \App\Support\Contact::telegramUrl();
            $socials = array_merge(array_intersect_key($settings ?? [], array_flip(['facebook', 'twitter', 'linkedin', 'instagram'])), ['telegram' => $footerTelegram]);
        @endphp
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <img src="{{ asset('images/fortix-logo-dark.webp') }}" alt="Fortix Tech Solution" class="h-11 w-auto object-contain mb-5" width="142" height="40" loading="lazy">
                <p class="text-white/75 text-base leading-relaxed max-w-sm mb-6">
                    {{ $settings['description'] ?? 'Build your digital presence with technology designed for Ethiopia. From software products to marketing and training, we provide the foundation your business journey needs.' }}
                </p>
                <div class="flex gap-3">
                    @foreach(['facebook' => 'facebook', 'twitter' => 'twitter', 'linkedin' => 'linkedin', 'instagram' => 'instagram', 'telegram' => 'send'] as $key => $icon)
                        @if(!empty($socials[$key]))
                            <a href="{{ $socials[$key] }}" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-white/5 hover:bg-fortix-gold hover:text-fortix-forest hover:border-fortix-gold transition-all" aria-label="{{ $key }}">
                                <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <h4 class="text-sm font-semibold tracking-wide text-fortix-gold mb-4">Company</h4>
                <ul class="space-y-3">
                    @foreach($footerNav ?? $navigation ?? [] as $item)
                        <li>
                            <a href="{{ $item->href }}" class="text-sm text-white/70 hover:text-white transition-colors">{{ $item->label }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h4 class="text-sm font-semibold tracking-wide text-fortix-gold mb-4">Contact</h4>
                <ul class="space-y-3 text-sm text-white/70">
                    @if(!empty($settings['address'] ?? null))
                        <li class="flex gap-2"><i data-lucide="map-pin" class="w-4 h-4 shrink-0 mt-0.5 text-fortix-gold"></i>{{ $settings['address'] }}</li>
                    @endif
                    @if(!empty($settings['city'] ?? null))
                        <li class="pl-6">{{ $settings['city'] }}, {{ $settings['country'] ?? 'Ethiopia' }}</li>
                    @endif
                    <li class="flex gap-2"><i data-lucide="mail" class="w-4 h-4 shrink-0 mt-0.5 text-fortix-gold"></i><a href="mailto:{{ $footerEmail }}" class="break-all hover:text-white">{{ $footerEmail }}</a></li>
                    @if($footerPhone)
                        <li class="flex gap-2"><i data-lucide="phone" class="w-4 h-4 shrink-0 mt-0.5 text-fortix-gold"></i><a href="tel:{{ $footerPhone }}" class="hover:text-white">{{ $footerPhone }}</a></li>
                    @endif
                    @if(!empty($settings['office_hours'] ?? null))
                        <li class="flex gap-2"><i data-lucide="clock" class="w-4 h-4 shrink-0 mt-0.5 text-fortix-gold"></i>{{ $settings['office_hours'] }}</li>
                    @endif
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h4 class="text-sm font-semibold tracking-wide text-fortix-gold mb-4">Telegram</h4>
                <p class="text-sm text-white/70 mb-4"><x-t :text="['en' => 'Session reminders, links and learning tips are shared on our channel.', 'am' => 'የሴሽን ማስታወሻዎች፣ ሊንኮች እና የመማሪያ ምክሮች በቻናላችን ይጋራሉ።']" /></p>
                <a href="{{ $footerTelegram }}" target="_blank" rel="noopener" class="btn-secondary"><i data-lucide="send" class="h-4 w-4"></i><x-t :text="config('live_session.success.telegram')" /></a>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-3 border-t border-white/10 pt-8 sm:flex-row sm:items-center sm:justify-between text-sm text-white/50">
            <p>&copy; {{ date('Y') }} {{ $settings['company_name'] ?? 'Fortix Tech Solutions' }}. All rights reserved.</p>
            <div class="flex flex-wrap items-center gap-6">
                <button type="button" data-reduce-toggle aria-pressed="false" class="min-h-11 rounded-full border border-white/15 px-3 text-white/70 hover:text-white">Reduce motion</button>
                <a href="{{ route('news.index') }}" class="hover:text-white transition-colors">News</a>
                <a href="{{ route('careers.index') }}" class="hover:text-white transition-colors">Careers</a>
                <a href="{{ route('home') }}#contact" class="hover:text-white transition-colors">Contact</a>
            </div>
        </div>
    </div>
</footer>

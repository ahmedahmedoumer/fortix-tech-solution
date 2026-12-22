<footer class="site-footer border-t border-fortix-border bg-[rgba(3,5,8,0.9)] backdrop-blur-xl text-white mt-20">
    <div class="container-fortix py-16 lg:py-20">
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <img src="{{ asset('images/image.png') }}" alt="Fortix Tech Solution" class="h-11 w-auto object-contain mb-5 brightness-0 invert">
                <p class="text-white/75 text-base leading-relaxed max-w-sm mb-6">
                    {{ $settings['description'] ?? 'Build your digital presence with technology designed for Ethiopia. From software products to marketing and training, we provide the foundation your business journey needs.' }}
                </p>
                <div class="flex gap-3">
                    @foreach(['facebook' => 'facebook', 'twitter' => 'twitter', 'linkedin' => 'linkedin', 'instagram' => 'instagram', 'telegram' => 'send'] as $key => $icon)
                        @if(!empty($settings[$key] ?? null))
                            <a href="{{ $settings[$key] }}" target="_blank" rel="noopener" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-white/5 hover:bg-fortix-gold hover:text-fortix-forest hover:border-fortix-gold transition-all" aria-label="{{ $key }}">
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
                    @if(!empty($settings['email'] ?? null))
                        <li class="flex gap-2"><i data-lucide="mail" class="w-4 h-4 shrink-0 mt-0.5 text-fortix-gold"></i><a href="mailto:{{ $settings['email'] }}" class="hover:text-white">{{ $settings['email'] }}</a></li>
                    @endif
                    @php
                        $footerPhone = trim((string) ($settings['phone'] ?? ''));
                        $footerPhoneOk = $footerPhone !== '' && ! preg_match('/x/i', $footerPhone) && ! preg_match('/0{3,}\s*0{3,}/', $footerPhone);
                    @endphp
                    @if($footerPhoneOk)
                        <li class="flex gap-2"><i data-lucide="phone" class="w-4 h-4 shrink-0 mt-0.5 text-fortix-gold"></i><a href="tel:{{ $footerPhone }}" class="hover:text-white">{{ $footerPhone }}</a></li>
                    @endif
                    @if(!empty($settings['office_hours'] ?? null))
                        <li class="flex gap-2"><i data-lucide="clock" class="w-4 h-4 shrink-0 mt-0.5 text-fortix-gold"></i>{{ $settings['office_hours'] }}</li>
                    @endif
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h4 class="text-sm font-semibold tracking-wide text-fortix-gold mb-4">Newsletter</h4>
                <p class="text-sm text-white/70 mb-4">Stay informed with simple updates on software, digital growth, and product news from Fortix.</p>
                <form class="flex gap-2" onsubmit="event.preventDefault(); this.querySelector('input').value=''; this.querySelector('[data-msg]').classList.remove('hidden');">
                    <input type="email" required placeholder="Your email" class="flex-1 rounded-full border border-white/20 bg-white/10 px-4 py-2.5 text-sm text-white placeholder:text-white/40 outline-none focus:border-fortix-gold">
                    <button type="submit" class="rounded-full bg-fortix-gold px-4 py-2.5 text-sm font-semibold text-fortix-forest hover:brightness-110 transition">Join</button>
                </form>
                <p data-msg class="hidden mt-2 text-xs text-fortix-gold">Thanks — we'll be in touch.</p>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-3 border-t border-white/10 pt-8 sm:flex-row sm:items-center sm:justify-between text-sm text-white/50">
            <p>&copy; {{ date('Y') }} {{ $settings['company_name'] ?? 'Fortix Tech Solutions' }}. All rights reserved.</p>
            <div class="flex flex-wrap items-center gap-6">
                <button type="button" data-reduce-toggle aria-pressed="false" class="min-h-11 rounded-full border border-white/15 px-3 text-white/70 hover:text-white">Reduce motion</button>
                <a href="{{ route('news.index') }}" class="hover:text-white transition-colors">News</a>
                <a href="{{ route('careers.index') }}" class="hover:text-white transition-colors">Careers</a>
                <a href="#contact" class="hover:text-white transition-colors">Contact</a>
            </div>
        </div>
    </div>
</footer>

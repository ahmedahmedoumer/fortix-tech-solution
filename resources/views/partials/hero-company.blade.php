{{-- Shown when the live session is switched off in config/live_session.php. --}}
<section id="home" class="relative overflow-hidden pt-16 lg:pt-24 pb-20 lg:pb-28 section-white">
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="hero-orb absolute -top-24 -left-24 h-96 w-96 rounded-full bg-fortix-emerald/10 blur-3xl"></div>
        <div class="hero-orb absolute top-40 right-0 h-80 w-80 rounded-full bg-fortix-gold/15 blur-3xl" style="animation-delay:1s"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(31,110,67,0.06),_transparent_55%)]"></div>
    </div>

    <div class="container-fortix relative">
        <div class="grid items-center gap-14 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="reveal">
                    <span class="eyebrow mb-5">
                        <span class="h-1.5 w-1.5 rounded-full bg-fortix-gold"></span>
                        {{ $settings['tagline'] ?? 'Software and digital solutions designed for Ethiopia' }}
                    </span>
                </div>

                <h1 class="reveal heading mt-4 max-w-3xl !text-3xl md:!text-3xl lg:!text-5xl !leading-tight !font-bold" style="--i:1">
                    Build digital solutions that
                    <span class="gradient-text">move your business forward</span>
                </h1>

                <p class="reveal lead mt-6 max-w-xl" style="--i:2">
                    {{ $settings['hero_subtitle'] ?? 'Grow with software, products, and digital marketing designed for Ethiopia. From personal platforms to business systems, we provide the foundation your digital journey needs.' }}
                </p>

                <div class="reveal mt-9 flex flex-wrap gap-3" style="--i:3">
                    <a href="{{ $settings['hero_cta_link'] ?? '#contact' }}" class="btn-primary">
                        {{ $settings['hero_cta_text'] ?? 'Start your project' }}
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="#products" class="btn-secondary">Explore our products</a>
                </div>

                <div class="reveal mt-12 flex flex-wrap items-center gap-6 border-t border-fortix-border pt-8" style="--i:4">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-fortix-muted">Trusted by teams across Ethiopia</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['ZemenStock', 'SkillXPlus', 'Adewire', 'Addis General Service', 'Langan Berlin'] as $brand)
                            <span class="rounded-full border border-fortix-border bg-fortix-bg px-3 py-1 text-xs font-medium text-fortix-muted">{{ $brand }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="reveal-scale relative">
                    <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-fortix-forest/10 via-fortix-emerald/5 to-fortix-gold/20 blur-2xl"></div>
                    <div class="relative card overflow-hidden p-6 sm:p-8">
                        <div class="float absolute -right-6 -top-6 h-28 w-28 rounded-3xl bg-fortix-gold/20"></div>
                        <div class="float-delayed absolute -bottom-8 -left-4 h-24 w-24 rounded-full bg-fortix-emerald/15"></div>

                        <div class="relative space-y-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-fortix-forest text-white">
                                    <i data-lucide="cpu" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-fortix-text">Fortix product suite</p>
                                    <p class="text-xs text-fortix-muted">Software, SaaS, and digital growth</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                @foreach([
                                    ['label' => 'Clients', 'value' => $settings['clients_count'] ?? '100+'],
                                    ['label' => 'Students', 'value' => $settings['students_count'] ?? '1,000+'],
                                    ['label' => 'Products', 'value' => $settings['products_count'] ?? '5+'],
                                    ['label' => 'Experience', 'value' => $settings['years_experience'] ?? '5+'],
                                ] as $stat)
                                    <div class="rounded-2xl border border-fortix-border bg-fortix-bg p-4">
                                        <p class="stat-value text-2xl font-extrabold" data-counter="{{ $stat['value'] }}">0</p>
                                        <p class="mt-1 text-xs text-fortix-muted">{{ $stat['label'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="rounded-2xl border border-dashed border-fortix-emerald/30 bg-fortix-tint p-4">
                                <p class="text-sm text-fortix-muted">Build reliable products for retail, education, HR, hospitality, and enterprise teams. We support the industries that keep Ethiopia moving.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

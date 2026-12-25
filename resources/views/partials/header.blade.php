@php
    $megaServices = [
        ['name' => 'Software Development', 'line' => 'Web platforms and business systems.', 'icon' => 'code-2'],
        ['name' => 'Mobile Applications', 'line' => 'iOS and Android apps for daily use.', 'icon' => 'smartphone'],
        ['name' => 'Cloud Solutions', 'line' => 'Setup, migration, and reliable hosting.', 'icon' => 'cloud'],
        ['name' => 'AI Integration', 'line' => 'Practical AI inside the tools you use.', 'icon' => 'sparkles'],
        ['name' => 'Cyber Security', 'line' => 'Safer delivery as the product grows.', 'icon' => 'shield'],
        ['name' => 'ERP Systems', 'line' => 'Finance, inventory, HR, and reporting.', 'icon' => 'boxes'],
        ['name' => 'School Management', 'line' => 'Tools for schools and training centers.', 'icon' => 'graduation-cap'],
        ['name' => 'IT Consultancy', 'line' => 'A clear plan before you build.', 'icon' => 'compass'],
        ['name' => 'Digital Transformation', 'line' => 'From the current process to a digital one.', 'icon' => 'orbit'],
    ];
@endphp
<header id="site-header" class="site-header sticky top-0">
    <nav class="container-fortix relative" aria-label="Primary">
        <div class="header-bar flex items-center justify-between gap-4">
            <a href="{{ route('home') }}#home" class="relative z-10 flex shrink-0 items-center">
                <img
                    src="{{ !empty($settings['logo'] ?? null) ? asset('storage/' . $settings['logo']) : asset('images/fortix-logo-dark.webp') }}"
                    alt="{{ $settings['company_name'] ?? 'Fortix Tech Solution' }}"
                    class="header-logo h-10 w-auto object-contain lg:h-12"
                    width="160"
                    height="48"
                >
            </a>

            <div id="desktop-nav" class="relative hidden items-center gap-4 xl:flex">
                @foreach($navigation ?? [] as $item)
                    @if (str_contains(strtolower($item->label), 'service'))
                        <button type="button" class="nav-link" data-mega-open aria-expanded="false" aria-controls="services-mega">
                            {{ $item->label }}
                        </button>
                    @else
                        <a href="{{ $item->href }}"
                           @if($item->opens_new_tab) target="_blank" rel="noopener" @endif
                           class="nav-link" data-nav-link>
                            {{ $item->label }}
                        </a>
                    @endif
                @endforeach
                <span class="nav-indicator" data-nav-indicator hidden></span>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <div class="lang-switch" role="group" aria-label="Language">
                    <button type="button" data-set-lang="en" aria-pressed="true">EN</button>
                    <button type="button" data-set-lang="am" aria-pressed="false">አማ</button>
                </div>
                <button type="button" class="hidden min-h-11 items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 text-sm text-fortix-muted 2xl:inline-flex" data-open-palette>
                    <span>Search</span>
                    <kbd class="rounded border border-white/15 px-1.5 py-0.5 text-[10px]">Ctrl K</kbd>
                </button>
                <a href="{{ url(\App\Support\LiveSession::enabled() ? '/#register' : '/#contact') }}" class="btn-primary hidden whitespace-nowrap xl:inline-flex">
                    <x-t :text="\App\Support\LiveSession::enabled() ? config('live_session.hero.register') : ['en' => 'Get in Touch', 'am' => 'ያግኙን']" />
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
                <button id="mobile-menu-btn" type="button" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-full border border-white/15 bg-white/5 hover:bg-white/10 xl:hidden" aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5 text-white"></i>
                </button>
            </div>
        </div>

        <div id="services-mega" class="mega-panel card hidden p-4" data-mega hidden>
            <p class="px-2 pb-3 text-xs font-semibold uppercase tracking-[0.14em] text-fortix-muted">Services</p>
            <div class="grid gap-1 sm:grid-cols-2">
                @foreach ($megaServices as $service)
                    <a href="{{ route('home') }}#services" class="flex min-h-11 items-start gap-3 rounded-xl px-2 py-2 hover:bg-white/5">
                        <i data-lucide="{{ $service['icon'] }}" class="mt-0.5 h-4 w-4 shrink-0 text-fortix-emerald"></i>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-white">{{ $service['name'] }}</span>
                            <span class="block text-xs text-fortix-muted">{{ $service['line'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
</header>

<!DOCTYPE html>
<html lang="en" data-ui-lang="en" class="scroll-smooth dark-ready">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $settings['meta_title'] ?? 'Fortix Tech Solutions')</title>
    <meta name="description" content="@yield('description', $settings['meta_description'] ?? 'Software and technology solutions in Addis Ababa, Ethiopia')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="en" href="{{ url('/') }}?lang=en">
    <link rel="alternate" hreflang="am" href="{{ url('/') }}?lang=am">
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', $settings['meta_title'] ?? 'Fortix Tech Solutions')">
    <meta property="og:description" content="@yield('description', $settings['meta_description'] ?? 'Software and technology solutions in Addis Ababa, Ethiopia')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ trim($__env->yieldContent('og_image', asset('images/image.png'))) }}">
    <meta name="twitter:card" content="@yield('twitter_card', 'summary')">
    <meta name="twitter:title" content="@yield('title', $settings['meta_title'] ?? 'Fortix Tech Solutions')">
    <meta name="twitter:description" content="@yield('description', $settings['meta_description'] ?? 'Software and technology solutions in Addis Ababa, Ethiopia')">
    <meta name="twitter:image" content="{{ trim($__env->yieldContent('og_image', asset('images/image.png'))) }}">
    <link rel="icon" href="{{ asset('images/fortix-icon.png') }}" type="image/png">
    <script>
        try {
            var storedLang = new URLSearchParams(location.search).get('lang') || localStorage.getItem('fortix-lang');
            if (storedLang === 'am' || storedLang === 'en') document.documentElement.dataset.uiLang = storedLang;
            var reduce = localStorage.getItem('fortix-reduce') === '1' || matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduce) document.documentElement.dataset.reduce = '1';
            else document.documentElement.classList.add('js-motion');
            if (!reduce && innerWidth >= 768 && !sessionStorage.getItem('fortix-intro')) {
                document.documentElement.classList.add('show-intro');
                setTimeout(function () {
                    document.documentElement.classList.remove('show-intro');
                    try { sessionStorage.setItem('fortix-intro', '1'); } catch (err) {}
                }, 1100);
            }
        } catch (e) {}
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $orgPhone = \App\Support\Contact::phone();
        $org = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $settings['company_name'] ?? 'Fortix Tech Solutions',
            'url' => url('/'),
            'logo' => asset('images/image.png'),
            'email' => \App\Support\Contact::email(),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $settings['address'] ?? 'Megengna City Mall, 10th Floor',
                'addressLocality' => $settings['city'] ?? 'Addis Ababa',
                'addressCountry' => $settings['country'] ?? 'Ethiopia',
            ],
        ];
        if ($orgPhone) {
            $org['telephone'] = $orgPhone;
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</head>
<body class="site-body">
    <a class="skip-link" href="#content">Skip to content</a>
    <div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>
    <div class="fortix-intro" aria-hidden="true">
        <svg class="intro-mark" viewBox="0 0 80 80">
            <path d="M18 14 h28 M18 14 v52 M18 40 h22 M50 18 c14 4 16 28 0 36 c-8 4-16-2-16-12" />
        </svg>
    </div>
    <button type="button" class="to-top" data-to-top hidden aria-label="Back to top">
        <svg viewBox="0 0 36 36" class="h-full w-full" aria-hidden="true">
            <circle cx="18" cy="18" r="15" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="2"></circle>
            <circle cx="18" cy="18" r="15" fill="none" stroke="#2dd4a0" stroke-width="2" stroke-dasharray="100" stroke-dashoffset="100" transform="rotate(-90 18 18)"></circle>
        </svg>
    </button>
    <canvas id="tech-network-bg" class="tech-network-canvas" aria-hidden="true"></canvas>
    <div class="site-overlay" aria-hidden="true"></div>

    <div class="site-content">
        @if(isset($announcements) && $announcements->isNotEmpty())
            <div class="relative z-[70] bg-fortix-forest/95 text-white text-sm py-2.5 overflow-hidden border-b border-fortix-emerald/30">
                <div class="announcement-scroll whitespace-nowrap gap-16">
                    @foreach($announcements as $announcement)
                        <span class="inline-flex items-center gap-2 px-4">
                            <i data-lucide="megaphone" class="w-3.5 h-3.5 text-fortix-gold"></i>
                            @if($announcement->link)
                                <a href="{{ $announcement->link }}" class="hover:underline">{{ $announcement->title }}: {{ Str::limit(strip_tags($announcement->content), 120) }}</a>
                            @else
                                <strong class="text-fortix-gold">{{ $announcement->title }}:</strong> {{ Str::limit(strip_tags($announcement->content), 120) }}
                            @endif
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @include('partials.header')

        <main id="content">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    <div id="mobile-overlay" class="mobile-overlay"></div>
    <aside id="mobile-drawer" class="mobile-drawer p-6 flex flex-col">
        <div class="flex items-center justify-between mb-8">
            <img src="{{ asset('images/fortix-logo-dark.webp') }}" alt="Fortix" class="h-9 w-auto object-contain">
            <button id="mobile-menu-close" type="button" class="rounded-full p-2 hover:bg-white/10" aria-label="Close menu">
                <i data-lucide="x" class="w-5 h-5 text-white"></i>
            </button>
        </div>
        <nav class="flex flex-col gap-1">
            @foreach($navigation ?? [] as $item)
                <a href="{{ $item->href }}"
                   @if($item->opens_new_tab) target="_blank" rel="noopener" @endif
                   class="rounded-xl px-4 py-3 text-base font-medium text-white/90 hover:bg-white/10 hover:text-fortix-gold transition-colors">
                    {{ $item->label }}
                </a>
            @endforeach
        </nav>
        @if (\App\Support\LiveSession::enabled())
            <a href="{{ route('home') }}#register" class="btn-primary mt-auto"><x-t :text="config('live_session.hero.register')" /></a>
        @else
            <a href="{{ route('home') }}#contact" class="btn-primary mt-auto">Contact Us</a>
        @endif
    </aside>
    @include('partials.contact-dock')

    <dialog id="command-palette" class="command-palette" aria-label="Jump to a section">
        <input id="palette-input" type="search" class="form-input" placeholder="Jump to a section" autocomplete="off">
        <ul id="palette-list" class="mt-3 max-h-80 space-y-1 overflow-auto" role="listbox"></ul>
    </dialog>
</body>
</html>

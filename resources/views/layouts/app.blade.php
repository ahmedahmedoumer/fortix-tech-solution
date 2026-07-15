<!DOCTYPE html>
<html lang="en" class="scroll-smooth dark-ready">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $settings['meta_title'] ?? 'Fortix Tech Solutions')</title>
    <meta name="description" content="@yield('description', $settings['meta_description'] ?? 'Software and technology solutions in Addis Ababa, Ethiopia')">
    <link rel="icon" href="{{ asset('images/image.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site-body">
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

        <main>
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    <div id="mobile-overlay" class="mobile-overlay"></div>
    <aside id="mobile-drawer" class="mobile-drawer p-6 flex flex-col">
        <div class="flex items-center justify-between mb-8">
            <img src="{{ asset('images/image.png') }}" alt="Fortix" class="h-9 w-auto object-contain">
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
        <a href="#contact" class="btn-primary mt-auto">Contact Us</a>
    </aside>
</body>
</html>

<header id="site-header" class="site-header sticky top-0">
    <nav class="container-fortix">
        <div class="flex h-16 lg:h-[4.5rem] items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="relative z-10 flex shrink-0 items-center">
                <img
                    src="{{ !empty($settings['logo'] ?? null) ? asset('storage/' . $settings['logo']) : asset('images/image.png') }}"
                    alt="{{ $settings['company_name'] ?? 'Fortix Tech Solution' }}"
                    class="h-10 lg:h-12 w-auto object-contain"
                >
            </a>

            <div class="hidden md:flex items-center gap-8">
                @foreach($navigation ?? [] as $item)
                    <a href="{{ $item->href }}"
                       @if($item->opens_new_tab) target="_blank" rel="noopener" @endif
                       class="nav-link">
                        {{ $item->label }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ url('/#contact') }}" class="btn-primary hidden sm:inline-flex">
                    Get in Touch
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
                <button id="mobile-menu-btn" type="button" class="md:hidden rounded-full p-2.5 border border-white/15 bg-white/5 hover:bg-white/10" aria-label="Open menu">
                    <i data-lucide="menu" class="w-5 h-5 text-white"></i>
                </button>
            </div>
        </div>
    </nav>
</header>

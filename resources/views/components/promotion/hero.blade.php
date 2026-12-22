<div class="card overflow-hidden relative min-h-[280px] flex items-center bg-fortix-forest text-white" @if($promotion->background_color) style="background-color: {{ $promotion->background_color }}" @endif>
    @if($promotion->image)
        <img src="{{ asset('storage/' . $promotion->image) }}" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover opacity-30">
    @endif
    <div class="relative z-10 p-8 lg:p-14 max-w-2xl">
        <h3 class="text-3xl lg:text-4xl font-extrabold tracking-tight mb-4">{{ $promotion->title }}</h3>
        @if($promotion->description)
            <p class="text-white/80 text-lg mb-6">{{ $promotion->description }}</p>
        @endif
        @if($promotion->link)
            <a href="{{ $promotion->link }}" class="inline-flex items-center rounded-full bg-fortix-gold px-6 py-3 text-sm font-semibold text-fortix-forest hover:brightness-110 transition">
                {{ $promotion->button_text ?? 'Get Started' }}
            </a>
        @endif
    </div>
</div>

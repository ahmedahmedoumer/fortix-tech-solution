<div class="card overflow-hidden relative bg-gradient-to-r from-fortix-forest to-fortix-emerald text-white" @if($promotion->background_color) style="background: {{ $promotion->background_color }}" @endif>
    <div class="flex flex-col md:flex-row items-center gap-6 p-8 lg:p-10">
        @if($promotion->image)
            <img src="{{ asset('storage/' . $promotion->image) }}" alt="{{ $promotion->title }}" loading="lazy" class="w-full md:w-1/3 rounded-xl object-cover max-h-48 shadow-lg">
        @endif
        <div class="flex-1 text-center md:text-left">
            <h3 class="text-2xl font-extrabold tracking-tight mb-2">{{ $promotion->title }}</h3>
            @if($promotion->description)
                <p class="text-white/80 mb-5">{{ $promotion->description }}</p>
            @endif
            @if($promotion->link)
                <a href="{{ $promotion->link }}" class="inline-flex items-center rounded-full bg-fortix-gold px-5 py-2.5 text-sm font-semibold text-fortix-forest hover:brightness-110 transition">
                    {{ $promotion->button_text ?? 'Learn More' }}
                </a>
            @endif
        </div>
    </div>
</div>

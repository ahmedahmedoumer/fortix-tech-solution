<article class="card card-hover group reveal overflow-hidden {{ $class ?? '' }}" style="--i:{{ $index ?? 0 }}">
    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy" class="h-44 w-full object-cover transition duration-500 group-hover:scale-105">
    @else
        <div class="flex h-44 items-center justify-center bg-gradient-to-br from-fortix-forest/80 via-fortix-emerald/60 to-fortix-gold/40">
            <span class="font-display text-5xl font-bold text-white/25">{{ substr($product->name, 0, 1) }}</span>
        </div>
    @endif
    <div class="p-6">
        <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-fortix-gold">{{ $product->category }}</p>
                <h3 class="mt-1 text-lg font-bold text-white">{{ $product->name }}</h3>
            </div>
            @if(($product->product_type ?? 'fortix') === 'client')
                <span class="shrink-0 rounded-full border border-fortix-gold/40 bg-fortix-gold/10 px-2.5 py-1 text-xs font-semibold text-fortix-gold">Full client ownership</span>
            @elseif($product->stat_value)
                <span class="shrink-0 rounded-full bg-fortix-emerald/20 px-2.5 py-1 text-xs font-semibold text-emerald-300">{{ $product->stat_value }}</span>
            @endif
        </div>
        <p class="text-base leading-relaxed text-white/75">{{ $product->description }}</p>
        @if($product->url)
            <a href="{{ $product->url }}" target="_blank" rel="noopener" class="btn-ghost mt-5 px-0 text-emerald-300">
                Visit website
                <i data-lucide="external-link" class="w-4 h-4"></i>
            </a>
        @endif
    </div>
</article>

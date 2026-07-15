<div class="card card-hover p-6 max-w-sm">
    @if($promotion->image)
        <img src="{{ asset('storage/' . $promotion->image) }}" alt="{{ $promotion->title }}" loading="lazy" class="w-full h-32 object-cover rounded-xl mb-4">
    @endif
    <h3 class="text-lg font-bold text-fortix-text mb-2">{{ $promotion->title }}</h3>
    @if($promotion->description)
        <p class="text-fortix-muted text-sm mb-4">{{ $promotion->description }}</p>
    @endif
    @if($promotion->link)
        <a href="{{ $promotion->link }}" class="text-fortix-emerald text-sm font-semibold hover:text-emerald-300">{{ $promotion->button_text ?? 'Learn More' }} →</a>
    @endif
</div>

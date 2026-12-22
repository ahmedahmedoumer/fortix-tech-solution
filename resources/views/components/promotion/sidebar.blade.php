<div class="card p-5 border-l-4 border-fortix-emerald">
    <h3 class="font-semibold text-fortix-text mb-1">{{ $promotion->title }}</h3>
    @if($promotion->description)
        <p class="text-fortix-muted text-sm">{{ $promotion->description }}</p>
    @endif
    @if($promotion->link)
        <a href="{{ $promotion->link }}" class="text-fortix-emerald text-xs font-semibold mt-2 inline-block hover:text-emerald-300">{{ $promotion->button_text ?? 'Details' }} →</a>
    @endif
</div>

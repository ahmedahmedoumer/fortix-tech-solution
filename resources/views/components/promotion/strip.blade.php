<div class="rounded-2xl border border-fortix-emerald/20 bg-fortix-tint px-4 py-3 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-fortix-emerald/15 text-fortix-emerald">
            <i data-lucide="megaphone" class="w-4 h-4"></i>
        </span>
        <div class="min-w-0">
            <span class="font-semibold text-fortix-text text-sm">{{ $promotion->title }}</span>
            @if($promotion->description)
                <span class="text-fortix-muted text-sm ml-2 hidden sm:inline">— {{ Str::limit($promotion->description, 60) }}</span>
            @endif
        </div>
    </div>
    @if($promotion->link)
        <a href="{{ $promotion->link }}" class="text-fortix-emerald text-sm font-semibold hover:text-emerald-300 shrink-0">{{ $promotion->button_text ?? 'View' }} →</a>
    @endif
</div>

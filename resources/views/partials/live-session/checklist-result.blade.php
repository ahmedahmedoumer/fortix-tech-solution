@php $total = count($s['checklist']['items']); @endphp
<div class="h-2 overflow-hidden rounded-full bg-white/10" aria-hidden="true"><div class="checklist-bar" data-checklist-bar></div></div>
<p class="mt-3 font-display text-2xl font-bold text-white"><span data-checklist-count>0</span> / {{ $total }} <x-t :text="$s['checklist']['progress']" class="font-sans text-base font-normal text-fortix-muted" /></p>
<div class="mt-1 min-h-14 text-white/85" aria-live="polite">
    @foreach ($s['checklist']['results'] as $level => $result)
        <p data-checklist-result="{{ $level }}" @unless ($loop->first) hidden @endunless><x-t :text="$result" /></p>
    @endforeach
</div>
<a href="#register" class="btn-primary mt-4 w-full sm:w-auto"><x-t :text="$s['hero']['register']" /></a>

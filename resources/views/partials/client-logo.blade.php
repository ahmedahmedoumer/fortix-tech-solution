{{-- TODO: supply a compressed WebP at public/{{ $client['logo'] ?? 'images/clients/logo.webp' }} --}}
@php
    $hasLogo = ! empty($client['logo']) && is_file(public_path($client['logo']));
@endphp
@if (! empty($client['website']))
    <a href="{{ $client['website'] }}" target="_blank" rel="noopener" class="inline-flex max-w-full rounded-2xl transition hover:border-fortix-gold" aria-label="{{ $client['name'] }}">
@endif
@if ($hasLogo)
    <img
        src="{{ asset($client['logo']) }}"
        alt="{{ $client['name'] }}"
        width="160"
        height="64"
        class="h-14 w-auto max-w-full rounded-lg object-contain {{ ($client['screenshot_bg'] ?? '') === 'white' ? 'bg-white p-1' : '' }}"
        loading="lazy"
        decoding="async"
    >
@else
    <span class="inline-flex min-h-14 max-w-full items-center justify-center break-words rounded-2xl border border-fortix-gold/40 bg-[#0c121c] px-4 py-2 text-center text-sm font-semibold leading-snug text-white">
        {{ $client['name'] }}
    </span>
@endif
@if (! empty($client['website']))
    </a>
@endif

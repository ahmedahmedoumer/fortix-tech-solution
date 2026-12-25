{{-- One text in both languages. The EN/አማ switch shows one of the two. No Amharic yet: English is shown. --}}
@props(['text'])
@php
    $en = $text['en'] ?? '';
    $am = $text['am'] ?? null;
@endphp
<span data-lang="en" lang="en" {{ $attributes }}>{{ $en }}</span><span data-lang="am" lang="{{ $am ? 'am' : 'en' }}" {{ $attributes->merge(['class' => 'am']) }}>{{ $am ?: $en }}</span>

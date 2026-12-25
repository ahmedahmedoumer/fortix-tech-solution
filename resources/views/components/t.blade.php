{{-- One text in both languages. The EN/አማ switch shows one of the two. --}}
@props(['text'])
<span data-lang="en" lang="en" {{ $attributes }}>{{ $text['en'] }}</span><span data-lang="am" lang="am" {{ $attributes->merge(['class' => 'am']) }}>{{ $text['am'] }}</span>

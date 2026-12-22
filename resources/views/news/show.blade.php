@extends('layouts.app')

@section('title', $newsItem->title . ' - ' . ($settings['company_name'] ?? 'Fortix'))

@section('content')
<article class="section section-white pt-16 lg:pt-20">
    <div class="container-fortix max-w-3xl">
        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-fortix-emerald hover:text-emerald-300">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to News
        </a>
        <time class="mt-6 block text-sm font-medium text-fortix-emerald">{{ $newsItem->published_at?->format('F d, Y') }}</time>
        <h1 class="heading mt-3 !text-3xl sm:!text-4xl lg:!text-5xl">{{ $newsItem->title }}</h1>
        @if($newsItem->image)
            <img src="{{ asset('storage/' . $newsItem->image) }}" alt="{{ $newsItem->title }}" loading="lazy" class="mt-8 w-full rounded-2xl border border-fortix-border shadow-sm">
        @endif
        <div class="prose-fortix mt-10">{!! $newsItem->content !!}</div>
    </div>

    @if($related->isNotEmpty())
        <div class="container-fortix mt-20">
            <h2 class="text-2xl font-extrabold tracking-tight text-fortix-text mb-6">Related News</h2>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach($related as $item)
                    <a href="{{ route('news.show', $item->slug) }}" class="card card-hover p-5">
                        <time class="text-xs text-fortix-emerald">{{ $item->published_at?->format('M d, Y') }}</time>
                        <h3 class="mt-2 font-semibold text-fortix-text">{{ $item->title }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection

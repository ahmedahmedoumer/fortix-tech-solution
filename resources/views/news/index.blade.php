@extends('layouts.app')

@section('title', 'News - ' . ($settings['company_name'] ?? 'Fortix Tech Solutions'))

@section('content')
<section class="section section-white pt-16 lg:pt-20">
    <div class="container-fortix">
        <div class="reveal max-w-2xl">
            <span class="eyebrow">Insights</span>
            <h1 class="heading mt-4">Stay updated with our latest news</h1>
            <p class="lead mt-4">Follow announcements and stories from Fortix Tech Solutions. We share updates that help you stay connected to our work across Ethiopia.</p>
        </div>

        @if($newsItems->isEmpty())
            <p class="mt-12 text-fortix-muted">No news articles published yet.</p>
        @else
            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3 stagger">
                @foreach($newsItems as $i => $item)
                    <a href="{{ route('news.show', $item->slug) }}" class="card card-hover group reveal overflow-hidden" style="--i:{{ $i % 6 }}">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy" class="h-48 w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="h-40 bg-gradient-to-br from-fortix-forest to-fortix-emerald"></div>
                        @endif
                        <div class="p-6">
                            <time class="text-xs font-medium text-fortix-emerald">{{ $item->published_at?->format('M d, Y') }}</time>
                            <h2 class="mt-2 text-lg font-bold text-fortix-text group-hover:text-fortix-emerald transition-colors">{{ $item->title }}</h2>
                            <p class="mt-2 text-sm text-fortix-muted">{{ Str::limit($item->excerpt ?? strip_tags($item->content), 120) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-10">{{ $newsItems->links() }}</div>
        @endif
    </div>
</section>
@endsection

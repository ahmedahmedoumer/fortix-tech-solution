@extends('layouts.app')

@section('title', 'Careers - ' . ($settings['company_name'] ?? 'Fortix Tech Solutions'))

@section('content')
<section class="section section-white pt-16 lg:pt-20">
    <div class="container-fortix max-w-4xl">
        <div class="text-center reveal">
            <span class="eyebrow">Careers</span>
            <h1 class="heading mt-4">Build your career with Fortix</h1>
            <p class="lead mx-auto mt-4 max-w-xl">Join a team creating technology for Ethiopia. From engineering to marketing, we welcome people ready to grow with us and support businesses across the country.</p>
        </div>

        @if($jobs->isEmpty())
            <div class="card mt-12 p-12 text-center">
                <p class="text-fortix-muted">No open positions at the moment. Check back soon!</p>
            </div>
        @else
            <div class="mt-14 space-y-5">
                @foreach($jobs as $i => $job)
                    <article class="card reveal overflow-hidden" style="--i:{{ $i }}">
                        <div class="p-6 sm:p-8">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h2 class="text-xl font-bold tracking-tight text-fortix-text">{{ $job->title }}</h2>
                                    <div class="mt-3 flex flex-wrap gap-2 text-sm text-fortix-muted">
                                        @if($job->department)<span class="rounded-full bg-fortix-emerald/10 px-3 py-1 text-emerald-300 font-medium">{{ $job->department }}</span>@endif
                                        @if($job->location)<span class="rounded-full border border-fortix-border px-3 py-1">{{ $job->location }}</span>@endif
                                        <span class="rounded-full border border-fortix-border px-3 py-1">{{ ucfirst(str_replace('-', ' ', $job->employment_type)) }}</span>
                                        @if($job->deadline)<span class="rounded-full border border-fortix-gold/40 bg-fortix-gold/10 px-3 py-1 text-fortix-gold">Deadline: {{ $job->deadline->format('M d, Y') }}</span>@endif
                                    </div>
                                </div>
                                @if($job->apply_email)
                                    <a href="mailto:{{ $job->apply_email }}?subject=Application: {{ urlencode($job->title) }}" class="btn-primary shrink-0">Apply Now</a>
                                @elseif($job->apply_link)
                                    <a href="{{ $job->apply_link }}" target="_blank" class="btn-primary shrink-0">Apply Now</a>
                                @endif
                            </div>
                            <div class="prose-fortix mt-6 border-t border-fortix-border pt-6 text-sm">{!! $job->description !!}</div>
                            @if($job->requirements)
                                <div class="mt-6 border-t border-fortix-border pt-6">
                                    <h3 class="font-semibold text-fortix-text mb-3">Requirements</h3>
                                    <div class="prose-fortix text-sm">{!! $job->requirements !!}</div>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection

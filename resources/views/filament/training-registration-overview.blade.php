<x-filament-widgets::widget>
    <div class="grid gap-4 md:grid-cols-2">
        <section class="rounded-xl border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-gray-900">
            <h3 class="text-sm font-semibold">Registrations by business type</h3>
            <p class="mt-1 text-xs text-gray-500">{{ $total }} total</p>
            <ul class="mt-3 space-y-1 text-sm">
                @forelse ($byType as $type => $count)
                    <li class="flex justify-between gap-3">
                        <span>{{ $type }}</span>
                        <span>{{ $count }}</span>
                    </li>
                @empty
                    <li>No registrations yet.</li>
                @endforelse
            </ul>
        </section>
        <section class="rounded-xl border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-gray-900">
            <h3 class="text-sm font-semibold">Registrations by session</h3>
            <ul class="mt-3 space-y-1 text-sm">
                @foreach ($bySession as $title => $count)
                    <li class="flex justify-between gap-3">
                        <span class="min-w-0 break-words">{{ $title }}</span>
                        <span>{{ $count }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-filament-widgets::widget>

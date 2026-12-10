{{-- Another free tool: the other converter, for a reader who came for the
     opposite direction, or the vCard viewer. Takes `related` (title, body,
     link from lang/), `route` (the other tool's route key), `container`, and
     `id` when the page has two of them. --}}
@php
    $relatedId = $id ?? 'tool-related';
@endphp
<section aria-labelledby="{{ $relatedId }}" class="pb-section-sm lg:pb-section">
    <div class="{{ $container }}">
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-border bg-surface px-6 py-5">
            <div>
                <h2 id="{{ $relatedId }}" class="text-[15px] font-semibold tracking-[-0.01em] text-text">{{ $related['title'] }}</h2>
                <p class="mt-0.5 text-body text-text-secondary">{{ $related['body'] }}</p>
            </div>
            <a href="{{ $page->route($route) }}" class="mn-btn mn-btn-secondary no-underline hover:no-underline">{{ $related['link'] }}@include('_partials.icon', ['name' => 'arrow-right', 'size' => 15])</a>
        </div>
    </div>
</section>

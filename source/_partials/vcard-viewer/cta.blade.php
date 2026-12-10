@php
    $cta = $copy['cta'];
@endphp

{{-- The one invitation on the page, after the tool has done its work. --}}
<section aria-labelledby="viewer-cta" class="pb-section-sm lg:pb-section">
    <div class="{{ $container }}">
        <div class="flex flex-wrap items-center justify-between gap-6 rounded-lg border border-border bg-surface px-6 py-7 md:px-8">
            <div class="min-w-0 max-w-[560px] flex-[1_1_360px]">
                <h2 id="viewer-cta" class="text-heading font-semibold text-balance">{{ $cta['title'] }}</h2>
                <p class="mt-2 text-body text-text-secondary text-pretty">{{ $cta['body'] }}</p>
            </div>
            <a href="{{ $page->route('home') }}" class="mn-btn mn-btn-primary no-underline hover:no-underline">{{ $cta['link'] }}@include('_partials.icon', ['name' => 'arrow-right', 'size' => 15])</a>
        </div>
    </div>
</section>

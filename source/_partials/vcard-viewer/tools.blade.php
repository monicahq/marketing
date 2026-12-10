@php
    $tools = $copy['tools'];
@endphp

{{-- The two converters. Nothing is handed from one tool to the other, so the
     reader chooses the file again there (research.md R10). --}}
<section aria-labelledby="viewer-tools" class="pb-section-sm lg:pb-section">
    <div class="{{ $container }}">
        <p class="{{ $eyebrow }} mb-3">{{ $tools['eyebrow'] }}</p>
        <h2 id="viewer-tools" class="{{ $sectionTitle }} max-w-[640px]">{{ $tools['title'] }}</h2>
        <p class="mt-3 max-w-[640px] {{ $paragraph }}">{{ $tools['body'] }}</p>
        <ul class="mt-8 grid list-none gap-4 p-0 md:grid-cols-2">
            @foreach ($tools['items'] as $route => $tool)
                <li>
                    <a href="{{ $page->route($route) }}" class="flex h-full items-start gap-4 rounded-lg border border-border bg-canvas p-5 text-text no-underline shadow-panel hover:border-border-strong hover:no-underline">
                        <span aria-hidden="true" class="grid size-9 flex-none place-items-center rounded-md border border-border bg-surface text-text-soft">@include('_partials.icon', ['name' => 'layers', 'size' => 16])</span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-lede-sm font-semibold tracking-[-0.01em]">{{ $tool['title'] }}</span>
                            <span class="mt-1 block text-body text-text-secondary text-pretty">{{ $tool['body'] }}</span>
                        </span>
                        <span aria-hidden="true" class="flex flex-none self-center text-text-muted">@include('_partials.icon', ['name' => 'chevron-right', 'size' => 16])</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>

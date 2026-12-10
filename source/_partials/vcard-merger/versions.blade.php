@php
    $versions = $copy['versions'];
@endphp

<section aria-labelledby="merger-versions" class="py-section-sm lg:py-section">
    <div class="{{ $container }}">
        <p class="{{ $eyebrow }} mb-3">{{ $versions['eyebrow'] }}</p>
        <h2 id="merger-versions" class="{{ $sectionTitle }} max-w-[640px]">{{ $versions['title'] }}</h2>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach (['preserve', 'convert'] as $key)
                <div class="rounded-lg border border-border bg-canvas p-5 shadow-panel">
                    <div aria-hidden="true" class="mb-4 grid size-9 place-items-center rounded-md border border-border bg-surface text-text-soft">@include('_partials.icon', ['name' => $key === 'preserve' ? 'layers' : 'file', 'size' => 16])</div>
                    <h3 class="text-lede-sm font-semibold tracking-[-0.01em]">{{ $versions[$key]['title'] }}</h3>
                    <p class="mt-1.5 text-body text-text-secondary text-pretty">{{ $versions[$key]['body'] }}</p>
                </div>
            @endforeach
            <div class="rounded-lg border border-border bg-surface p-5">
                <h3 class="text-lede-sm font-semibold tracking-[-0.01em]">{{ $versions['list'] }}</h3>
                <ul class="mt-3 flex list-none flex-col gap-2.5 p-0 text-body text-text-secondary">
                    @foreach ($versions['items'] as $item)
                        <li class="flex items-center gap-2.5"><span class="rounded-xs border border-border bg-canvas px-1.5 py-0.5 font-mono text-xs text-text">{{ $item['version'] }}</span>{{ $item['label'] }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

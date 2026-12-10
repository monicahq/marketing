@php
    $privacy = $copy['privacy'];
@endphp

<section aria-labelledby="merger-privacy" class="border-t border-border py-section-sm lg:py-section">
    <div class="{{ $container }} grid gap-12 md:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)]">
        <div>
            <div aria-hidden="true" class="mb-5 grid size-11 place-items-center rounded-lg bg-identity-1/14 text-identity-1">@include('_partials.icon', ['name' => 'lock', 'size' => 20])</div>
            <h2 id="merger-privacy" class="{{ $sectionTitle }}">{{ $privacy['title'] }}</h2>
            <p class="{{ $paragraph }} mt-4">{{ $privacy['body'] }}</p>
        </div>
        <dl class="flex flex-col border-t border-border">
            @foreach ($privacy['items'] as $item)
                <div class="border-b border-border py-5">
                    <dt class="text-lede-sm font-semibold tracking-[-0.01em]">{{ $item['title'] }}</dt>
                    <dd class="mt-1.5 text-body text-text-secondary text-pretty">{{ $item['body'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

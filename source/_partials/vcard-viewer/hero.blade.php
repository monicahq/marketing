@php
    $hero = $copy['hero'];
@endphp

{{-- The design keeps a place beside the headline for a panda browsing an
     address book. It is not drawn yet, so the place is reserved and left
     empty (FR-015): when the pictures arrive, they go here as a day and a
     night `<img>`, like the other tools' pandas. --}}
<section class="flex flex-wrap items-end justify-between gap-8 pt-10 pb-9">
    <div class="min-w-0 max-w-[640px] flex-[1_1_520px]">
        <p class="{{ $eyebrow }} mb-3.5">{{ $hero['eyebrow'] }}</p>
        <h1 class="text-[clamp(32px,5vw,46px)] leading-[1.08] font-semibold tracking-[-0.035em] text-balance">{{ $hero['title'] }}</h1>
        <p class="mt-4.5 max-w-[520px] text-[17px] leading-[1.55] text-text-secondary text-pretty">{{ $hero['lede'] }}</p>
        <ul class="mt-6 flex flex-wrap gap-x-5.5 gap-y-2.5 text-[13px] text-text-soft">
            @foreach ($hero['chips'] as $chip)
                <li class="flex items-center gap-1.75">@include('_partials.icon', ['name' => $chip['icon'], 'size' => 15]){{ $chip['label'] }}</li>
            @endforeach
        </ul>
    </div>

    <div aria-hidden="true" class="hidden h-35 w-45 flex-none md:block" data-illustration-slot="panda-viewer"></div>
</section>

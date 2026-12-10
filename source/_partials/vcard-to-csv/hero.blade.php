@php
    $hero = $copy['hero'];
@endphp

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

    {{-- Two pandas turning contact cards into a spreadsheet, by day and by
         night: decorative, because the headline says it. Its box is the size
         the design reserved, so nothing moves while it loads. The day one is
         eager since it sits in the first screenful; the night one is lazy, so
         a reader in light mode never fetches it. --}}
    <div class="h-44 w-55 max-w-full flex-none">
        @foreach (['day' => 'dark:hidden', 'night' => 'hidden dark:block'] as $time => $visibility)
            @php
                $picture = "/assets/images/vcard-to-csv/pandas-{$time}.webp";
                $size = $page->imageSize($picture);
            @endphp
            <img
                src="{{ $picture }}"
                srcset="{{ $picture }} 1x, {{ str_replace('.webp', '@2x.webp', $picture) }} 2x"
                alt=""
                width="{{ $size['width'] }}"
                height="{{ $size['height'] }}"
                decoding="async"
                @if ($time === 'night') loading="lazy" @endif
                class="{{ $visibility }} h-full w-full object-contain"
            >
        @endforeach
    </div>
</section>

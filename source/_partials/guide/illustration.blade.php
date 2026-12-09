{{--
    The guide's illustration, beside its headline: a 5:4 panel, as the Guide
    Article design draws it.

    One pair of pandas for every guide, by the owner's decision: the two at
    their garden desk by day, and the two at the signpost by night, each a
    cut-out on a transparent background, so the panel draws no border or
    ground of its own and the picture sits centred in it. Two <img>, one
    `dark:hidden` and one `hidden dark:block`, as every picture of the family
    does. Decorative, because the headline beside it says what the guide is.
    The day one is eager since it sits in the first screenful; the night one
    is lazy, so a reader in light mode never fetches it.
--}}
@php
    $guidePandaDay = '/assets/images/guides/panda-day.webp';
    $guidePandaNight = '/assets/images/guides/panda-night.webp';
    $guidePandaDaySize = $page->imageSize($guidePandaDay);
    $guidePandaNightSize = $page->imageSize($guidePandaNight);
@endphp
<div aria-hidden="true" class="flex aspect-[5/4] max-w-[460px] flex-[1_1_360px] items-center justify-center max-md:hidden">
    <img
        src="{{ $guidePandaDay }}"
        srcset="{{ $guidePandaDay }} 1x, {{ str_replace('.webp', '@2x.webp', $guidePandaDay) }} 2x"
        alt=""
        width="{{ $guidePandaDaySize['width'] }}"
        height="{{ $guidePandaDaySize['height'] }}"
        decoding="async"
        class="block h-auto max-h-full w-full object-contain dark:hidden"
    >
    <img
        src="{{ $guidePandaNight }}"
        srcset="{{ $guidePandaNight }} 1x, {{ str_replace('.webp', '@2x.webp', $guidePandaNight) }} 2x"
        alt=""
        width="{{ $guidePandaNightSize['width'] }}"
        height="{{ $guidePandaNightSize['height'] }}"
        loading="lazy"
        decoding="async"
        class="hidden h-auto max-h-full w-full object-contain dark:block"
    >
</div>

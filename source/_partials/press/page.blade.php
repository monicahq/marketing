{{--
    The press page: what others have published about Monica, from the catalogue
    in source/_press/ (see `press` in config.php).

    The whole list is in the page, so it reads without JavaScript. The search
    and the filters only hide rows: source/_assets/js/tools/press/.
--}}
@php
    $catalogue = $page->press();
    $link = 'text-text underline decoration-border-strong underline-offset-[3px] transition-colors duration-150 ease-standard hover:decoration-text';
    $heading = 'scroll-mt-6 text-heading font-semibold text-balance text-text focus:outline-none';
@endphp

<section class="px-4 pt-14 md:px-8 md:pt-18">
    <div class="mx-auto grid w-full max-w-page items-end gap-x-10 gap-y-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
        <div class="lg:pb-10">
            <h1 class="text-display-sm font-semibold text-balance text-text md:text-display-lg">{{ $page->t('press.title') }}</h1>
            <p class="mt-5 max-w-[46ch] text-lede-md text-text-secondary text-pretty">{{ $page->t('press.lede') }}</p>
            {{-- Not Turbo visits: it would fetch the page again and drop the focus. --}}
            <p class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-copy" data-turbo="false">
                <a href="#mentions" class="{{ $link }}">{{ $page->t('press.all') }}</a>
                <a href="#kit" class="{{ $link }}">{{ $page->t('press.kit.title') }}</a>
            </p>
        </div>

        {{-- The team page's globe, by day and by night. Both lazy, so only the
             one on screen is downloaded. --}}
        <div aria-hidden="true">
            @foreach (['day' => 'block dark:hidden', 'night' => 'hidden dark:block'] as $time => $shown)
                @php $size = $page->imageSize("/assets/images/team/earth-{$time}.webp"); @endphp
                <img src="/assets/images/team/earth-{{ $time }}.webp" alt="" width="{{ $size['width'] }}" height="{{ $size['height'] }}" loading="lazy" decoding="async" class="{{ $shown }} h-auto w-full">
            @endforeach
        </div>
    </div>

    <dl class="mx-auto flex w-full max-w-page flex-wrap border-y border-border max-md:grid max-md:grid-cols-2">
        @foreach ($catalogue->figures() as $name => $count)
            <div class="flex flex-1 flex-wrap items-baseline gap-x-2 border-border-subtle py-4 max-md:odd:pr-4 max-md:even:border-l max-md:even:pl-4 max-md:[&:nth-child(n+3)]:border-t md:px-6 md:first:pl-0 md:[&:not(:first-child)]:border-l">
                <dt class="text-body text-text-secondary">{{ $page->t("press.figures.{$name}") }}</dt>
                <dd class="order-first text-heading font-semibold tabular-nums">{{ $count }}</dd>
            </div>
        @endforeach
    </dl>
</section>

@include('_partials.press.selection')

<section data-press class="px-4 pt-section-sm md:px-8" aria-labelledby="mentions">
    <div class="mx-auto w-full max-w-page">
        <h2 id="mentions" tabindex="-1" class="{{ $heading }}">{{ $page->t('press.all') }}</h2>

        @include('_partials.press.filters')

        @foreach ($catalogue->byCategory() as $category => $mentions)
            <section data-category-group class="mt-10">
                <h3 class="flex items-baseline gap-2 border-b border-border pb-3 text-title font-semibold text-text">{{ $page->t("press.categories.{$category}") }} <span data-group-count class="text-small font-normal text-text-muted tabular-nums">{{ count($mentions) }}</span></h3>
                <ul>
                    @foreach ($mentions as $mention)
                        @include('_partials.press.row')
                    @endforeach
                </ul>
            </section>
        @endforeach

        <div data-empty data-md-skip hidden class="mt-4 rounded-lg border border-border bg-surface-subtle px-6 py-14 text-center">
            <p class="text-title font-semibold text-text">{{ $page->t('press.emptyTitle') }}</p>
            <p class="mx-auto mt-2 max-w-[44ch] text-body text-text-secondary">{{ $page->t('press.emptyBody') }}</p>
            <button type="button" data-clear class="mn-btn mn-btn-secondary mn-btn-small mt-5">{{ $page->t('press.clear') }}</button>
        </div>
    </div>
</section>

@include('_partials.press.contribute')
@include('_partials.press.kit')

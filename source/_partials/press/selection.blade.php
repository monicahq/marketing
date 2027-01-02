{{--
    The mentions the team puts forward, in the order of
    source/_press/selections.json. They stay in the list below as well.
--}}
<section class="px-4 pt-16 md:px-8" aria-labelledby="selected">
    <div class="mx-auto w-full max-w-page">
        <h2 id="selected" class="{{ $heading }}">{{ $page->t('press.selected') }}</h2>
        <ul class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($catalogue->selection('press') as $mention)
                @php
                    $translated = $catalogue->translation($mention['id'], $page->lang());
                    $facts = array_filter([
                        $mention['year'],
                        isset($mention['language']) ? $page->t("press.languages.{$mention['language']}") : null,
                        $page->t("press.types.{$mention['category']}"),
                    ]);
                @endphp
                {{-- The whole card follows the title's link, stretched over it. --}}
                <li class="relative flex flex-col rounded-lg border border-border bg-canvas p-5 shadow-panel transition-colors duration-150 ease-standard hover:border-border-strong">
                    <span class="text-copy font-semibold text-text">{{ $mention['source'] }}</span>
                    <a href="{{ $mention['url'] }}" @isset($mention['language']) lang="{{ $mention['language'] }}" hreflang="{{ $mention['language'] }}" @endisset @if ($mention['rel']) rel="{{ $mention['rel'] }}" @endif class="mt-3 text-title font-medium text-pretty text-text underline decoration-border-strong underline-offset-[3px] after:absolute after:inset-0 after:rounded-lg hover:decoration-text">{{ $mention['title'] }}</a>
                    <p @if ($translated === null && $page->lang() !== 'en') lang="en" @endif class="mt-2 text-body text-text-secondary text-pretty">{{ $translated ?? $mention['description'] }}</p>
                    <p class="mt-auto pt-4 text-small text-text-muted">{{ implode(' · ', $facts) }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

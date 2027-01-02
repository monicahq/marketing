{{--
    One mention in the list. Takes `$mention`, from the catalogue, and `$link`,
    the classes of a text link.

    A field nobody could verify is left out, never filled with "unknown". The
    title keeps its own language, and a description not translated yet is the
    English one, each marked as such for a screen reader. What the search reads
    carries `data-search`; the tags are not drawn, so they travel in `data-tags`.
    `content-visibility` spares a phone the layout of the rows off screen, which
    is what keeps the search quick once the list is long.
--}}
@php
    $translated = $page->press()->translation($mention['id'], $page->lang());
    $foreign = $translated === null && $page->lang() !== 'en';
    $rel = $mention['rel'];
    $country = $mention['country'];
    $names = array_diff($mention['authors'] ?? [], [$mention['source']]);

    $when = $mention['year'];
    if (isset($mention['published_at'])) {
        [$year, $month, $day] = explode('-', $mention['published_at']);
        $when = $page->t('blog.shortDateYear', [':day' => (int) $day, ':month' => $page->t('blog.monthsShort')[$month - 1], ':year' => $year]);
    }

    $labels = array_filter([
        isset($mention['relation']) ? $page->t("press.relations.{$mention['relation']}") : null,
        in_array($mention['access'] ?? null, ['paywalled', 'restricted'], true) ? $page->t("press.access.{$mention['access']}") : null,
    ]);
@endphp
<li
    id="{{ $mention['id'] }}"
    data-row
    data-category="{{ $mention['category'] }}"
    data-language="{{ $mention['language'] ?? '' }}"
    data-country="{{ $country }}"
    data-year="{{ $mention['year'] }}"
    data-version="{{ $mention['monica_version'] ?? '' }}"
    data-tags="{{ implode(' ', $mention['tags'] ?? []) }}"
    class="grid [contain-intrinsic-size:auto_7rem] [content-visibility:auto] gap-x-8 gap-y-1 border-b border-border-subtle py-4 md:grid-cols-[minmax(0,1fr)_7rem]"
>
    <div class="min-w-0">
        <a data-search href="{{ $mention['url'] }}" @isset($mention['language']) lang="{{ $mention['language'] }}" hreflang="{{ $mention['language'] }}" @endisset @if ($rel) rel="{{ $rel }}" @endif class="text-copy font-medium text-pretty wrap-anywhere {{ $link }}">{{ $mention['title'] }}</a>
        <p data-search @if ($foreign) lang="en" @endif class="mt-1 text-body text-text-secondary text-pretty">{{ $translated ?? $mention['description'] }}</p>
        <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-small text-text-muted">
            <span data-search><span class="font-medium text-text-soft">{{ $mention['source'] }}</span>{{ $names ? ', ' . implode(', ', $names) : '' }}</span>
            @isset($mention['language'])
                <span aria-hidden="true">·</span> <span>{{ $page->t("press.languages.{$mention['language']}") }}</span>
            @endisset
            @if ($country)
                <span aria-hidden="true">·</span> <span class="inline-flex items-center gap-1.5">@include('_partials.flag', ['flagLocale' => $country, 'edge' => 'outline-1 -outline-offset-1 outline-text/20']){{ $page->t("press.countries.{$country}") }}</span>
            @endif
            @isset($mention['monica_version'])
                <span class="mn-badge mn-badge-info">Monica {{ $mention['monica_version'] }}</span>
            @endisset
            @foreach ($labels as $label)
                <span class="mn-badge mn-badge-neutral">{{ $label }}</span>
            @endforeach
            @foreach ($mention['alternate_urls'] ?? [] as $other)
                @php
                    $kind = $page->t("press.kinds.{$other['kind']}");
                    $differs = isset($other['language']) && $other['language'] !== ($mention['language'] ?? null);
                @endphp
                <span aria-hidden="true">·</span> <a href="{{ $other['url'] }}" @isset($other['language']) hreflang="{{ $other['language'] }}" @endisset @if ($rel) rel="{{ $rel }}" @endif class="text-text-muted underline decoration-border-strong underline-offset-[3px] transition-colors duration-150 ease-standard hover:text-text">{{ $differs ? $page->t('press.kindLanguage', [':kind' => $kind, ':language' => $page->t("press.languages.{$other['language']}")]) : $kind }}</a>
            @endforeach
        </p>
    </div>
    @if ($when !== '')
        <time datetime="{{ $mention['date'] }}" class="text-small text-text-muted tabular-nums max-md:order-first md:pt-0.5 md:text-right">{{ $when }}</time>
    @endif
</li>

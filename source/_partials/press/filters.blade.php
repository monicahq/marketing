{{--
    The search and the five filters over the list, for a reader with
    JavaScript. A filter offers only values the catalogue has, and sends codes,
    never their translated names, so a shared address works in any language.
--}}
@php
    $mentions = collect($catalogue->mentions);
    $named = fn (string $field, string $names) => $mentions->pluck($field)->filter()->unique()
        ->mapWithKeys(fn ($code) => [$code => $page->t("press.{$names}.{$code}")])
        ->sortBy(fn ($name) => \Illuminate\Support\Str::ascii($name) ?: $name);
    $newest = fn (string $field) => $mentions->pluck($field)->filter()->unique()->sortDesc();

    $options = [
        'category' => collect($catalogue->byCategory())->map(fn ($_, $key) => $page->t("press.categories.{$key}")),
        'language' => $named('language', 'languages'),
        'country' => $named('country', 'countries'),
        'year' => $newest('year')->mapWithKeys(fn ($year) => [$year => $year]),
        'version' => $newest('monica_version')->mapWithKeys(fn ($version) => [$version => "Monica {$version}"]),
    ];

    $control = 'h-9 w-full rounded-md border border-border-strong bg-canvas text-base text-text focus:border-focus focus:outline-2 focus:outline-offset-1 focus:outline-focus pointer-coarse:h-11';
@endphp
<form data-filters data-md-skip role="search" class="js-only mt-6 flex flex-col gap-2" data-count="{{ $page->t('press.count') }}" data-count-filtered="{{ $page->t('press.countFiltered') }}">
    <div class="relative">
        <span aria-hidden="true" class="absolute top-1/2 left-3 flex -translate-y-1/2 text-text-muted">@include('_partials.icon', ['name' => 'search', 'size' => 15])</span>
        <input name="q" type="search" autocomplete="off" aria-label="{{ $page->t('press.search') }}" placeholder="{{ $page->t('press.search') }}" class="{{ $control }} pr-3 pl-9 text-ellipsis">
    </div>
    <div class="grid grid-cols-2 gap-2 md:grid-cols-5">
        @foreach ($options as $name => $values)
            <div class="relative max-md:first:col-span-2">
                <select name="{{ $name }}" aria-label="{{ $page->t("press.filters.{$name}.label") }}" class="{{ $control }} cursor-pointer appearance-none truncate pr-8 pl-3">
                    <option value="">{{ $page->t("press.filters.{$name}.all") }}</option>
                    @foreach ($values as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                <span aria-hidden="true" class="pointer-events-none absolute top-1/2 right-2.5 flex -translate-y-1/2 rotate-90 text-text-muted">@include('_partials.icon', ['name' => 'chevron-right', 'size' => 13])</span>
            </div>
        @endforeach
    </div>
    <div class="flex min-h-8 items-center justify-between gap-4">
        <p data-results role="status" class="text-small text-text-muted tabular-nums">{{ $page->t('press.count', [':count' => $mentions->count()]) }}</p>
        <button type="button" data-clear hidden class="cursor-pointer text-small font-medium text-text underline decoration-border-strong underline-offset-[3px] hover:decoration-text">{{ $page->t('press.clear') }}</button>
    </div>
</form>

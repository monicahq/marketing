{{--
    The press page mockup the owner approved on 2027-01-01: markup and classes
    to carry into source/_partials/press/. It is not built. Its English copy is
    hard coded and its data is sample.php, 37 census entries not yet verified,
    never to be published from here.
--}}
@php
    $items = collect(require __DIR__ . '/sample.php');
    $cats = ['press' => 'Press & media', 'reviews' => 'Reviews & comparisons', 'personal-stories' => 'Personal stories', 'tutorials' => 'Tutorials & guides', 'videos' => 'Videos', 'podcasts-talks' => 'Podcasts & talks', 'community' => 'Community discussions', 'directories' => 'Directories & listings', 'open-source' => 'Open-source ecosystem'];
    $single = ['press' => 'Article', 'personal-stories' => 'Personal story'];
    $langs = ['en' => 'English', 'fr' => 'French', 'es' => 'Spanish'];
    $countries = ['US' => 'United States', 'FR' => 'France', 'GB' => 'United Kingdom', 'CN' => 'China', 'MT' => 'Malta', 'BE' => 'Belgium', 'AT' => 'Austria', 'CO' => 'Colombia', 'ES' => 'Spain'];
    $rels = ['team' => 'By the Monica team', 'competitor' => 'By a competitor'];
    $months = $page->t('blog.monthsShort');
    $nice = fn ($d) => strlen($d) < 10 ? $d : $months[(int) substr($d, 5, 2) - 1] . ' ' . (int) substr($d, 8, 2) . ', ' . substr($d, 0, 4);
    $link = 'text-text underline decoration-border-strong underline-offset-[3px] transition-colors duration-150 ease-standard hover:decoration-text';
    $stats = [[$items->count(), 'mentions'], [$items->pluck('source')->unique()->count(), 'sources'], [$items->pluck('lang')->unique()->count(), 'languages'], [$items->pluck('country')->filter()->unique()->count(), 'countries']];
    $selects = [
        'category' => ['All categories', $cats],
        'language' => ['All languages', array_intersect_key($langs, $items->pluck('lang', 'lang')->all())],
        'country' => ['All countries', collect($countries)->sort()->all()],
        'year' => ['All years', $items->map(fn ($i) => substr($i['date'], 0, 4))->filter()->unique()->sortDesc()->mapWithKeys(fn ($y) => [$y => $y])->all()],
        'version' => ['All versions', ['6' => 'Monica 6', '4' => 'Monica 4']],
    ];
    $control = 'h-9 w-full rounded-md border border-border-strong bg-canvas text-base text-text focus:border-focus focus:outline-2 focus:outline-offset-1 focus:outline-focus pointer-coarse:h-11';
    $h2 = 'text-heading font-semibold text-balance text-text';
@endphp

<section class="px-4 pt-14 md:px-8 md:pt-18">
    <div class="mx-auto grid w-full max-w-page items-end gap-x-10 gap-y-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
        <div class="lg:pb-10">
            <h1 class="text-display-sm font-semibold text-balance text-text md:text-display-lg">Monica around the world</h1>
            <p class="mt-5 max-w-[46ch] text-lede-md text-text-secondary text-pretty">Since 2017, people around the world have been writing about Monica, sharing their experiences and helping others discover it.</p>
            <p class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-copy"><a href="#all" class="{{ $link }}">Explore all mentions</a><a href="#kit" class="{{ $link }}">Press kit</a></p>
        </div>
        <div aria-hidden="true">
            <img src="/assets/images/team/earth-day.webp" alt="" width="2172" height="724" class="block h-auto w-full dark:hidden">
            <img src="/assets/images/team/earth-night.webp" alt="" width="2172" height="724" class="hidden h-auto w-full dark:block">
        </div>
    </div>
    <dl class="mx-auto grid w-full max-w-page grid-cols-2 border-y border-border md:grid-cols-4">
        @foreach ($stats as [$n, $label])
            <div class="flex items-baseline gap-2 border-border-subtle py-4 max-md:odd:pr-4 max-md:even:border-l max-md:even:pl-4 max-md:[&:nth-child(n+3)]:border-t md:px-6 md:first:pl-0 md:[&:not(:first-child)]:border-l">
                <dd class="order-first text-heading font-semibold tabular-nums">{{ $n }}</dd>
                <dt class="text-body text-text-secondary">{{ $label }}</dt>
            </div>
        @endforeach
    </dl>
</section>

<section class="px-4 pt-16 md:px-8" aria-labelledby="selected">
    <div class="mx-auto w-full max-w-page">
        <h2 id="selected" class="{{ $h2 }}">Selected coverage</h2>
        <ul class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($items->filter(fn ($i) => isset($i['sel']))->sortBy('sel') as $i)
                <li class="relative flex flex-col rounded-lg border border-border bg-canvas p-5 shadow-panel transition-colors duration-150 ease-standard hover:border-border-strong">
                    <span class="text-copy font-semibold text-text">{{ $i['source'] }}</span>
                    <a href="{{ $i['url'] }}" lang="{{ $i['lang'] }}" class="mt-3 text-title font-medium text-pretty text-text underline decoration-border-strong underline-offset-[3px] after:absolute after:inset-0 hover:decoration-text">{{ $i['title'] }}</a>
                    <p class="mt-2 text-body text-text-secondary text-pretty">{{ $i['desc'] }}</p>
                    <p class="mt-auto pt-4 text-small text-text-muted">{{ collect([substr($i['date'], 0, 4), $langs[$i['lang']], $single[$i['cat']] ?? $cats[$i['cat']]])->filter()->implode(' · ') }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="px-4 pt-section-sm md:px-8" aria-labelledby="all" id="catalogue">
    <div class="mx-auto w-full max-w-page">
        <h2 id="all" class="scroll-mt-6 {{ $h2 }}">Explore all mentions</h2>

        <form id="filters" role="search" class="mt-6 flex flex-col gap-2">
            <label for="q" class="sr-only">Search titles, sources, authors and descriptions</label>
            <div class="relative">
                <span aria-hidden="true" class="absolute top-1/2 left-3 flex -translate-y-1/2 text-text-muted">@include('_partials.icon', ['name' => 'search', 'size' => 15])</span>
                <input id="q" name="q" type="search" autocomplete="off" placeholder="Search titles, sources, authors and descriptions" class="{{ $control }} pr-3 pl-9">
            </div>
            <div class="grid grid-cols-2 gap-2 md:grid-cols-5">
                @foreach ($selects as $name => [$all, $options])
                    <div class="relative max-md:first:col-span-2">
                        <select name="{{ $name }}" aria-label="{{ ucfirst($name) }}" class="{{ $control }} cursor-pointer appearance-none truncate pr-8 pl-3">
                            <option value="">{{ $all }}</option>
                            @foreach ($options as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                        </select>
                        <span aria-hidden="true" class="pointer-events-none absolute top-1/2 right-2.5 flex -translate-y-1/2 rotate-90 text-text-muted">@include('_partials.icon', ['name' => 'chevron-right', 'size' => 13])</span>
                    </div>
                @endforeach
            </div>
            <div class="flex min-h-8 items-center justify-between gap-4">
                <p id="count" aria-live="polite" class="text-small text-text-muted tabular-nums">{{ $items->count() }} mentions</p>
                <button type="reset" id="clear" hidden class="cursor-pointer text-small font-medium text-text underline decoration-border-strong underline-offset-3 hover:decoration-text">Clear search and filters</button>
            </div>
        </form>

        <div id="groups">
            @foreach ($cats as $key => $name)
                @php $rows = $items->where('cat', $key); @endphp
                <section data-group="{{ $key }}" class="mt-10 first:mt-4">
                    <h3 class="flex items-baseline gap-2 border-b border-border pb-3 text-title font-semibold text-text">{{ $name }} <span data-n class="text-small font-normal text-text-muted tabular-nums">{{ $rows->count() }}</span></h3>
                    <ul>
                        @foreach ($rows as $i)
                            <li data-row data-category="{{ $key }}" data-language="{{ $i['lang'] }}" data-country="{{ $i['country'] }}" data-year="{{ substr($i['date'], 0, 4) }}" data-version="{{ $i['v'] ?? '' }}" data-text="{{ implode(' ', [$i['title'], $i['source'], $i['author'], $i['desc'], $i['tags'] ?? '']) }}"
                                class="grid gap-x-8 gap-y-1 border-b border-border-subtle py-4 md:grid-cols-[minmax(0,1fr)_7rem]">
                                <div class="min-w-0">
                                    <a href="{{ $i['url'] }}" lang="{{ $i['lang'] }}" class="text-copy font-medium text-pretty {{ $link }}">{{ $i['title'] }}</a>
                                    <p class="mt-1 text-body text-text-secondary text-pretty">{{ $i['desc'] }}</p>
                                    <p class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-small text-text-muted">
                                        <span><span class="font-medium text-text-soft">{{ $i['source'] }}</span>{{ $i['author'] && $i['author'] !== $i['source'] ? ', ' . $i['author'] : '' }}</span>
                                        <span aria-hidden="true">·</span><span>{{ $langs[$i['lang']] }}</span>
                                        @if ($i['country'])<span aria-hidden="true">·</span><span class="inline-flex items-center gap-1.5">@include('_partials.flag', ['flagLocale' => $i['country'], 'edge' => 'outline-1 -outline-offset-1 outline-text/20']){{ $countries[$i['country']] }}</span>@endif
                                        @if (isset($i['v']))<span class="mn-badge mn-badge-info">Monica {{ $i['v'] }}</span>@endif
                                        @if (isset($i['rel']))<span class="mn-badge mn-badge-neutral">{{ $rels[$i['rel']] }}</span>@endif
                                        @if (isset($i['paid']))<span class="mn-badge mn-badge-neutral">Subscribers only</span>@endif
                                        @foreach ($i['alt'] ?? [] as [$label, $href])<span aria-hidden="true">·</span><a href="{{ $href }}" class="text-text-muted underline decoration-border-strong underline-offset-[3px] hover:text-text">{{ $label }}</a>@endforeach
                                    </p>
                                </div>
                                @if ($i['date'])<time class="text-small text-text-muted tabular-nums max-md:order-first md:pt-0.5 md:text-right">{{ $nice($i['date']) }}</time>@endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>

        <div id="empty" hidden class="mt-4 rounded-lg border border-border bg-surface-subtle px-6 py-14 text-center">
            <p class="text-title font-semibold text-text">Nothing matches</p>
            <p class="mx-auto mt-2 max-w-[44ch] text-body text-text-secondary">Try another word, or remove a filter.</p>
            <button type="button" id="clear2" class="mn-btn mn-btn-secondary mn-btn-small mt-5">Clear search and filters</button>
        </div>
    </div>
</section>

<section class="px-4 pt-section-sm md:px-8">
    <div class="mx-auto flex w-full max-w-page flex-col gap-5 rounded-lg border border-border bg-surface-subtle p-6 md:flex-row md:items-center md:justify-between md:p-8">
        <div>
            <h2 class="text-heading-sm font-semibold text-text">Have you written about Monica?</h2>
            <p class="mt-1.5 text-copy text-text-secondary">Let us know and we’ll add your publication to this page.</p>
        </div>
        <a href="https://github.com/monicahq/marketing/issues" class="mn-btn mn-btn-primary w-fit flex-none no-underline hover:no-underline">Suggest a publication</a>
    </div>
</section>

<section class="px-4 py-section-sm md:px-8 lg:pb-section" aria-labelledby="kit">
    <div class="mx-auto w-full max-w-page">
        <h2 id="kit" class="scroll-mt-6 {{ $h2 }}">Press kit</h2>
        <p class="mt-2 max-w-[60ch] text-copy text-text-secondary">For journalists and anybody making something about Monica. For a question, <a href="/en/support/" class="{{ $link }}">write to us</a>.</p>

        <div class="mt-8 grid gap-x-12 gap-y-10 lg:grid-cols-2">
            <div class="flex flex-col gap-7">
                <div>
                    <h3 class="text-copy font-semibold text-text">In one sentence</h3>
                    <p class="mt-2 text-copy text-text-secondary text-pretty">{{ $page->t('meta.home.description') }}</p>
                </div>
                <div>
                    <h3 class="text-copy font-semibold text-text">In a paragraph</h3>
                    <p class="mt-2 text-copy text-text-secondary text-pretty">Monica is a personal CRM and database. It stores the people you know, the things you own, and everything you want to remember. Régis wrote the first version in 2017 to keep track of his own friends and family, and put the code on GitHub. He builds it with Alexis. Monica is open source under the AGPL: you can run it on your own server, or use the hosted version.</p>
                </div>
                <div>
                    <h3 class="text-copy font-semibold text-text">History and founders</h3>
                    <p class="mt-2 text-copy text-text-secondary">Read <a href="/en/about/" class="{{ $link }}">the story of Monica</a> and meet <a href="/en/team/" class="{{ $link }}">Régis and Alexis</a>.</p>
                </div>
            </div>
            <div>
                <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,2fr)] gap-4">
                    <div class="grid place-items-center rounded-lg border border-border bg-surface-subtle p-5"><img src="/assets/images/monica-panda-mark.svg" alt="The Monica logo, a panda’s face" width="96" height="87" class="h-auto w-full max-w-24"></div>
                    <img src="/assets/images/blog/2026-12-08-keep-in-touch-dashboard.webp" alt="The dashboard of a Monica vault, with its timeline" width="2880" height="1800" class="block h-auto w-full rounded-lg border border-border">
                </div>
                <ul class="mt-4 border-t border-border">
                    @foreach ([['Logo', 'SVG, JPEG'], ['Panda illustrations', 'WebP, day and night'], ['Screenshots', 'WebP, sample data only']] as [$n, $f])
                        <li class="flex items-center justify-between gap-4 border-b border-border-subtle py-3">
                            <span class="text-body"><span class="font-medium text-text">{{ $n }}</span> <span class="text-text-muted">{{ $f }}</span></span>
                            <a href="#kit" class="mn-btn mn-btn-secondary mn-btn-small no-underline hover:no-underline">@include('_partials.icon', ['name' => 'download', 'size' => 14]) Download</a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-4 text-small text-text-muted text-pretty">Use them to talk about Monica. Please do not change them or suggest that we endorse what you publish.</p>
            </div>
        </div>
    </div>
</section>

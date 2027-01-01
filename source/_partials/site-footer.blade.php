@php
    // Written in fewer languages than the site: see the header.
    $handbookLocale = $page->routeLocale('handbook');
    $aiMemoryLocale = $page->routeLocale('aiMemory');
    $personalDataLocale = $page->routeLocale('personalData');
    $mcpServerLocale = $page->routeLocale('mcpServer');
    $featureGroups = $page->t('nav.menu')['groups'];
    // The header's docs menu already names these two links in every language:
    // Documentation's second item, and Contribute's third.
    $docsGroups = $page->t('nav.docsMenu')['groups'];

    // Each column holds one or more sections, stacked: Features sits above
    // Developers so the footer keeps four columns.
    $columns = [
        [[
            'label' => $page->t('footer.productLabel'),
            'links' => [
                ['label' => $page->t('nav.pricing'), 'href' => $page->route('pricing')],
                ['label' => $page->t('footer.personalData'), 'href' => $page->route('personalData', $personalDataLocale), 'locale' => $personalDataLocale],
                ['label' => $page->t('footer.aiMemory'), 'href' => $page->route('aiMemory', $aiMemoryLocale), 'locale' => $aiMemoryLocale],
                ['label' => $page->t('footer.mcpServer'), 'href' => $page->route('mcpServer', $mcpServerLocale), 'locale' => $mcpServerLocale],
                ['label' => $page->t('footer.personalCrm'), 'href' => $page->route('personalCrm')],
                ['label' => $page->t('footer.changelog'), 'href' => $page->links['changelog']],
                ['label' => $page->t('nav.signIn'), 'href' => $page->route('signIn')],
            ],
        ]],
        [[
            // The three headings of the header's features menu, with its words.
            'label' => $page->t('nav.features'),
            'links' => [
                ['label' => $featureGroups[0]['title'], 'href' => $page->route('people')],
                ['label' => $featureGroups[1]['title'], 'href' => $page->route('possessions')],
                ['label' => $featureGroups[2]['title'], 'href' => $page->route('knowledge')],
            ],
        ], [
            'label' => $page->t('footer.developersLabel'),
            'links' => [
                ['label' => $page->t('nav.docs'), 'href' => $page->links['docs']],
                ['label' => $page->t('footer.mcp'), 'href' => $page->links['mcp']],
                ['label' => $page->t('footer.api'), 'href' => $page->links['api']],
                ['label' => $page->t('footer.apiFeature'), 'href' => $page->route('api')],
                ['label' => $docsGroups[1]['items'][1]['title'], 'href' => $page->links['selfHostingGuide']],
                ['label' => $docsGroups[2]['items'][2]['title'], 'href' => $page->links['issues']],
            ],
        ]],
        [[
            'label' => $page->t('footer.companyLabel'),
            'links' => [
                ['label' => $page->t('footer.about'), 'href' => $page->route('about')],
                ['label' => $page->t('nav.blog'), 'href' => $page->route('blog')],
                ['label' => $page->t('nav.resourcesMenu.guides.title'), 'href' => $page->route('guides')],
                ['label' => $page->t('nav.handbook'), 'href' => $page->route('handbook', $handbookLocale), 'locale' => $handbookLocale],
                ['label' => $page->t('footer.team'), 'href' => $page->route('team')],
                ['label' => $page->t('footer.press'), 'href' => $page->route('press')],
                ['label' => $page->t('nav.contribute'), 'href' => $page->route('contribute')],
                ['label' => $page->t('footer.support'), 'href' => $page->route('support')],
                ['label' => $page->t('footer.status'), 'href' => $page->links['status']],
                ['label' => $page->t('footer.contactSales'), 'href' => $page->route('sales')],
                ['label' => $page->t('footer.privacy'), 'href' => $page->route('privacy')],
                ['label' => $page->t('footer.terms'), 'href' => $page->route('terms')],
                ['label' => $page->t('footer.changes'), 'href' => $page->route('changes')],
            ],
        ]],
        [[
            'label' => $page->t('footer.comparisonsLabel'),
            'links' => [
                ['label' => $page->t('footer.compareDex'), 'href' => $page->route('compareDex')],
                ['label' => $page->t('footer.compareFolk'), 'href' => $page->route('compareFolk')],
                ['label' => $page->t('footer.compareMesh'), 'href' => $page->route('compareMesh')],
            ],
        ], [
            'label' => $page->t('footer.toolsLabel'),
            'links' => [
                ['label' => $page->t('footer.vcardToCsv'), 'href' => $page->route('vcardToCsv')],
                ['label' => $page->t('footer.csvToVcard'), 'href' => $page->route('csvToVcard')],
                ['label' => $page->t('footer.vcardViewer'), 'href' => $page->route('vcardViewer')],
                ['label' => $page->t('footer.vcardMerger'), 'href' => $page->route('vcardMerger')],
            ],
        ]],
    ];

    // The meadow, by day and by night. The two files need not share a ratio,
    // so each carries its own size.
    $day = '/assets/images/footer/pandas-day.webp';
    $night = '/assets/images/footer/pandas-night.webp';
    $daySize = $page->imageSize($day);
    $nightSize = $page->imageSize($night);
@endphp

{{-- The site's one illustration (the homepage headline sits on it too), a deliberate exception to the design
     system's "no illustration" rule: the closing line is about going outside,
     and this is outside. The ground is cream by day and the night sky's own
     navy by night, so the picture rises out of its own colour. --}}
<footer class="relative mt-18 overflow-hidden bg-ground-cream text-ground-cream-ink">
    <div class="relative z-10 mx-auto flex w-full max-w-page flex-col gap-16 px-4 pt-24 md:px-6">
        <div class="flex flex-col items-center gap-5 text-center">
            <h2 class="text-display-closing font-semibold text-balance">
                @foreach ($page->t('footer.closing') as $line)
                    <span class="block">{{ $line }}</span>
                @endforeach
            </h2>
            <div class="flex flex-wrap justify-center gap-2.5">
                <a href="{{ $page->links['getStarted'] }}" class="mn-btn mn-btn-primary no-underline hover:no-underline">{{ $page->t('footer.start') }}</a>
                <a href="{{ $page->links['github'] }}" class="mn-btn mn-btn-secondary no-underline hover:no-underline">{{ $page->t('footer.github') }}</a>
            </div>
        </div>

        <div class="flex flex-wrap justify-between gap-10 border-t border-ground-cream-rule pt-8">
            <div class="flex flex-[1_1_220px] flex-col items-start gap-2.5">
                <a href="{{ $page->route('home') }}" class="flex items-center gap-2 text-ground-cream-ink no-underline hover:text-ground-cream-ink hover:no-underline">
                    {{-- Below the fold on every page, which is what `lazy` is for.
                         The header's copy of the mark stays eager. --}}
                    <img
                        src="/assets/images/monica-panda-mark.svg"
                        alt=""
                        width="32"
                        height="29"
                        loading="lazy"
                        decoding="async"
                        class="block h-auto w-5.5"
                    >
                    <span class="text-copy font-semibold tracking-[-0.02em]">Monica</span>
                </a>
                <span class="text-small text-ground-cream-muted">{{ $page->t('footer.tagline') }}</span>
                <div class="mt-2 flex items-center gap-2">
                    @include('_partials.locale-picker')
                    @include('_partials.theme-toggle', ['class' => 'border border-ground-cream-rule text-ground-cream-ink hover:bg-ground-cream-rule/40'])
                </div>
            </div>

            <div class="flex flex-wrap gap-14">
                @foreach ($columns as $sections)
                    <div class="flex flex-col gap-8">
                        @foreach ($sections as $section)
                            <div class="flex flex-col gap-2.5 text-base">
                                <span class="text-caption font-medium tracking-[0.08em] text-ground-cream-muted uppercase">{{ $section['label'] }}</span>
                                @foreach ($section['links'] as $link)
                                    <a
                                        href="{{ $link['href'] }}"
                                        @if (($link['locale'] ?? $page->lang()) !== $page->lang())
                                            hreflang="{{ $page->languageTag($link['locale']) }}"
                                            data-turbo="false"
                                        @endif
                                        class="text-ground-cream-ink no-underline hover:text-ground-cream-ink hover:underline">{{ $link['label'] }}</a>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Pulled up under the links by 9vw so the hills start behind them, and
         never narrower than 900px, so a phone crops the edges of the meadow
         rather than shrinking the pandas to specks. --}}
    {{-- Two images switched by `.dark` on <html>, not a <picture> keyed to
         the media query, because the theme button can disagree with the
         system and the meadow has to follow the button. Both are lazy, and a
         browser does not fetch a lazy image that is not displayed, so a
         reader still downloads only one of them. The night one is hidden
         from a screen reader by `display: none` like any hidden element, so
         the alt text is read once. --}}
    <img
        src="{{ $day }}"
        alt="{{ $page->t('footer.art') }}"
        width="{{ $daySize['width'] }}"
        height="{{ $daySize['height'] }}"
        loading="lazy"
        decoding="async"
        class="relative left-1/2 -mt-[9vw] block h-auto w-full min-w-[900px] -translate-x-1/2 dark:hidden"
    >
    <img
        src="{{ $night }}"
        alt="{{ $page->t('footer.art') }}"
        width="{{ $nightSize['width'] }}"
        height="{{ $nightSize['height'] }}"
        loading="lazy"
        decoding="async"
        class="relative left-1/2 -mt-[9vw] hidden h-auto w-full min-w-[900px] -translate-x-1/2 dark:block"
    >

    {{-- On a flat band under the meadow rather than over the grass: no
         colour of text is legible against every daisy. --}}
    <div class="flex flex-col items-center gap-1 bg-ground-sage px-6 py-3.5 text-center">
        <span class="text-xs text-ground-sage-ink">{{ $page->t('footer.copyright', [':year' => '2017–' . $page->year]) }}</span>
        {{-- Every page is also published as Markdown (see markdownPath in
             config.php). Not a page, so not a Turbo visit. --}}
        <a href="{{ $page->markdownPath(isset($pagination) ? $pagination->currentPage : 1) }}" data-turbo="false" class="text-xs text-ground-sage-ink underline hover:text-ground-sage-ink">{{ $page->t('footer.markdown') }}</a>
    </div>
</footer>

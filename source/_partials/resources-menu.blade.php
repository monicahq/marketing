{{--
    The resources menu in the header: the guides on two thirds of the panel,
    every one of them under its topic, and the comparisons beside them. The
    blog is not in it: it is a plain link after this menu, in
    site-header.blade.php.

    Built like the docs menu after it (see docs-menu.blade.php), with the same
    native <details>, the same hover and pop, and the same classes, so the
    three header menus read as one family. Drawn after the Resources Header
    design, whose tiles and glyphs are neutral rather than tinted. Copy comes
    from `nav.resourcesMenu` in lang/; the destinations are listed here,
    because a URL is not copy.

    Each topic (`guideTopics` in config.php, named in the order of the topics
    in lang/) lists the guides of the page's language filed under it, newest
    first, read from the collection as the guides index reads it
    (_partials/guide/index.blade.php), so the two never disagree and a new
    guide reaches the menu with nothing to edit here. A topic's name leads to
    its section of the index. A topic with no guide yet is plain text with
    nothing under it: the index leaves it out, so there is no section to
    lead to, and nothing for the dead link checker to find.

    The comparisons have no index page, so their heading is text, and the
    design's "See all comparisons" is left out until there is one. The three
    pages are listed under it by each page's own name, from `meta.breadcrumb`.
--}}
@php
    $resourcesMenu = $page->t('nav.resourcesMenu');

    $comparisons = ['compareDex', 'compareFolk', 'compareMesh'];

    $guides = ${'guides_' . $page->lang()};

    // The pages this menu leads to, so its button reads as the current
    // section on any of them, as a plain nav link does.
    $resourcesCurrent = in_array($page->page, ['guides', 'guide', 'vcardToCsv', 'csvToVcard', 'vcardViewer', 'vcardMerger', ...$comparisons], true);

    $tile = 'grid size-9 flex-none place-items-center rounded-lg border border-border text-text-soft';
    $label = 'text-caption font-semibold tracking-[0.06em] text-text-muted uppercase';
    $row = '-mx-2 flex items-center gap-3 rounded-md px-2 text-text no-underline hover:bg-hover hover:text-text hover:no-underline';
    $footLink = 'flex items-center gap-2 border-t border-border pt-4 text-body font-medium text-text no-underline hover:text-text hover:underline';
@endphp

<details data-menu data-menu-hover class="group/resources">
    <summary
        @if ($resourcesCurrent) aria-current="page" @endif
        class="{{ $navLink }} cursor-pointer list-none group-open/resources:bg-hover group-open/resources:text-text [&::-webkit-details-marker]:hidden"
    >
        {{ $resourcesMenu['label'] }}
        @include('_partials.icon', ['name' => 'chevron-down', 'size' => 14, 'class' => 'transition-transform duration-150 ease-standard group-open/resources:rotate-180'])
    </summary>

    <div class="absolute inset-x-4 top-full z-50 pt-2 sm:inset-x-7">
        <div class="flex max-h-[calc(100dvh-140px)] origin-top-left flex-wrap overflow-y-auto rounded-lg border border-border bg-canvas shadow-pop transition-[opacity,scale] duration-300 ease-pop starting:scale-90 starting:opacity-0 motion-reduce:transition-none">
            <section class="flex min-w-0 flex-[2_1_560px] flex-col px-6 pt-7 pb-6 sm:px-9 sm:pt-8">
                <a href="{{ $page->route('guides') }}" class="-m-2 flex items-center gap-3 rounded-md p-2 text-text no-underline hover:bg-hover hover:text-text hover:no-underline">
                    <span class="{{ $tile }} bg-surface-subtle">
                        @include('_partials.icon', ['name' => $resourcesMenu['guides']['icon'], 'size' => 16])
                    </span>
                    <span class="flex-1 text-lede-sm font-semibold">{{ $resourcesMenu['guides']['title'] }}</span>
                    @include('_partials.icon', ['name' => 'arrow-right', 'size' => 16])
                </a>
                <p class="mt-3 text-base leading-relaxed text-pretty text-text-muted">{{ $resourcesMenu['guides']['body'] }}</p>
                <div class="my-5 h-px bg-border"></div>
                <span class="{{ $label }}">{{ $resourcesMenu['guides']['explore'] }}</span>

                {{-- Columns rather than a grid, so a topic with four guides
                     beside a topic with one leaves no hole under the short
                     one: the topics flow down the first column, then the
                     second. --}}
                <div class="mt-2 mb-6 gap-x-6 sm:columns-2">
                    @foreach ($page->guideTopics as $t => $topic)
                        @php
                            $topicCopy = $resourcesMenu['guides']['topics'][$t];
                            $items = $guides->where('topic', $topic);
                        @endphp
                        <div class="break-inside-avoid pb-3">
                            @if ($items->isNotEmpty())
                                <a href="{{ $page->route('guides') }}#{{ $topic }}" class="{{ $row }} min-h-10 text-body font-medium">
                            @else
                                <span class="flex min-h-10 items-center gap-3 text-body font-medium text-text">
                            @endif
                                <span class="flex flex-none text-text-soft">
                                    @include('_partials.icon', ['name' => $topicCopy['icon'], 'size' => 16])
                                </span>
                                {{ $topicCopy['title'] }}
                            {!! $items->isNotEmpty() ? '</a>' : '</span>' !!}

                            @if ($items->isNotEmpty())
                                <ul class="m-0 flex list-none flex-col p-0 pl-7">
                                    @foreach ($items as $guide)
                                        <li>
                                            <a href="{{ $page->guidePath($guide->slug) }}" class="{{ $row }} py-1.5 text-base leading-snug text-pretty text-text-secondary hover:text-text">{{ $guide->title }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- At the foot of the column, so a comparisons column taller
                     than the guides leaves the gap above this link rather than
                     under it. --}}
                <a href="{{ $page->route('guides') }}" class="{{ $footLink }} mt-auto">
                    {{ $resourcesMenu['guides']['all'] }}
                    @include('_partials.icon', ['name' => 'arrow-right', 'size' => 16])
                </a>
            </section>

            {{-- Beside the guides when the panel has room, under them when it
                 has not, as the docs menu's card is. --}}
            <aside class="flex min-w-0 flex-[1_1_300px] flex-col border-border bg-surface-subtle px-6 pt-7 pb-6 max-lg:border-t sm:px-7 sm:pt-8 lg:border-l">
                <div class="flex items-center gap-3">
                    <span class="{{ $tile }} bg-canvas">
                        @include('_partials.icon', ['name' => $resourcesMenu['comparisons']['icon'], 'size' => 16])
                    </span>
                    <span class="flex-1 text-lede-sm font-semibold text-text">{{ $resourcesMenu['comparisons']['title'] }}</span>
                </div>
                <p class="mt-3 text-base leading-relaxed text-pretty text-text-muted">{{ $resourcesMenu['comparisons']['body'] }}</p>
                <div class="my-5 h-px bg-border"></div>
                <span class="{{ $label }}">{{ $resourcesMenu['comparisons']['label'] }}</span>
                <ul class="m-0 mt-2 flex list-none flex-col gap-0.5 p-0">
                    @foreach ($comparisons as $key)
                        <li>
                            <a href="{{ $page->route($key) }}" class="{{ $row }} min-h-10 justify-between text-body font-medium">
                                {{ $page->t('meta.breadcrumb.' . $key) }}
                                <span class="flex text-text-muted">
                                    @include('_partials.icon', ['name' => 'chevron-right', 'size' => 16])
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- The free tools, under the comparisons: there is no index of
                     them, so each is linked by name. --}}
                <span class="{{ $label }} mt-5">{{ $resourcesMenu['tools']['label'] }}</span>
                <ul class="m-0 mt-2 flex list-none flex-col gap-0.5 p-0">
                    @foreach (['vcardToCsv', 'csvToVcard', 'vcardViewer', 'vcardMerger'] as $tool)
                        <li>
                            <a href="{{ $page->route($tool) }}" class="{{ $row }} min-h-10 justify-between text-body font-medium">
                                {{ $resourcesMenu['tools'][$tool] }}
                                <span class="flex text-text-muted">
                                    @include('_partials.icon', ['name' => 'chevron-right', 'size' => 16])
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </div>
</details>

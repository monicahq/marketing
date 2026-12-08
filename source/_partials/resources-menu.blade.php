{{--
    The resources menu in the header: the guides on the left, and beside them
    the blog, with its three newest posts, and the comparisons.

    Built like the docs menu after it (see docs-menu.blade.php), with the same
    native <details>, the same hover and pop, and the same classes, so the
    three header menus read as one family. Copy comes from
    `nav.resourcesMenu` in lang/; the destinations are listed here, because a
    URL is not copy.

    The guides are only starting, and there is no guides index yet. The
    heading leads to the newest guide of the page's language, and each topic
    to the newest guide filed under it (`topic` in a guide's front matter,
    `guideTopics` in config.php, in the order of the topics in lang/). A
    topic with no guide yet, and "Browse all guides", are drawn as they will
    look, arrows included, but as plain text: no link, nothing to focus, no
    hover, and nothing for the dead link checker to find. Both follow the
    collection, so a new guide reaches the menu with nothing to edit here.

    The comparisons have no index page, so their heading is text too, and the
    three comparison pages are listed under it as the posts are under the
    blog's. Their labels are each page's own name, from `meta.breadcrumb`.
--}}
@php
    $resourcesMenu = $page->t('nav.resourcesMenu');

    // The newest posts in the page's language, as the blog sidebar picks
    // them (_partials/blog/latest-posts.blade.php). Read at build time, so a
    // new post reaches the menu on the next build with nothing to edit here.
    $latestPosts = ${'posts_' . $page->lang()}->sortByDesc('date')->take(3);

    $comparisons = ['compareDex', 'compareFolk', 'compareMesh'];

    // The newest guide overall, and the newest per topic. The collection is
    // sorted newest first, so the first match is the one.
    $guides = ${'guides_' . $page->lang()};
    $newestGuide = $guides->first();
    $topicGuides = collect($page->guideTopics)->map(fn ($topic) => $guides->first(fn ($guide) => $guide->topic === $topic));

    // One identity colour per section and per topic, as the design draws
    // them. Literal class strings, so Tailwind's scanner finds them; topic
    // `i` takes tone `i`.
    $guidesTile = 'bg-identity-5/12 text-identity-5';
    $blogTile = 'bg-identity-6/12 text-identity-6';
    $comparisonsTile = 'bg-identity-3/12 text-identity-3';
    $topicTones = ['text-identity-7', 'text-identity-2', 'text-identity-6', 'text-identity-1', 'text-identity-3'];

    // The pages this menu leads to, so its button reads as the current
    // section on any of them, as a plain nav link does. A post is a blog
    // page too.
    $resourcesCurrent = in_array($page->page, ['blog', 'post', 'guide', ...$comparisons], true);

    $label = 'text-caption font-semibold tracking-[0.08em] text-text-muted uppercase';
    $itemLink = 'flex flex-col gap-0.5 rounded-md px-2 py-1.5 -mx-2 text-text no-underline hover:bg-hover hover:text-text hover:no-underline';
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
            <section class="flex min-w-0 flex-[3_1_600px] flex-col px-6 pt-7 pb-6 sm:px-10 sm:pt-8">
                @if ($newestGuide)
                    <a href="{{ $page->guidePath($newestGuide->slug) }}" class="-m-2 flex items-center gap-3 rounded-md p-2 text-text no-underline hover:bg-hover hover:text-text hover:no-underline">
                @else
                    <div class="flex items-center gap-3">
                @endif
                    <span class="grid size-10 flex-none place-items-center rounded-md {{ $guidesTile }}">
                        @include('_partials.icon', ['name' => $resourcesMenu['guides']['icon'], 'size' => 18])
                    </span>
                    <span class="text-lede-sm font-semibold tracking-[-0.02em]">{{ $resourcesMenu['guides']['title'] }}</span>
                    <span class="ml-auto text-text-muted">
                        @include('_partials.icon', ['name' => 'arrow-right', 'size' => 16])
                    </span>
                {!! $newestGuide ? '</a>' : '</div>' !!}
                <p class="mt-3 text-base leading-relaxed text-pretty text-text-secondary">{{ $resourcesMenu['guides']['body'] }}</p>
                <div class="my-6 h-px bg-border-subtle"></div>
                <span class="{{ $label }}">{{ $resourcesMenu['guides']['explore'] }}</span>
                <ul class="mt-3 mb-5 grid list-none gap-x-6 gap-y-1 p-0 sm:grid-cols-2">
                    @foreach ($resourcesMenu['guides']['topics'] as $t => $topic)
                        <li class="flex min-h-11 items-center text-base font-medium text-text">
                            @if ($topicGuides[$t])
                                <a href="{{ $page->guidePath($topicGuides[$t]->slug) }}" class="-mx-2 flex min-h-11 flex-1 items-center gap-3 rounded-md px-2 text-text no-underline hover:bg-hover hover:text-text hover:no-underline">
                            @else
                                <span class="flex items-center gap-3">
                            @endif
                                <span class="flex-none {{ $topicTones[$t] }}">
                                    @include('_partials.icon', ['name' => $topic['icon'], 'size' => 18])
                                </span>
                                {{ $topic['title'] }}
                            {!! $topicGuides[$t] ? '</a>' : '</span>' !!}
                        </li>
                    @endforeach
                </ul>
                {{-- At the foot of the column, so a blog card taller than the
                     topics leaves the gap in the middle of the guides rather
                     than under them. --}}
                <span class="mt-auto flex items-center gap-2 border-t border-border-subtle pt-5 text-base font-medium text-text">
                    {{ $resourcesMenu['guides']['all'] }}
                    @include('_partials.icon', ['name' => 'arrow-right', 'size' => 15])
                </span>
            </section>

            {{-- Beside the guides when the panel has room, under them when it
                 has not, as the docs menu's card is. --}}
            <aside class="flex min-w-0 flex-[1_1_340px] flex-col gap-4 border-border bg-surface-subtle p-6 max-lg:border-t lg:border-l">
                <div class="flex flex-col rounded-lg border border-border bg-canvas shadow-panel">
                    <a href="{{ $page->route('blog') }}" class="flex flex-col gap-3 rounded-t-lg p-5 pb-4 text-text no-underline hover:bg-hover hover:text-text hover:no-underline">
                        <span class="flex items-center gap-3">
                            <span class="grid size-10 flex-none place-items-center rounded-md {{ $blogTile }}">
                                @include('_partials.icon', ['name' => $resourcesMenu['blog']['icon'], 'size' => 18])
                            </span>
                            <span class="text-lede-sm font-semibold tracking-[-0.02em]">{{ $resourcesMenu['blog']['title'] }}</span>
                            <span class="ml-auto text-text-muted">
                                @include('_partials.icon', ['name' => 'arrow-right', 'size' => 16])
                            </span>
                        </span>
                        <span class="text-base leading-relaxed text-pretty text-text-secondary">{{ $resourcesMenu['blog']['body'] }}</span>
                    </a>
                    <div class="mx-5 flex flex-col gap-0.5 border-t border-border-subtle pt-1 pb-3">
                        <span class="{{ $label }} pt-2 pb-1">{{ $resourcesMenu['blog']['latest'] }}</span>
                        @foreach ($latestPosts as $latest)
                            <a href="{{ $page->postPath($latest->slug) }}" class="{{ $itemLink }}">
                                <span class="text-base leading-snug font-medium text-pretty">{{ $latest->title }}</span>
                                <time datetime="{{ $latest->isoDate() }}" class="font-mono text-mono text-text-muted">{{ $latest->isoDate() }}</time>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col rounded-lg border border-border bg-canvas shadow-panel">
                    <div class="flex flex-col gap-3 p-5 pb-4">
                        <span class="flex items-center gap-3">
                            <span class="grid size-10 flex-none place-items-center rounded-md {{ $comparisonsTile }}">
                                @include('_partials.icon', ['name' => $resourcesMenu['comparisons']['icon'], 'size' => 18])
                            </span>
                            <span class="text-lede-sm font-semibold tracking-[-0.02em]">{{ $resourcesMenu['comparisons']['title'] }}</span>
                        </span>
                        <span class="text-base leading-relaxed text-pretty text-text-secondary">{{ $resourcesMenu['comparisons']['body'] }}</span>
                    </div>
                    {{-- One row of small links, as the docs menu's quick links,
                         so the card stays about as tall as the design's and
                         the guides beside it are not left with a gap. --}}
                    <div class="mx-5 flex flex-wrap gap-2 border-t border-border-subtle pt-4 pb-5">
                        @foreach ($comparisons as $key)
                            <a href="{{ $page->route($key) }}" class="flex items-center rounded-md border border-border bg-canvas px-2.5 py-1.25 text-base font-medium text-text no-underline shadow-panel hover:border-border-strong hover:bg-hover hover:text-text hover:no-underline">{{ $page->t('meta.breadcrumb.' . $key) }}</a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</details>

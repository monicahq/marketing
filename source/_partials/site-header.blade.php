@php
    $home = $page->route('home');
    $details = $page->route('details');

    // The features menu: three columns (people, possessions, knowledge),
    // each a heading link and its items, then a strip of what every space
    // has, then a card pointing at the MCP server. Copy comes from
    // `nav.menu` in `lang/`; the destinations are listed here, in the same
    // order, because a URL is not copy. `#` marks a page not written yet.
    $menu = $page->t('nav.menu');
    $menuLinks = [
        ['href' => $page->route('people'), 'items' => [$page->route('details'), $page->route('relationships'), $page->route('timelineReminders')]],
        ['href' => $page->route('possessions'), 'items' => [$page->route('inventory'), $page->route('locations'), $page->route('maintenanceLoans')]],
        ['href' => $page->route('knowledge'), 'items' => [$page->route('notes'), $page->route('lists'), $page->route('folders')]],
    ];
    $spaceLinks = [
        $page->route('templates'),
        $page->route('vaults'),
        $page->route('sharing'),
        $page->route('languages'),
        $page->route('privacyFeatures'),
    ];

    // One identity colour per column, as the design draws it. Literal class
    // strings, so Tailwind's scanner finds them.
    $groupTones = [
        ['tile' => 'bg-identity-7/12 text-identity-7', 'icon' => 'text-identity-7'],
        ['tile' => 'bg-identity-1/12 text-identity-1', 'icon' => 'text-identity-1'],
        ['tile' => 'bg-identity-2/12 text-identity-2', 'icon' => 'text-identity-2'],
    ];

    // The plain links between the features menu and the resources menu.
    // `current` names the route keys that mark the link as the page being
    // read. The guides and the comparisons live in the resources menu after
    // them (_partials/resources-menu.blade.php), the blog is a plain link
    // after that, and the handbook, the documentation and contributing are
    // in the docs menu after the blog (_partials/docs-menu.blade.php).
    $navItems = [
        ['label' => $page->t('nav.pricing'), 'href' => $page->route('pricing'), 'current' => ['pricing']],
    ];

    $navLink = 'flex items-center gap-1 rounded-md px-2.5 py-2 text-base font-medium text-text-secondary no-underline transition-colors duration-150 ease-standard hover:bg-hover hover:text-text hover:no-underline aria-[current=page]:text-text';
@endphp

<header class="relative z-40 border-b border-border bg-canvas">
    {{-- `relative` is on this container rather than on the menu, so the open
         panel spans the header's width instead of the width of one button.
         The width and the side padding are the application's own docs
         header (erica, `components/docs/header.blade.php`): 1560px, 16px
         then 28px, so the two headers line up when a reader crosses from
         one to the other. Wider than the page below it, on purpose. --}}
    <div class="relative mx-auto flex min-h-15 w-full max-w-390 flex-wrap items-center gap-x-8 gap-y-2 px-4 max-lg:py-3 sm:px-7">
        <a href="{{ $home }}" class="flex items-center gap-2 text-text no-underline hover:text-text hover:no-underline">
            {{-- `width`/`height` are the SVG's intrinsic ratio, so the browser
                 reserves the right box before it loads; `w-6 h-auto` sizes it. --}}
            <img
                src="/assets/images/monica-panda-mark.svg"
                alt=""
                width="32"
                height="29"
                class="h-auto w-6 flex-none"
            >
            <span class="text-lede-sm font-semibold tracking-[-0.02em]">Monica</span>
        </a>

        <nav
            aria-label="{{ $page->t('nav.label') }}"
            class="flex min-w-0 flex-1 flex-wrap items-center gap-1 max-lg:order-3 max-lg:basis-full max-lg:-mx-2.5"
        >
            {{-- A native <details>, like the language menu: it opens on a click,
                 a tap or the keyboard with no script at all. app.js adds
                 closing it on Escape or a click elsewhere, and, because of
                 `data-menu-hover`, opening it when a mouse rests on it, by the
                 owner's decision. Hover is still not the only way in: a click,
                 a tap and the keyboard open it as before.

                 The panel pops open, as the award popovers on the homepage do,
                 by the owner's decision: it grows from 90% at the button's
                 corner with `ease-pop`. `starting:` is the style it transitions
                 from when <details> opens and renders it; closing is instant.
                 Off under `motion-reduce`. --}}
            <details data-menu data-menu-hover class="group/menu">
                <summary class="{{ $navLink }} cursor-pointer list-none group-open/menu:bg-hover group-open/menu:text-text [&::-webkit-details-marker]:hidden">
                    {{ $page->t('nav.features') }}
                    @include('_partials.icon', ['name' => 'chevron-down', 'size' => 14, 'class' => 'transition-transform duration-150 ease-standard group-open/menu:rotate-180'])
                </summary>

                <div class="absolute inset-x-4 top-full z-50 pt-2 sm:inset-x-7">
                    <div class="flex max-h-[calc(100dvh-140px)] origin-top-left flex-wrap overflow-y-auto rounded-lg border border-border bg-canvas shadow-pop transition-[opacity,scale] duration-300 ease-pop starting:scale-90 starting:opacity-0 motion-reduce:transition-none">
                        <div class="flex min-w-0 flex-[3_1_700px] flex-col">
                            {{-- Each column is a subgrid of the same five rows (heading,
                                 rule, three items), so a description that wraps to two
                                 lines in one column pushes the rule and the items down in
                                 all three, and they stay level across the menu. --}}
                            <div class="grid gap-2 px-5 pt-6 pb-5 sm:grid-cols-3 sm:gap-y-1">
                                @foreach ($menu['groups'] as $g => $group)
                                    <section class="flex min-w-0 flex-col gap-1 sm:row-span-5 sm:grid sm:grid-rows-subgrid">
                                        <a href="{{ $menuLinks[$g]['href'] }}" class="flex flex-col gap-2.5 rounded-lg p-3 text-text no-underline hover:bg-hover hover:text-text hover:no-underline">
                                            <span class="flex items-center gap-2.5">
                                                <span class="grid size-8 flex-none place-items-center rounded-md {{ $groupTones[$g]['tile'] }}">
                                                    @include('_partials.icon', ['name' => $group['icon'], 'size' => 18])
                                                </span>
                                                <span class="text-lede-sm font-semibold tracking-[-0.01em]">{{ $group['title'] }}</span>
                                                <span class="ml-auto text-text-muted">
                                                    @include('_partials.icon', ['name' => 'arrow-right', 'size' => 16])
                                                </span>
                                            </span>
                                            <span class="text-base leading-snug text-pretty text-text-secondary">{{ $group['body'] }}</span>
                                        </a>
                                        <div class="mx-3 my-1 h-px bg-border-subtle"></div>
                                        @foreach ($group['items'] as $i => $item)
                                            <a href="{{ $menuLinks[$g]['items'][$i] }}" class="flex gap-2.5 rounded-md px-3 py-2 text-text no-underline hover:bg-hover hover:text-text hover:no-underline">
                                                <span class="flex-none pt-px {{ $groupTones[$g]['icon'] }}">
                                                    @include('_partials.icon', ['name' => $item['icon']])
                                                </span>
                                                <span class="flex flex-col gap-0.5">
                                                    <span class="text-base font-medium">{{ $item['title'] }}</span>
                                                    <span class="text-xs text-text-muted">{{ $item['body'] }}</span>
                                                </span>
                                            </a>
                                        @endforeach
                                    </section>
                                @endforeach
                            </div>

                            <div class="mt-auto flex flex-wrap items-center gap-2 border-t border-border bg-surface-subtle px-8 py-3.5">
                                <span class="mr-3 text-caption font-semibold tracking-[0.08em] text-text-muted uppercase">{{ $menu['spaces']['label'] }}</span>
                                @foreach ($menu['spaces']['items'] as $s => $space)
                                    <a href="{{ $spaceLinks[$s] }}" class="flex items-center gap-1.5 rounded-md border border-border bg-canvas py-1.25 pr-2 pl-2.5 text-base font-medium text-text no-underline shadow-panel hover:border-border-strong hover:bg-hover hover:text-text hover:no-underline">
                                        @include('_partials.icon', ['name' => $space['icon'], 'size' => 15])
                                        {{ $space['title'] }}
                                        <span class="ml-0.5 text-text-muted">
                                            @include('_partials.icon', ['name' => 'chevron-right', 'size' => 14])
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Beside the columns when the panel has room, under them when
                             it has not. Under them, the card is as wide as the panel,
                             so its copy and its picture sit side by side rather than
                             stretching one above the other: both halves wrap on their
                             own width, with no breakpoint, because what decides it is
                             the panel's width and not the window's. --}}
                        <aside class="flex min-w-0 flex-[1_1_300px] flex-col border-border bg-surface-subtle p-6 max-lg:border-t lg:border-l">
                            <a href="{{ $page->route('mcpServer') }}" class="flex flex-1 flex-wrap content-between gap-4 rounded-lg border border-border bg-canvas p-5 text-text no-underline shadow-panel hover:border-border-strong hover:bg-hover hover:text-text hover:no-underline">
                                <span class="flex min-w-0 flex-[1_1_240px] flex-col gap-1.5">
                                    <span class="text-caption font-semibold tracking-[0.08em] text-text-muted uppercase">{{ $menu['assistant']['label'] }}</span>
                                    <span class="text-lede-sm leading-snug font-semibold tracking-[-0.015em] text-balance">{{ $menu['assistant']['title'] }}</span>
                                    <span class="text-base text-pretty text-text-secondary">{{ $menu['assistant']['body'] }}</span>
                                </span>
                                {{-- A picture of an exchange with an assistant, not a
                                     working chat, so it is read as one image. --}}
                                <span role="img" aria-label="{{ $menu['assistant']['question'] }} {{ $menu['assistant']['answer'] }}" class="flex min-w-0 flex-[1_1_240px] flex-col justify-center gap-2 rounded-md border border-border-subtle bg-surface-subtle p-3">
                                    <span aria-hidden="true" class="max-w-[85%] self-end rounded-lg bg-primary px-2.5 py-1.75 text-xs leading-snug text-on-primary">{{ $menu['assistant']['question'] }}</span>
                                    <span aria-hidden="true" class="max-w-[92%] self-start rounded-lg border border-border bg-canvas px-2.5 py-2 text-xs leading-snug text-text-soft">{{ $menu['assistant']['answer'] }}</span>
                                </span>
                                {{-- Always a row of its own, at the foot of the card. --}}
                                <span class="mt-auto flex basis-full items-center gap-1.5 text-base font-medium">
                                    {{ $menu['assistant']['cta'] }}
                                    @include('_partials.icon', ['name' => 'arrow-right', 'size' => 15])
                                </span>
                            </a>
                        </aside>
                    </div>
                </div>
            </details>

            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @if (in_array($page->page, $item['current'], true)) aria-current="page" @endif
                    class="{{ $navLink }}"
                >{{ $item['label'] }}</a>
            @endforeach

            @include('_partials.resources-menu')

            {{-- Between the resources and docs menus, as the design orders
                 them. A post is a blog page too. --}}
            <a
                href="{{ $page->route('blog') }}"
                @if (in_array($page->page, ['blog', 'post'], true)) aria-current="page" @endif
                class="{{ $navLink }}"
            >{{ $page->t('nav.blog') }}</a>

            @include('_partials.docs-menu')

            {{-- After the docs menu, the joke the homepage's button tells:
                 the sales page, about the sales team Monica does not have. --}}
            <a
                href="{{ $page->route('sales') }}"
                @if ($page->page === 'sales') aria-current="page" @endif
                class="{{ $navLink }}"
            >{{ $page->t('nav.sales') }}</a>
        </nav>

        <div class="flex items-center gap-2 max-lg:ml-auto">
            {{-- The star count, as laravel.com shows its own. The visible text
                 is only the number, so the label names the destination too,
                 and contains the number, so voice control finds it by what a
                 reader sees. `starCount` is fetched at build time by
                 bootstrap.php.

                 It and the theme button are left out below `sm`: on a phone
                 they push the two buttons onto a line of their own under the
                 logo in German and French. The footer has both a GitHub
                 button and a theme button at every width. --}}
            {{-- Each of the two icon buttons carries a tooltip naming what it
                 does (`_partials/tooltip`), on hover and on keyboard focus. --}}
            <div class="group relative max-sm:hidden">
                <a
                    href="{{ $page->links['github'] }}"
                    aria-label="{{ $page->t('nav.github', [':count' => $page->starCount]) }}"
                    aria-describedby="header-github-tip"
                    class="flex h-9 items-center gap-2 rounded-md px-2.5 text-base font-medium text-text-secondary no-underline transition-colors duration-150 ease-standard hover:bg-hover hover:text-text hover:no-underline"
                >
                    @include('_partials.github-mark', ['size' => 18])
                    <span>{{ $page->starCount }}</span>
                </a>
                @include('_partials.tooltip', ['id' => 'header-github-tip', 'text' => $page->t('nav.githubTip')])
            </div>
            {{-- Beside the stars, the same language menu as the footer's,
                 opening downwards. Left out below `sm` with its neighbours;
                 the footer's is there at every width. --}}
            @include('_partials.locale-picker', ['variant' => 'header', 'class' => 'max-sm:hidden'])
            <div class="group relative max-sm:hidden">
                @include('_partials.theme-toggle', ['class' => 'text-text-secondary hover:bg-hover hover:text-text', 'describedBy' => 'header-theme-tip'])
                @include('_partials.tooltip', ['id' => 'header-theme-tip', 'text' => $page->t('nav.themeTip')])
            </div>
            <a href="{{ $page->route('signIn') }}" class="mn-btn mn-btn-secondary no-underline hover:no-underline">
                {{ $page->t('nav.signIn') }}
            </a>
            <a href="{{ $page->links['getStarted'] }}" class="mn-btn mn-btn-primary no-underline hover:no-underline">{{ $page->t('nav.getStarted') }}</a>
        </div>
    </div>
</header>

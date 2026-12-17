{{--
    The blog index, shared by every locale template: every post of the
    language on one page, newest first. The last six months have a heading
    each and everything older sits under one, which `blogArchive()` in
    config.php works out. A page of full posts behind a pager used to be here;
    one list puts every post a click from the index instead of several.
--}}
@php
    // This locale's archive. The collections are one per language, so the name
    // is built from the locale.
    $posts = ${'posts_' . $page->lang()};
@endphp

<div class="mx-auto w-full max-w-marketing px-4 pt-12 pb-24 md:px-8">
    {{-- Stacked below sm, a row above it. Explicit breakpoints rather than
         flex-wrap: wrapping is decided from the lede's own width, and that
         sentence is long enough that the button would either sit on its own row
         at every width or squeeze the lede into a column beside it. --}}
    <div class="relative flex flex-col gap-4 border-b border-border pb-8 sm:flex-row sm:items-start sm:justify-between">
        {{-- The pandas' garden, standing on the rule under the heading: the
             picture's own ground line is its bottom edge, and it is pulled one
             pixel down to lie over the border. Decoration, so it has no alt
             text and no pointer events.

             Only from lg, where there is room beside the lede, and light mode
             only, because there is no night version yet: its grey line and
             black outlines would vanish into the dark page. --}}
        <div aria-hidden="true" class="pointer-events-none absolute right-0 -bottom-px hidden lg:block lg:w-110 xl:w-140 dark:hidden">
            <img src="/assets/images/blog-index/garden.webp" width="1596" height="338" alt="" decoding="async" class="block h-auto w-full">
        </div>

        <div class="min-w-0">
            <h1 class="text-display-md font-semibold">{{ $page->t('blog.title') }}</h1>
            <p class="mt-4 max-w-[56ch] text-lede-md leading-[1.6] text-text-secondary">{{ $page->t('blog.lede') }}</p>
        </div>

        {{-- The feed has always been in the head of every page, where only a
             reader extension finds it. This is the same URL, for everyone else.

             It leaves the site's own JavaScript alone on both counts, and
             neither attribute is decoration. Turbo swaps <body> on a same-origin
             click, and the target is an XML document rather than a page, so this
             is exactly the kind of link Turbo has no business handling.
             instant.page would prefetch it on hover, and the feed carries twenty
             full post bodies, so that is 70KB or so fetched for a pointer that
             merely swept past. --}}
        <a
            href="{{ $page->feedPath() }}"
            type="application/rss+xml"
            data-turbo="false"
            data-no-instant
            class="relative mn-btn mn-btn-secondary mn-btn-small no-underline hover:no-underline"
        >
            @include('_partials.icon', ['name' => 'rss', 'size' => 14])
            {{ $page->t('blog.rssFeed') }}
        </a>
    </div>

    <main class="mt-8">
        @foreach ($page->blogArchive($posts) as $group)
            @include('_partials.blog.archive-group', ['group' => $group])
        @endforeach
    </main>

    <aside class="mt-16 grid items-start gap-6 md:grid-cols-2">
        @include('_partials.blog.try-monica', ['body' => $page->t('blog.tryMonica.body')])
        @include('_partials.blog.open-source')
    </aside>
</div>

{{--
    One group of the blog index: a month inside the last six, or the single
    "Older posts" group after them. A heading, then one row per post.

    A row is one link over the whole row (date, title, reading time), so the
    target is large and a keyboard reader tabs once per post. The date has no
    year inside a month group, because the heading gives it; the older group's
    rows carry their own, since no heading does.

    The date's order of day, month and year is each language's own, so it is a
    pattern in lang/ and not something this template assembles.

    @include('_partials.blog.archive-group', ['group' => $group])
--}}
@php
    $months = $page->t('blog.months');
    $shortMonths = $page->t('blog.monthsShort');

    $heading = $group['older']
        ? $page->t('blog.olderPosts')
        : $page->t('blog.monthHeading', [':month' => $months[$group['month'] - 1], ':year' => $group['year']]);
@endphp

<section class="mt-10 first:mt-0">
    <h2 class="border-b border-border px-3 pb-3 text-micro font-medium tracking-[0.06em] text-text-muted uppercase">{{ $heading }}</h2>

    <ul class="flex flex-col">
        @foreach ($group['posts'] as $item)
            @php
                $iso = $item->isoDate();
                $label = $page->t($group['older'] ? 'blog.shortDateYear' : 'blog.shortDate', [
                    ':month' => $shortMonths[(int) substr($iso, 5, 2) - 1],
                    ':day' => (int) substr($iso, 8, 2),
                    ':year' => substr($iso, 0, 4),
                ]);
            @endphp
            <li data-archive-row class="border-b border-border-subtle">
                <a
                    href="{{ $page->postPath($item->slug) }}"
                    class="grid grid-cols-[7rem_minmax(0,1fr)] gap-x-4 gap-y-1 px-3 py-3 text-text no-underline transition-colors duration-150 ease-standard hover:bg-hover hover:no-underline sm:grid-cols-[9rem_minmax(0,1fr)_auto] sm:items-baseline"
                >
                    <time datetime="{{ $iso }}" class="font-mono text-mono text-text-muted">{{ $label }}</time>
                    <span class="text-body leading-[1.45] font-medium text-pretty">{{ $item->title }}</span>
                    <span class="col-start-2 font-mono text-mono text-text-muted sm:col-start-auto sm:text-right">{{ $page->t('blog.readingTime', [':count' => $item->readingMinutes()]) }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</section>

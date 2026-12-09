{{--
    A single guide: the Markdown file in source/_guides_<locale>/, drawn as
    the Guide Article design draws it.

    Its locale comes from its collection, as a post's does, so `t()`, the
    canonical and the hreflang cluster read it without knowing a collection is
    involved.

    The header carries the topic, the date, the reading time, the headline,
    the description, the byline and the guide's illustration. Under it, on a
    wide screen, three columns: the contents, which follow the reader down
    the page, the guide, and a column with the Monica panel and how much is
    left to read. On a narrower one the side columns go, and the contents
    are drawn once, after the introduction.

    The body is cut into its sections by `guideSections()` in config.php,
    which also recognises the "In Monica" section, the FAQ, the checklist,
    the tips and the closing by their shape. app.js moves the progress bars,
    marks the current section in the contents and counts the checklist; the
    page reads whole without it.
--}}
@php
    $page->checkFrontMatter();

    $icon = fn (string $name, int $size) => $__env->make('_partials.icon', ['name' => $name, 'size' => $size])->render();
    $mark = '<img src="/assets/images/monica-panda-mark.svg" alt="" width="32" height="29" loading="lazy">';

    $guide = $page->guideSections([
        'tip' => $icon('tasks', 18),
        'chevron' => $icon('chevron-down', 18),
        'monica' => $mark,
    ]);

    $date = $page->isoDate();
    $longDate = class_exists(IntlDateFormatter::class)
        ? (new IntlDateFormatter($page->languageTag(), IntlDateFormatter::LONG, IntlDateFormatter::NONE, 'UTC'))->format(new DateTimeImmutable($date))
        : $date;
    $minutes = $page->readingMinutes();

    // The topic chip, named as the Resources menu names it and drawn in the
    // guides index's tones, topic `i` taking tone `i`. Literal class
    // strings, so Tailwind's scanner finds them.
    $topicIndex = array_search($page->topic, $page->guideTopics->toArray(), true);
    $topic = $page->t('nav.resourcesMenu.guides.topics')[$topicIndex];
    $topicTones = ['text-identity-7', 'text-identity-2', 'text-identity-6', 'text-identity-1', 'text-identity-3'];
@endphp

@extends('_layouts.base')

@section('body')
    <div
        data-guide
        data-minutes="{{ $minutes }}"
        data-minutes-left="{{ $page->t('guide.minutesLeft') }}"
        data-finished="{{ $page->t('guide.finished') }}"
        data-progress="{{ $page->t('guide.progress') }}"
        data-checklist-done="{{ $page->t('guide.checklist.done') }}"
        class="overflow-x-clip"
    >
        {{-- How far down the guide the reader is, a hairline across the top
             of the window. Decorative: the same figure is written out beside
             the guide. --}}
        <div aria-hidden="true" class="pointer-events-none fixed inset-x-0 top-0 z-30 h-0.5">
            <div data-guide-bar class="h-full w-0 bg-text transition-[width] duration-150 ease-standard motion-reduce:transition-none"></div>
        </div>

        <header class="border-b border-border">
            <div class="mx-auto flex max-w-guide flex-wrap items-center gap-x-16 gap-y-12 px-4 pt-12 pb-12 md:px-8 md:pt-18 md:pb-16">
                <div class="max-w-[820px] min-w-0 flex-[1_1_560px]">
                    <div class="flex flex-wrap items-center gap-2.5 text-small text-text-muted tabular-nums">
                        <a href="{{ $page->route('guides') }}#{{ $page->topic }}" class="flex h-6.5 items-center gap-1.5 rounded-full border border-border bg-canvas px-2.5 font-medium text-text-soft no-underline hover:border-border-strong hover:text-text hover:no-underline">
                            <span class="flex {{ $topicTones[$topicIndex] }}">@include('_partials.icon', ['name' => $topic['icon'], 'size' => 14])</span>
                            {{ $topic['title'] }}
                        </a>
                        <time datetime="{{ $date }}">{{ $longDate }}</time>
                        <span aria-hidden="true" class="size-[3px] rounded-full bg-text-disabled"></span>
                        <span>{{ $page->t('blog.readingTime', [':count' => $minutes]) }}</span>
                    </div>

                    <h1 class="mt-6 text-display-lg leading-[1.05] font-semibold tracking-[-0.04em] text-balance md:text-display-xl md:leading-[1.02]">
                        {{ $page->title }}
                    </h1>

                    <p class="mt-6 max-w-[640px] text-lede-hero leading-[1.55] text-pretty text-text-secondary">
                        {{ $page->description }}
                    </p>

                    <div class="mt-8">
                        @include('_partials.blog.byline', ['post' => $page, 'size' => 'xl'])
                    </div>
                </div>

                @include('_partials.guide.illustration')
            </div>
        </header>

        <div class="mx-auto flex max-w-guide items-start justify-center gap-16 px-4 md:px-8">
            {{-- Sticky, but never taller than the window: a guide's contents
                 run long (twice as long in German), and a sticky column
                 taller than the window would keep its foot out of reach. Above
                 the "In Monica" band, which runs under it. --}}
            <aside aria-label="{{ $page->t('blog.onThisPage') }}" class="sticky top-0 z-10 hidden max-h-dvh w-58 flex-none overflow-y-auto pt-14 pb-8 wide:block">
                @include('_partials.guide.contents', ['contents' => $guide['contents'], 'narrow' => false])
            </aside>

            <article class="max-w-reading min-w-0 flex-auto pt-14 pb-24">
                {{-- One lightbox group across both halves, so the arrows in a
                     full-screen screenshot move through the whole guide. --}}
                <div data-lightbox-group>
                    <div class="mn-prose mn-prose-guide">{!! $guide['intro'] !!}</div>

                    @include('_partials.guide.contents', ['contents' => $guide['contents'], 'narrow' => true])

                    <div class="mn-prose mn-prose-guide">{!! $guide['body'] !!}</div>
                </div>

                <div class="mt-8 flex flex-wrap gap-2.5">
                    <a href="{{ $page->links['getStarted'] }}" class="mn-btn mn-btn-primary no-underline hover:no-underline">
                        {{ $page->t('blog.tryMonica.cta') }}
                        @include('_partials.icon', ['name' => 'arrow-right', 'size' => 15])
                    </a>
                    <a href="{{ $page->route('guides') }}" class="mn-btn mn-btn-secondary no-underline hover:no-underline">{{ $page->t('nav.resourcesMenu.guides.all') }}</a>
                </div>
            </article>

            <aside class="sticky top-0 z-10 hidden w-68 flex-none pt-14 wide:block">
                @include('_partials.blog.try-monica', ['body' => $page->t('guide.tryMonica')])

                {{-- The same figure as the bar across the top of the window,
                     in words. Hidden without JavaScript, which is what would
                     move it. --}}
                <div class="js-only mt-5 flex flex-col gap-2" aria-hidden="true">
                    <div class="flex justify-between text-xs text-text-muted tabular-nums">
                        <span data-guide-left>{{ $page->t('guide.minutesLeft', [':count' => $minutes]) }}</span>
                        <span data-guide-percent>{{ $page->t('guide.progress', [':count' => 0]) }}</span>
                    </div>
                    <div class="h-1 overflow-hidden rounded-xs bg-border-subtle">
                        <div data-guide-bar class="h-full w-0 rounded-xs bg-text"></div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    @include('_partials.blog.lightbox')
@endsection

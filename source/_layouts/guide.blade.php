{{--
    A single guide: the Markdown file in source/_guides_<locale>/, in the
    blog post's frame (see _layouts/post.blade.php), without the post's pager
    or copy-link: a guide is not part of the blog's archive.

    Its locale comes from its collection, as a post's does, so `t()`, the
    canonical and the hreflang cluster read it without knowing a collection is
    involved.

    A guide is long (ten numbered sections and an FAQ), so its contents are
    shown twice, from the same list: beside the body on a wide screen, and on
    a narrow one as a native <details> above it, closed, so the first thing a
    reader on a phone sees is still the guide.
--}}
@php
    $page->checkFrontMatter();

    // Headings get their ids here, as a post's do, so a heading and its entry
    // in the contents cannot disagree. Only the h2 are listed: they are the
    // guide's numbered sections, and the h3 under them would double the list.
    $contents = [];
    $used = [];
    $body = preg_replace_callback(
        '/<h([23])>(.*?)<\/h\1>/s',
        function ($match) use (&$contents, &$used) {
            $text = trim(html_entity_decode(strip_tags($match[2]), ENT_QUOTES, 'UTF-8'));
            $id = Illuminate\Support\Str::slug($text) ?: 'section';

            // Chinese and Russian headings slug to nothing or collide, so a
            // repeated id is numbered rather than shared.
            $used[$id] = ($used[$id] ?? 0) + 1;
            $id = $used[$id] > 1 || $id === 'section' ? "{$id}-{$used[$id]}" : $id;

            if ($match[1] === '2') {
                $contents[] = ['id' => $id, 'text' => $text];
            }

            return "<h{$match[1]} id=\"{$id}\">{$match[2]}</h{$match[1]}>";
        },
        // Not getContent(): bodyHtml() gives every screenshot its size and
        // its figure. See config.php.
        $page->bodyHtml(),
    );

    $date = $page->isoDate();
@endphp

@extends('_layouts.base')

@section('body')
    <div class="mx-auto w-full max-w-marketing px-4 pt-12 pb-24 md:px-8">
        <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-16">
            <article class="min-w-0">
                <div class="flex flex-wrap items-center gap-3 font-mono text-mono text-text-muted">
                    <span class="mn-badge mn-badge-neutral font-sans">{{ $page->t('guide.eyebrow') }}</span>
                    <time datetime="{{ $date }}">{{ $date }}</time>
                    <span aria-hidden="true">·</span>
                    <span>{{ $page->t('blog.readingTime', [':count' => $page->readingMinutes()]) }}</span>
                </div>

                <h1 class="mt-4 max-w-[22ch] text-display-md font-semibold text-pretty md:text-display-lg">
                    {{ $page->title }}
                </h1>

                <p class="mt-5 max-w-[56ch] text-lede text-text-secondary text-pretty">
                    {{ $page->description }}
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3 border-y border-border-subtle py-4">
                    @include('_partials.blog.byline', ['post' => $page, 'size' => 'lg'])
                </div>

                @include('_partials.guide.contents', ['contents' => $contents, 'narrow' => true])

                <div class="mn-prose mt-8" data-lightbox-group>{!! $body !!}</div>
            </article>

            {{-- Sticky, as a post's is, but never taller than the window: a
                 guide's contents run long (twice as long in German), and a
                 sticky column taller than the window would keep its foot out
                 of reach until the end of the guide. --}}
            <aside class="flex flex-col gap-6 lg:sticky lg:top-6 lg:max-h-[calc(100dvh-48px)] lg:overflow-y-auto">
                @include('_partials.guide.contents', ['contents' => $contents, 'narrow' => false])

                @include('_partials.blog.try-monica', ['body' => $page->t('guide.tryMonica')])
            </aside>
        </div>
    </div>

    @include('_partials.blog.lightbox')
@endsection

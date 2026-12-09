{{--
    The guides index: every guide of the page's language, under its topic.

    Read from the locale's collection, so a new guide reaches this page with
    nothing to edit here. The topics are `guideTopics` in config.php, named
    as the Resources menu names them; a topic with no
    guide yet is left out rather than shown empty.
--}}
@php
    $guides = ${'guides_' . $page->lang()};
    $topics = $page->t('nav.resourcesMenu.guides.topics');

    // One tone per topic, topic `i` taking tone `i`, shared with the chip on
    // each guide. The Resources menu draws its topics neutral. Literal class
    // strings, so Tailwind's scanner finds them.
    $topicTones = ['text-identity-7', 'text-identity-2', 'text-identity-6', 'text-identity-1', 'text-identity-3'];
@endphp

<div class="mx-auto w-full max-w-marketing px-4 pt-12 pb-24 md:px-8">
    <div class="border-b border-border pb-8">
        <h1 class="text-display-md font-semibold">{{ $page->t('guide.index.title') }}</h1>
        <p class="mt-4 max-w-[56ch] text-lede-md leading-[1.6] text-pretty text-text-secondary">{{ $page->t('guide.index.lede') }}</p>
    </div>

    <div class="mt-10 flex flex-col gap-12">
        @foreach ($page->guideTopics as $t => $topic)
            @php
                $items = $guides->where('topic', $topic);
            @endphp

            @continue($items->isEmpty())

            <section id="{{ $topic }}" aria-labelledby="{{ $topic }}-title" class="flex flex-col gap-4">
                <h2 id="{{ $topic }}-title" class="flex items-center gap-3 text-lede-sm font-semibold tracking-[-0.02em] text-text">
                    <span class="flex-none {{ $topicTones[$t] }}">
                        @include('_partials.icon', ['name' => $topics[$t]['icon'], 'size' => 18])
                    </span>
                    {{ $topics[$t]['title'] }}
                </h2>

                <ul class="grid list-none gap-4 p-0 md:grid-cols-2">
                    @foreach ($items as $guide)
                        {{-- The whole card is the link, through the title's
                             stretched ::after, so the Markdown copy gets the
                             title as the link and the description beside it,
                             rather than one long link of both. --}}
                        <li class="group relative flex flex-col gap-3 rounded-lg border border-border bg-card p-6 shadow-panel hover:border-border-strong">
                            <a
                                href="{{ $page->guidePath($guide->slug) }}"
                                class="text-lede-sm leading-snug font-semibold tracking-[-0.02em] text-pretty text-text no-underline after:absolute after:inset-0 after:rounded-lg hover:text-text hover:underline hover:underline-offset-4"
                            >{{ $guide->title }}</a><span class="block text-base leading-relaxed text-pretty text-text-secondary"><span class="sr-only">: </span>{{ $guide->description }}</span>
                            <p data-md-skip class="mt-auto pt-2 font-mono text-mono text-text-muted">
                                <time datetime="{{ $guide->isoDate() }}">{{ $guide->isoDate() }}</time>
                                <span aria-hidden="true">·</span>
                                {{ $page->t('blog.readingTime', [':count' => $guide->readingMinutes()]) }}
                            </p>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</div>

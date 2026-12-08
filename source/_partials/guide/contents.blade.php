{{--
    A guide's contents: its h2, each a link to its own heading.

    Drawn twice by _layouts/guide.blade.php from the same list. `narrow` is
    the copy above the body on a phone or a tablet, a native <details>,
    closed, so it costs one line until a reader asks for it. The other is the
    list beside the body on a wide screen, as a post's "On this page" is.
    Each copy is hidden where the other shows, so a screen reader meets one.

    Both are left out of the page's Markdown copy, which is written from the
    source file and has the headings themselves.

    @include('_partials.guide.contents', ['contents' => $contents, 'narrow' => true])
--}}
@php
    $label = $page->t('blog.onThisPage');
    $link = 'text-small leading-[1.45] text-text-secondary no-underline hover:text-text hover:underline hover:underline-offset-2';
@endphp

@if (count($contents) > 1)
    @if ($narrow)
        <details class="group/contents mt-6 rounded-lg border border-border bg-canvas lg:hidden">
            <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-3 px-4 text-small font-medium text-text [&::-webkit-details-marker]:hidden">
                {{ $label }}
                @include('_partials.icon', ['name' => 'chevron-down', 'size' => 14, 'class' => 'text-text-muted transition-transform duration-150 ease-standard group-open/contents:rotate-180 motion-reduce:transition-none'])
            </summary>
            <nav aria-label="{{ $label }}" class="flex flex-col gap-2.5 border-t border-border-subtle px-4 pt-3 pb-4">
                @foreach ($contents as $heading)
                    <a href="#{{ $heading['id'] }}" class="{{ $link }}">{{ $heading['text'] }}</a>
                @endforeach
            </nav>
        </details>
    @else
        <nav aria-label="{{ $label }}" class="flex flex-col gap-3 max-lg:hidden">
            <h2 class="text-micro font-medium tracking-[0.06em] text-text-muted uppercase">{{ $label }}</h2>
            <div class="flex flex-col gap-2 border-l border-border pl-3">
                @foreach ($contents as $heading)
                    <a href="#{{ $heading['id'] }}" class="{{ $link }}">{{ $heading['text'] }}</a>
                @endforeach
            </div>
        </nav>
    @endif
@endif

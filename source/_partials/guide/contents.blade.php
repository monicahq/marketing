{{--
    A guide's contents: its h2, each a link to its own heading, the section's
    number drawn apart from its words.

    Drawn twice by _layouts/guide.blade.php from the same list. The wide one
    sits in the column beside the guide, and app.js marks the section being
    read (`data-active`, with `aria-current`). The narrow one sits after the
    introduction on a screen too narrow for that column. Each copy is hidden
    where the other shows, so a screen reader meets one.

    Both are left out of the page's Markdown copy, which is written from the
    source file and has the headings themselves.

    @include('_partials.guide.contents', ['contents' => $contents, 'narrow' => true])
--}}
@php
    $label = $page->t('blog.onThisPage');
@endphp

@if (count($contents) > 1)
    @if ($narrow)
        <nav aria-label="{{ $label }}" class="mt-10 rounded-lg border border-border bg-surface-subtle px-6 py-5 wide:hidden">
            <p class="mb-2.5 text-micro font-semibold tracking-[0.08em] text-text-muted uppercase">{{ $label }}</p>
            <ol class="m-0 flex list-none flex-col gap-1.5 p-0">
                @foreach ($contents as $heading)
                    <li>
                        <a href="#{{ $heading['id'] }}" class="flex gap-2 text-body leading-normal text-text-soft no-underline hover:text-text hover:underline hover:underline-offset-2">
                            <span class="min-w-4.5 flex-none text-text-muted tabular-nums">{{ $heading['number'] }}</span>
                            <span>{{ $heading['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </nav>
    @else
        <p class="mb-3.5 text-micro font-semibold tracking-[0.08em] text-text-muted uppercase">{{ $label }}</p>
        <ol class="m-0 flex list-none flex-col border-l border-border p-0">
            @foreach ($contents as $heading)
                <li>
                    <a
                        href="#{{ $heading['id'] }}"
                        data-guide-link
                        class="-ml-px flex gap-2 border-l border-transparent py-1.5 pl-3.5 text-small leading-[1.45] text-text-muted no-underline transition-colors duration-150 ease-standard hover:text-text hover:no-underline data-active:border-text data-active:font-medium data-active:text-text motion-reduce:transition-none"
                    >
                        <span class="min-w-4 flex-none tabular-nums">{{ $heading['number'] }}</span>
                        <span>{{ $heading['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ol>
    @endif
@endif

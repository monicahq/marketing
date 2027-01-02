{{--
    Who has written about Monica: the editor's list of
    source/_press/selections.json, each name leading to what it published. An
    empty list hides the section.

    Names stand as text, because a logo needs its owner's permission. Nothing
    here may call them partners, customers or people who recommend Monica.
--}}
@php
    $copy = $page->t('home.press');
    $selection = $page->press()->selection('homepage');
    // Rounded down to the ten, since the "+" promises at least this many.
    $count = intdiv(count($page->press()->mentions), 10) * 10;
@endphp
@if ($selection)
    <section class="px-4 py-24 md:px-6" aria-labelledby="press">
        <div class="mx-auto flex max-w-page animate-appear flex-col items-center gap-10 text-center">
            <div class="flex max-w-[640px] flex-col items-center gap-4">
                <h2 id="press" class="text-display-pricing font-semibold text-balance text-text">{{ $copy['title'] }}</h2>
                <p class="text-copy-lg text-text-secondary text-pretty">{{ $copy['body'] }}</p>
            </div>
            <ul class="flex flex-wrap items-baseline justify-center gap-x-10 gap-y-5">
                @foreach ($selection as $mention)
                    <li><a href="{{ $mention['url'] }}" @if ($mention['rel']) rel="{{ $mention['rel'] }}" @endif class="text-heading-sm font-semibold text-text-muted no-underline transition-colors duration-150 ease-standard hover:text-text hover:no-underline">{{ $mention['source'] }}</a></li>
                @endforeach
            </ul>
            <p class="flex flex-wrap items-baseline justify-center gap-x-4 gap-y-1 text-copy text-text-secondary">
                <span class="tabular-nums">{{ strtr($copy['count'], [':count' => $count]) }}</span>
                <a href="{{ $page->route('press') }}" class="text-text underline decoration-border-strong underline-offset-[3px] transition-colors duration-150 ease-standard hover:decoration-text">{{ $copy['link'] }}</a>
            </p>
        </div>
    </section>
@endif

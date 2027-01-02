{{--
    The press kit. Every file is one the site already uses, so the kit cannot
    fall behind it. The screenshots are the demo vault's.
--}}
@php
    $kit = $page->t('press.kit');
    $inline = fn (string $href, string $text) => '<a href="' . e($href) . '" class="' . $link . '">' . e($text) . '</a>';
    $lede = strtr(e($kit['lede']), [':link' => $inline($page->route('support'), $kit['contact'])]);
    $history = strtr(e($kit['historyText']), [
        ':story' => $inline($page->route('about'), $kit['story']),
        ':team' => $inline($page->route('team'), $kit['team']),
    ]);

    $screenshot = '/assets/images/blog/2026-12-08-keep-in-touch-dashboard.webp';
    $files = [
        'logo' => ['SVG' => '/assets/images/monica-panda-mark.svg', 'JPEG' => '/assets/images/monica-panda-mark.jpg'],
        'pandas' => [$kit['day'] => '/assets/images/home/meadow-day.webp', $kit['night'] => '/assets/images/home/meadow-night.webp'],
        'screenshots' => [$kit['dashboard'] => $screenshot, $kit['list'] => '/assets/images/blog/2026-12-17-smart-lists-editor.webp'],
    ];

    $title = 'text-copy font-semibold text-text';
    $text = 'mt-2 text-copy text-text-secondary text-pretty';
@endphp
<section class="px-4 py-section-sm md:px-8 lg:pb-section" aria-labelledby="kit">
    <div class="mx-auto w-full max-w-page">
        <h2 id="kit" tabindex="-1" class="{{ $heading }}">{{ $kit['title'] }}</h2>
        <p class="mt-2 max-w-[60ch] text-copy text-text-secondary">{!! $lede !!}</p>

        <div class="mt-8 grid gap-x-12 gap-y-10 lg:grid-cols-2">
            <div class="flex flex-col gap-7">
                <div>
                    <h3 class="{{ $title }}">{{ $kit['short'] }}</h3>
                    <p class="{{ $text }}">{{ $page->t('meta.home.description') }}</p>
                </div>
                <div>
                    <h3 class="{{ $title }}">{{ $kit['long'] }}</h3>
                    <p class="{{ $text }}">{{ $kit['longText'] }}</p>
                </div>
                <div>
                    <h3 class="{{ $title }}">{{ $kit['history'] }}</h3>
                    <p class="{{ $text }}">{!! $history !!}</p>
                </div>
            </div>

            <div>
                <h3 class="{{ $title }}">{{ $kit['files'] }}</h3>
                <div class="mt-3 grid grid-cols-[minmax(0,1fr)_minmax(0,2fr)] gap-4">
                    <div class="grid place-items-center rounded-lg border border-border bg-surface-subtle p-5"><img src="/assets/images/monica-panda-mark.svg" alt="{{ $kit['logoAlt'] }}" width="32" height="29" loading="lazy" decoding="async" class="h-auto w-full max-w-24"></div>
                    @php $size = $page->imageSize($screenshot); @endphp
                    <img src="{{ $screenshot }}" alt="{{ $kit['screenshotAlt'] }}" width="{{ $size['width'] }}" height="{{ $size['height'] }}" loading="lazy" decoding="async" class="block h-auto w-full rounded-lg border border-border">
                </div>
                <ul class="mt-4 border-t border-border">
                    @foreach ($files as $name => $formats)
                        <li class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-b border-border-subtle py-3">
                            <span class="text-body font-medium text-text">{{ $kit[$name] }}</span>
                            <span class="flex flex-wrap gap-2">
                                @foreach ($formats as $label => $file)
                                    <a href="{{ $file }}" download aria-label="{{ $label }}, {{ $kit[$name] }}" class="mn-btn mn-btn-secondary mn-btn-small no-underline hover:no-underline">@include('_partials.icon', ['name' => 'download', 'size' => 14]) {{ $label }}</a>
                                @endforeach
                            </span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-4 text-small text-text-muted text-pretty">{{ $kit['terms'] }}</p>
            </div>
        </div>
    </div>
</section>

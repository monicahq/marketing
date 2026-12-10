@php
    $copy = $page->t('vcardViewer');

    // Shared by every section, as on the converters' pages.
    $container = 'mx-auto w-full max-w-[1088px] px-4 md:px-6';
    $eyebrow = 'text-caption font-medium tracking-[0.08em] text-text-muted uppercase';
    $sectionTitle = 'text-display-section font-semibold text-balance';
    $paragraph = 'text-copy-lg text-text-secondary text-pretty';
@endphp

<div class="{{ $container }}">
    @include('_partials.vcard-viewer.hero')
    @include('_partials.vcard-viewer.viewer')
    <noscript><p class="mt-4 text-body text-text-secondary">{{ $copy['noscript'] }}</p></noscript>
</div>

@include('_partials.vcard-viewer.how')
@include('_partials.vcard-viewer.cta')
@include('_partials.vcard-viewer.tools')
@include('_partials.faq', ['title' => $copy['faq']['title'], 'items' => $copy['faq']['items'], 'container' => 'max-w-[1088px] px-4 md:px-6'])

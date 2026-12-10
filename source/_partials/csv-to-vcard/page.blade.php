@php
    $copy = $page->t('csvToVcard');

    // Shared by every section, as on the first converter's page.
    $container = 'mx-auto w-full max-w-[1088px] px-4 md:px-6';
    $eyebrow = 'text-caption font-medium tracking-[0.08em] text-text-muted uppercase';
    $sectionTitle = 'text-display-section font-semibold text-balance';
    $paragraph = 'text-copy-lg text-text-secondary text-pretty';
    $heading = 'text-[15px] font-semibold tracking-[-0.01em] text-text';
    $note = 'text-small text-text-muted text-pretty';
    $select = 'h-9 w-full min-w-0 rounded-md border border-border bg-canvas px-2.5 text-[13.5px] text-text focus:border-focus focus:outline-2 focus:outline-offset-1 focus:outline-focus pointer-coarse:h-11';
@endphp

<div class="{{ $container }}">
    @include('_partials.csv-to-vcard.hero')
    @include('_partials.csv-to-vcard.converter')
</div>

@include('_partials.csv-to-vcard.how')
@include('_partials.csv-to-vcard.example')
@include('_partials.csv-to-vcard.privacy')
@include('_partials.faq', ['title' => $copy['faq']['title'], 'items' => $copy['faq']['items'], 'container' => 'max-w-[1088px] px-4 md:px-6'])
@include('_partials.tool-related', ['related' => $copy['related'], 'route' => 'vcardToCsv'])
@include('_partials.tool-related', ['related' => $copy['viewer'], 'route' => 'vcardViewer', 'id' => 'tool-viewer'])
@include('_partials.tool-related', ['related' => $copy['merger'], 'route' => 'vcardMerger', 'id' => 'tool-merger'])

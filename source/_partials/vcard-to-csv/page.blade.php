@php
    $copy = $page->t('vcardToCsv');

    // Shared by every section. The page is narrower than the feature pages
    // (1088px, as the design draws it), because the converter is a tool to
    // use rather than a story to scroll.
    $container = 'mx-auto w-full max-w-[1088px] px-4 md:px-6';
    $eyebrow = 'text-caption font-medium tracking-[0.08em] text-text-muted uppercase';
    $sectionTitle = 'text-display-section font-semibold text-balance';
    $paragraph = 'text-copy-lg text-text-secondary text-pretty';
    $heading = 'text-[15px] font-semibold tracking-[-0.01em] text-text';
    $note = 'text-small text-text-muted text-pretty';
@endphp

<div class="{{ $container }}">
    @include('_partials.vcard-to-csv.hero')
    @include('_partials.vcard-to-csv.converter')
</div>

@include('_partials.vcard-to-csv.how')
@include('_partials.vcard-to-csv.formats')
@include('_partials.vcard-to-csv.privacy')
@include('_partials.faq', ['title' => $copy['faq']['title'], 'items' => $copy['faq']['items'], 'container' => 'max-w-[1088px] px-4 md:px-6'])
@include('_partials.tool-related', ['related' => $copy['related'], 'route' => 'csvToVcard'])
@include('_partials.tool-related', ['related' => $copy['viewer'], 'route' => 'vcardViewer', 'id' => 'tool-viewer'])
@include('_partials.tool-related', ['related' => $copy['merger'], 'route' => 'vcardMerger', 'id' => 'tool-merger'])

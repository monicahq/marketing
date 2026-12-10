@php
    $raw = $viewer['raw'];
@endphp

{{-- The record's text exactly as it is in the file, decoded. A long one is
     cut for the page, and copied whole. --}}
<div id="viewer-panel-raw" role="tabpanel" aria-labelledby="viewer-tab-raw" x-show="tab === 'raw'" style="display: none">
    <div class="mb-2.5 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
        <div>
            <p class="text-[13.5px] font-semibold text-text">{{ $raw['title'] }}</p>
            <p class="text-small text-text-muted" x-text="t('raw.meta', { encoding: sources.find((source) => source.id === detail.sourceId)?.encoding ?? '' })"></p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <label class="flex cursor-pointer items-center gap-2 text-[13px] text-text">
                <input type="checkbox" class="mn-checkbox" x-model="wrap">{{ $raw['wrap'] }}
            </label>
            <button type="button" class="mn-btn mn-btn-secondary mn-btn-small" x-on:click="copyRaw()">{{ $raw['copy'] }}</button>
        </div>
    </div>
    <pre
        tabindex="0"
        aria-label="{{ $raw['label'] }}"
        class="m-0 max-h-110 overflow-auto rounded-lg border border-border bg-surface px-4 py-3.5 font-mono text-[12.5px] leading-[1.7] text-text-soft"
        x-bind:class="wrap ? 'whitespace-pre-wrap [overflow-wrap:anywhere]' : 'whitespace-pre'"
        x-text="rawText()"
    ></pre>
    <div x-show="rawTruncated()" class="mt-2.5 flex flex-wrap items-center justify-between gap-2 text-small text-text-muted">
        <span x-text="t('raw.truncated', { shown: number(detail.raw.length), total: number(detail.rawLength) })"></span>
        <button type="button" class="mn-btn mn-btn-ghost mn-btn-small" x-on:click="expandRaw()">{{ $raw['expand'] }}</button>
    </div>
</div>

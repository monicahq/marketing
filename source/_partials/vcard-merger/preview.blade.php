@php
    $preview = $merger['preview'];
@endphp

{{-- The contacts, in the order they will be written. Search narrows only
     this list: every readable contact is in the file whatever it says. --}}
<div class="p-4 md:p-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <h3 class="{{ $heading }}">{{ $preview['title'] }}</h3>
            <p class="mt-0.5 text-small text-text-muted" x-text="previewLabel()"></p>
        </div>
        <div class="w-full max-w-80">
            <label for="merger-preview-search" class="mn-sr">{{ $preview['search'] }}</label>
            <div class="relative">
                <span aria-hidden="true" class="pointer-events-none absolute top-1/2 left-3 flex -translate-y-1/2 text-text-muted">@include('_partials.icon', ['name' => 'search', 'size' => 15])</span>
                <input id="merger-preview-search" type="search" class="mn-control pl-9" placeholder="{{ $preview['placeholder'] }}" aria-describedby="merger-preview-help" x-model="query" x-on:input="searched()">
            </div>
        </div>
    </div>
    <p id="merger-preview-help" class="mt-2 text-xs text-text-muted">{{ $preview['help'] }}</p>

    <ol class="m-0 mt-3 flex list-none flex-col overflow-hidden rounded-md border border-border p-0" aria-label="{{ $preview['label'] }}" x-show="rows.length > 0">
        <template x-for="row in rows" x-bind:key="row.id">
            <li class="flex items-center gap-3 border-b border-border-subtle px-3 py-2 last:border-b-0">
                <span class="w-8 flex-none text-right font-mono text-xs text-text-muted" x-text="number(row.position)"></span>
                <span aria-hidden="true" class="grid size-7 flex-none place-items-center rounded-full bg-surface-muted text-[11px] font-semibold text-text-soft" x-text="row.initials"></span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13.5px] font-medium" x-bind:class="row.name === '' ? 'text-text-muted italic' : 'text-text'" x-text="row.name || t('preview.unnamed')"></p>
                    <p class="truncate text-xs text-text-muted" x-text="row.secondary || t('preview.nothing')"></p>
                </div>
                <span class="hidden max-w-50 truncate text-xs text-text-muted sm:block" x-text="row.source"></span>
                <span class="flex w-4 flex-none text-warning">
                    <template x-if="row.warned"><span class="flex" role="img" aria-label="{{ $preview['warned'] }}" title="{{ $preview['warned'] }}">@include('_partials.icon', ['name' => 'info', 'size' => 15])</span></template>
                </span>
            </li>
        </template>
    </ol>
    <button type="button" class="mn-btn mn-btn-secondary mn-btn-small mt-3" x-show="rows.length < matched" x-on:click="showMore()" x-text="moreLabel()"></button>

    <div class="mt-3 rounded-md border border-dashed border-border-strong px-5 py-8 text-center" x-show="query.trim() !== '' && matched === 0 && total > 0">
        <p class="text-body font-semibold text-text">{{ $preview['noMatch'] }}</p>
        <p class="mt-1 text-small text-text-secondary [overflow-wrap:anywhere]" x-text="noMatchBody()"></p>
        <button type="button" class="mn-btn mn-btn-secondary mn-btn-small mt-3" x-on:click="clearSearch()">{{ $preview['clear'] }}</button>
    </div>
</div>

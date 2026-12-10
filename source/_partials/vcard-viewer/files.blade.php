{{-- The summary bar and, under it, the files opened. Removing a file only
     takes it out of the viewer: the reader's own file is never touched. --}}
<div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-3 border-b border-border px-4 py-3.5">
    <div class="min-w-0">
        <p class="text-[15px] font-semibold tracking-[-0.01em] text-text" x-text="summaryTitle()"></p>
        <p class="text-small text-text-muted" x-text="summaryMeta()"></p>
    </div>
    <div class="flex flex-wrap items-center gap-1.5">
        <button type="button" class="{{ $ghost }}" x-bind:aria-expanded="filesOpen" aria-controls="viewer-files" x-on:click="filesOpen = !filesOpen">
            <span class="flex transition-transform duration-150" x-bind:class="filesOpen ? 'rotate-90' : ''">@include('_partials.icon', ['name' => 'chevron-right', 'size' => 15])</span>
            <span x-text="filesOpen ? t('summary.hideFiles') : t('summary.showFiles')">{{ $viewer['summary']['showFiles'] }}</span>
        </button>
        <button type="button" class="mn-btn mn-btn-secondary mn-btn-small" x-on:click="browse()">@include('_partials.icon', ['name' => 'plus', 'size' => 15]){{ $viewer['summary']['add'] }}</button>
        <button type="button" class="mn-btn mn-btn-ghost mn-btn-small" x-on:click="clear()">{{ $viewer['summary']['clear'] }}</button>
    </div>
</div>

<div id="viewer-files" x-show="filesOpen" style="display: none" class="border-b border-border bg-surface">
    <ul class="m-0 list-none py-1.5">
        <template x-for="source in sources" x-bind:key="source.id">
            <li class="flex flex-wrap items-center gap-x-3.5 gap-y-2.5 px-4 py-2">
                <div aria-hidden="true" class="grid size-8 flex-none place-items-center rounded-md border border-border bg-canvas text-text-soft">@include('_partials.icon', ['name' => 'file', 'size' => 15])</div>
                <div class="min-w-0 flex-[1_1_200px]">
                    <p class="text-[13.5px] font-semibold text-text [overflow-wrap:anywhere]" x-text="source.name"></p>
                    <p class="text-small text-text-muted" x-text="fileMeta(source)"></p>
                    <template x-for="note in sourceNotes(source)">
                        <p class="text-small text-text-secondary" x-text="note"></p>
                    </template>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span x-show="source.failed && source.records === 0" class="mn-badge mn-badge-danger">{{ $viewer['summary']['noRecords'] }}</span>
                    <span x-show="source.failure === 'too-many-contacts'" class="mn-badge mn-badge-warning">{{ $viewer['summary']['overLimit'] }}</span>
                    <span x-show="source.unreadable > 0" class="mn-badge mn-badge-warning" x-text="n('summary.unreadable', source.unreadable)"></span>
                    <span x-show="source.withIssues > 0" class="mn-badge mn-badge-neutral" x-text="n('summary.withIssues', source.withIssues)"></span>
                    <button
                        type="button"
                        class="grid size-8 place-items-center rounded-md text-text-muted hover:bg-hover hover:text-text pointer-coarse:size-11"
                        x-bind:aria-label="t('summary.remove', { name: source.name })"
                        x-on:click="remove(source)"
                    >@include('_partials.icon', ['name' => 'close', 'size' => 15])</button>
                </div>
            </li>
        </template>
    </ul>
    <p class="flex items-center gap-2 px-4 pb-3.5 text-small text-text-muted">@include('_partials.icon', ['name' => 'lock', 'size' => 15]){{ $viewer['summary']['fileNote'] }}</p>
</div>

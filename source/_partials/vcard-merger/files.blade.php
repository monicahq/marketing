@php
    $files = $merger['files'];
@endphp

{{-- The files, in the order they are combined. A row moves by dragging it
     or with its two arrow buttons, which are the keyboard's way. --}}
<div class="border-b border-border p-4 md:p-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <h3 class="{{ $heading }}">{{ $files['title'] }}</h3>
            <p class="mt-0.5 text-small text-text-muted">{{ $files['help'] }}</p>
        </div>
        <div class="flex items-center gap-1" x-show="!confirmClear">
            <button type="button" class="{{ $ghost }}" x-on:click="browse()" x-bind:disabled="phase === 'building'">@include('_partials.icon', ['name' => 'plus', 'size' => 15]){{ $files['add'] }}</button>
            <button type="button" class="{{ $ghost }}" data-clear x-on:click="askClear()" x-bind:disabled="phase === 'building'">{{ $files['clear'] }}</button>
        </div>
        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="{{ $files['confirmLabel'] }}" x-show="confirmClear" style="display: none">
            <p class="text-small text-text" x-text="n('files.clearQuestion', sources.length)"></p>
            <button type="button" class="mn-btn mn-btn-small mn-btn-danger" data-clear-confirm x-on:click="clear()">{{ $files['clearConfirm'] }}</button>
            <button type="button" class="mn-btn mn-btn-small mn-btn-secondary" x-on:click="keepFiles()">{{ $files['keep'] }}</button>
        </div>
    </div>

    <ol class="m-0 mt-4 flex list-none flex-col overflow-hidden rounded-md border border-border p-0">
        <template x-for="(source, index) in sources" x-bind:key="source.id">
            <li
                class="border-b border-border last:border-b-0"
                x-bind:data-file="source.id"
                x-bind:class="overId === source.id && dragId !== source.id ? 'bg-hover' : 'bg-canvas'"
                x-on:dragover.prevent="rowDragOver(source)"
                x-on:drop.prevent.stop="rowDrop(source)"
            >
                <div class="flex items-center gap-2 px-2 py-2.5 md:gap-3 md:px-3">
                    <span
                        class="hidden cursor-grab text-text-muted md:flex"
                        draggable="true"
                        title="{{ $files['drag'] }}"
                        aria-hidden="true"
                        x-on:dragstart="rowDragStart($event, source)"
                        x-on:dragend="rowDragEnd()"
                    >@include('_partials.icon', ['name' => 'grip', 'size' => 16])</span>
                    <span aria-hidden="true" class="w-5 flex-none text-center font-mono text-xs text-text-muted" x-text="index + 1"></span>
                    <span aria-hidden="true" class="grid size-8 flex-none place-items-center rounded-md border border-border bg-surface text-text-soft">@include('_partials.icon', ['name' => 'file', 'size' => 15])</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13.5px] font-semibold text-text" x-text="source.name"></p>
                        <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1">
                            <p class="text-xs text-text-muted" x-text="fileMeta(source)"></p>
                            <span class="mn-badge mn-badge-danger" x-show="source.failed">{{ $files['failed'] }}</span>
                            <span class="mn-badge mn-badge-warning" x-show="source.leftOut > 0" x-text="n('files.leftOut', source.leftOut)"></span>
                            <span class="mn-badge mn-badge-neutral" x-show="source.withWarnings > 0" x-text="n('files.warnings', source.withWarnings)"></span>
                            <span class="mn-badge mn-badge-info" x-show="isRepeat(source)" x-bind:title="t('files.repeatNote')">{{ $files['repeat'] }}</span>
                        </div>
                    </div>
                    <button type="button" class="{{ $ghost }} hidden sm:inline-flex" x-bind:aria-expanded="open.includes(source.id)" x-bind:aria-controls="`merger-details-${source.id}`" x-on:click="toggleDetails(source)">
                        {{ $files['details'] }}
                        <span class="flex transition-transform" x-bind:class="open.includes(source.id) ? 'rotate-180' : ''">@include('_partials.icon', ['name' => 'chevron-down', 'size' => 14])</span>
                    </button>
                    <div class="flex flex-none items-center">
                        <button type="button" class="{{ $icon }}" data-move="up" x-bind:aria-label="t('files.up', { name: source.name })" x-bind:disabled="index === 0 || phase === 'building'" x-on:click="move(source, -1)"><span class="flex rotate-180">@include('_partials.icon', ['name' => 'chevron-down', 'size' => 16])</span></button>
                        <button type="button" class="{{ $icon }}" data-move="down" x-bind:aria-label="t('files.down', { name: source.name })" x-bind:disabled="index === sources.length - 1 || phase === 'building'" x-on:click="move(source, 1)">@include('_partials.icon', ['name' => 'chevron-down', 'size' => 16])</button>
                        <button type="button" class="{{ $icon }}" data-remove x-bind:aria-label="t('files.remove', { name: source.name })" x-bind:disabled="phase === 'building'" x-on:click="remove(source)">@include('_partials.icon', ['name' => 'close', 'size' => 16])</button>
                    </div>
                </div>
                <button type="button" class="{{ $ghost }} mx-2 mb-2 sm:hidden" x-bind:aria-expanded="open.includes(source.id)" x-bind:aria-controls="`merger-details-${source.id}`" x-on:click="toggleDetails(source)">{{ $files['details'] }}</button>

                {{-- Details: where the file stands, and every record that is left out or warned about. --}}
                <div x-bind:id="`merger-details-${source.id}`" x-show="open.includes(source.id)" class="border-t border-border-subtle bg-surface-subtle px-4 py-3.5">
                    <dl class="grid grid-cols-[repeat(auto-fit,minmax(120px,1fr))] gap-3">
                        <template x-for="item in details(source)" x-bind:key="item.label">
                            <div>
                                <dt class="text-xs text-text-muted" x-text="item.label"></dt>
                                <dd class="text-[13px] font-medium text-text" x-text="item.value"></dd>
                            </div>
                        </template>
                    </dl>
                    <p class="mt-3 text-xs text-text-muted" x-show="isRepeat(source)" x-text="t('files.repeatNote')"></p>
                    <ul class="m-0 mt-3 flex list-none flex-col gap-1.5 p-0" x-show="source.issues.length > 0">
                        <template x-for="issue in source.issues" x-bind:key="`${issue.ordinal}-${issue.kind}`">
                            <li class="flex flex-wrap items-baseline gap-x-2 text-[13px]">
                                <span class="mn-badge" x-bind:class="issue.kind === 'left-out' ? 'mn-badge-warning' : 'mn-badge-neutral'" x-text="issueKind(issue)"></span>
                                <span class="font-medium text-text" x-text="issueWhere(issue)"></span>
                                <span class="text-text-secondary" x-text="issueText(issue)"></span>
                            </li>
                        </template>
                    </ul>
                    <p class="mt-1.5 text-xs text-text-muted" x-show="issueMore(source) !== ''" x-text="issueMore(source)"></p>
                </div>
            </li>
        </template>
        <li class="bg-surface-subtle">
            <button type="button" data-add-more class="flex w-full items-center justify-center gap-2 px-3 py-3 text-[13px] font-medium text-text-secondary hover:bg-hover hover:text-text disabled:pointer-events-none" x-bind:disabled="phase === 'building'" x-on:click="browse()">@include('_partials.icon', ['name' => 'plus', 'size' => 15]){{ $files['addMore'] }}</button>
        </li>
    </ol>
    <p class="mt-2.5 text-xs text-text-muted">{{ $files['note'] }}</p>
</div>

{{-- The files in the batch, each with what was read from it. --}}
<div class="flex flex-wrap items-center justify-between gap-3 border-b border-border px-5 py-4">
    <div>
        <h3 class="{{ $heading }}">{{ $converter['files']['title'] }}</h3>
        <p class="mt-0.5 text-[13px] text-text-muted" x-text="filesSummary()"></p>
    </div>
    <div class="flex gap-2">
        <button type="button" class="mn-btn mn-btn-secondary mn-btn-small pointer-coarse:min-h-11" x-on:click="browse()">@include('_partials.icon', ['name' => 'plus', 'size' => 15]){{ $converter['files']['add'] }}</button>
        <button type="button" class="mn-btn mn-btn-ghost mn-btn-small pointer-coarse:min-h-11" x-on:click="startOver()">{{ $converter['files']['clear'] }}</button>
    </div>
</div>

<ul class="py-1">
    <template x-for="file in summary ? summary.files : []" x-bind:key="file.index">
        <li class="flex flex-wrap items-center gap-x-3.5 gap-y-3 px-5 py-2.5">
            <div aria-hidden="true" class="grid size-9 flex-none place-items-center rounded-md border border-border bg-surface text-text-soft">
                @include('_partials.icon', ['name' => 'file', 'size' => 16])
            </div>
            <div class="min-w-0 flex-[1_1_200px]">
                <p class="text-[13.5px] font-semibold text-text [overflow-wrap:anywhere]" x-text="file.name"></p>
                <p class="text-[12.5px] text-text-muted" x-text="fileMeta(file)"></p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <span x-show="!file.failed" class="text-[13px] text-text-soft tabular-nums" x-text="n('files.contacts', file.contacts)"></span>
                <span x-show="file.failed" class="mn-badge mn-badge-danger">@include('_partials.icon', ['name' => 'close', 'size' => 12]){{ $converter['files']['failed'] }}</span>
                <span x-show="file.skipped > 0" class="mn-badge mn-badge-warning" x-text="n('files.skipped', file.skipped)"></span>
                <span x-show="file.warnings > 0" class="mn-badge mn-badge-neutral" x-text="n('files.notes', file.warnings)"></span>
                <button
                    type="button"
                    class="grid size-8 cursor-pointer place-items-center rounded-md text-text-muted transition-colors duration-150 hover:bg-hover hover:text-text pointer-coarse:size-11"
                    x-bind:aria-label="t('files.remove', { name: file.name })"
                    x-on:click="remove(file)"
                >@include('_partials.icon', ['name' => 'close', 'size' => 15])</button>
            </div>
        </li>
    </template>
</ul>

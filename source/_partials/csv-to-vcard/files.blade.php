@php
    $settings = $converter['settings'];
    $fieldLabel = 'mb-1.5 block text-xs font-medium text-text-soft';
@endphp

{{-- The files in the batch, each with what was read from it and, folded
     under it, the CSV settings it was read with. Those open on their own
     when the delimiter was a guess. --}}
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
        <li class="px-5 py-2.5">
            <div class="flex flex-wrap items-center gap-x-3.5 gap-y-3">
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
            </div>

            <details x-show="!file.failed && file.sample.length > 0" x-init="if (uncertain(file)) $el.open = true" class="group mt-2 ml-12.5">
                <summary class="inline-flex cursor-pointer list-none items-center gap-1.5 rounded-md py-1 text-[13px] font-medium text-text pointer-coarse:min-h-11 [&::-webkit-details-marker]:hidden">
                    <span class="inline-flex transition-transform duration-150 group-open:rotate-90 motion-reduce:transition-none">@include('_partials.icon', ['name' => 'chevron-right', 'size' => 15])</span>
                    {{ $settings['title'] }}
                </summary>
                <div class="mt-2 rounded-lg border border-border bg-surface p-4">
                    <p class="mb-3.5 text-[13px] text-text-muted">{{ $settings['help'] }}</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label>
                            <span class="{{ $fieldLabel }}">{{ $settings['delimiter'] }}</span>
                            <select class="{{ $select }}" x-bind:value="delimiterName(file)" x-on:change="configure(file, { delimiter: $event.target.value })">
                                @foreach ($settings['delimiters'] as $value => $name)
                                    <option value="{{ $value }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>
                            <span class="{{ $fieldLabel }}">{{ $settings['encoding'] }}</span>
                            <select class="{{ $select }}" x-bind:value="file.options.encoding" x-on:change="configure(file, { encoding: $event.target.value })">
                                @foreach ($settings['encodings'] as $value => $name)
                                    <option value="{{ $value }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <label class="mn-checkbox mt-3.5 items-center text-[13.5px] text-text pointer-coarse:min-h-11">
                        <input type="checkbox" class="peer mn-sr" x-bind:checked="file.options.hasHeader" x-on:change="configure(file, { hasHeader: $event.target.checked })">
                        <span class="mn-mark size-4 rounded-xs peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-focus">@include('_partials.icon', ['name' => 'check', 'size' => 12])</span>
                        {{ $settings['header'] }}
                    </label>
                    <div class="relative mt-3.5 overflow-auto rounded-md border border-border bg-canvas" tabindex="0" role="region" aria-label="{{ $settings['sample'] }}">
                        <table class="w-full border-collapse font-mono text-xs">
                            <caption class="mn-sr">{{ $settings['sample'] }}</caption>
                            <tbody>
                                <template x-for="(cells, r) in file.sample" x-bind:key="r">
                                    <tr x-bind:class="r === 0 && file.options.hasHeader ? 'bg-surface font-medium text-text' : 'text-text-secondary'">
                                        <template x-for="(cell, c) in cells" x-bind:key="c">
                                            <td class="max-w-50 truncate border-b border-r border-border-subtle px-2.5 py-1.5" x-text="cell"></td>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </details>
        </li>
    </template>
</ul>

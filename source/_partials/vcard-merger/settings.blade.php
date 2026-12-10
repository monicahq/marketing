@php
    $summary = $merger['summary'];
    $output = $merger['output'];
    $blocked = $merger['blocked'];
    $loss = $merger['loss'];
    $filename = $merger['filename'];
@endphp

{{-- What is in the files, what the tool will not include, and how the file is written. --}}
<div class="flex flex-col gap-5 border-b border-border p-4 md:p-5">
    <div>
        <dl class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <template x-for="metric in metrics()" x-bind:key="metric.label">
                <div class="rounded-md border border-border bg-surface-subtle px-3.5 py-3">
                    <dt class="text-xs text-text-muted" x-text="metric.label"></dt>
                    <dd class="mt-1">
                        <span class="block text-[22px] leading-tight font-semibold tracking-[-0.02em]" x-bind:class="metric.warn ? 'text-warning' : 'text-text'" x-text="metric.value"></span>
                        <span class="block text-xs" x-bind:class="metric.warn ? 'text-warning' : 'text-text-muted'" x-text="metric.note"></span>
                    </dd>
                </div>
            </template>
        </dl>
        <p class="mt-2.5 flex items-center gap-2 text-small text-text-secondary">@include('_partials.icon', ['name' => 'layers', 'size' => 14]){{ $summary['duplicates'] }}</p>
    </div>

    {{-- Only one file can be read so far. --}}
    <div class="mn-notice mn-notice-info" x-show="plan !== null && plan.blocked === 'too-few-files' && plan.readableFiles === 1">
        @include('_partials.icon', ['name' => 'info', 'size' => 16, 'class' => 'mt-0.5 flex-none text-text-soft'])
        <div class="min-w-0 flex-1">
            <p class="text-body font-semibold text-text">{{ $merger['oneFile']['title'] }}</p>
            <p class="text-small text-text-secondary [overflow-wrap:anywhere]" x-text="oneFileBody()"></p>
        </div>
    </div>

    {{-- Records the tool will not include, and the reader's go-ahead. --}}
    <div class="mn-notice mn-notice-warning" x-show="needSkip()">
        @include('_partials.icon', ['name' => 'info', 'size' => 16, 'class' => 'mt-0.5 flex-none text-warning'])
        <div class="min-w-0 flex-1">
            <p class="text-body font-semibold text-text" x-text="skipTitle()"></p>
            <p class="text-small text-text-secondary">{{ $merger['skip']['body'] }}</p>
            <label class="mn-checkbox mt-3 items-start text-[13.5px] font-medium text-text pointer-coarse:min-h-11">
                <input type="checkbox" class="peer mn-sr" data-ack-skip x-bind:checked="skipAcknowledged()" x-on:change="toggleSkip($event)">
                <span class="{{ $check }}">@include('_partials.icon', ['name' => 'check', 'size' => 12])</span>
                <span x-text="skipLabel()"></span>
            </label>
        </div>
    </div>

    {{-- The output: each record as written, or all of them in one version. --}}
    <fieldset class="m-0 min-w-0 border-0 p-0">
        <legend class="{{ $heading }} mb-3 p-0">{{ $output['legend'] }}</legend>
        <div class="grid gap-2 md:grid-cols-2">
            <label class="mn-option-row items-start gap-3 rounded-lg px-3.5 py-3">
                <input type="radio" name="merger-mode" value="preserve" class="mt-0.75 size-4 flex-none accent-primary" checked x-bind:checked="mode === 'preserve'" x-bind:disabled="phase === 'building'" x-on:change="setMode('preserve')">
                <span class="min-w-0">
                    <span class="block text-[13.5px] font-semibold text-text">{{ $output['preserve'] }}</span>
                    <span class="mt-0.5 block text-[12.5px] text-text-secondary text-pretty">{{ $output['preserveBody'] }}</span>
                    <span class="mt-1.5 block text-[12.5px] font-medium text-text" x-show="preserveOut() !== ''" x-text="preserveOut()"></span>
                </span>
            </label>
            <label class="mn-option-row items-start gap-3 rounded-lg px-3.5 py-3">
                <input type="radio" name="merger-mode" value="convert" class="mt-0.75 size-4 flex-none accent-primary" x-bind:checked="mode === 'convert'" x-bind:disabled="phase === 'building'" x-on:change="setMode('convert')">
                <span class="min-w-0">
                    <span class="block text-[13.5px] font-semibold text-text">{{ $output['convert'] }}</span>
                    <span class="mt-0.5 block text-[12.5px] text-text-secondary text-pretty">{{ $output['convertBody'] }}</span>
                </span>
            </label>
        </div>

        {{-- The target version, as a segmented control of native radios. 2.1
             is drawn but cannot be chosen yet (product spec §3.4). --}}
        <div class="mt-4" x-show="mode === 'convert'">
            <p id="merger-target" class="mb-1.5 text-xs font-medium text-text-soft">{{ $output['target'] }}</p>
            <div role="radiogroup" aria-labelledby="merger-target" aria-describedby="merger-target-help" class="inline-flex gap-0.5 rounded-md border border-border bg-surface p-0.5">
                @foreach (['2.1', '3.0', '4.0'] as $version)
                    <label class="relative flex h-8 min-w-14 items-center justify-center rounded-sm px-3 font-mono text-[13px] has-checked:bg-canvas has-checked:font-semibold has-checked:text-text has-checked:shadow-nav-active has-focus-visible:outline-2 has-focus-visible:outline-focus {{ $version === '2.1' ? 'cursor-default text-text-muted opacity-60' : 'cursor-pointer text-text-secondary hover:text-text' }} pointer-coarse:h-11">
                        <input type="radio" name="merger-version" value="{{ $version }}" class="mn-sr" @if ($version === '2.1') disabled @else x-bind:checked="version === '{{ $version }}'" x-bind:disabled="phase === 'building'" x-on:change="setVersion('{{ $version }}')" @endif @if ($version === '3.0') checked @endif>
                        {{ $version }}
                    </label>
                @endforeach
            </div>
            <p id="merger-target-help" class="mt-1.5 text-[12.5px] text-text-muted">{{ $output['unavailable'] }}</p>
        </div>
    </fieldset>

    {{-- Preserving cannot work for these files. --}}
    <div class="mn-notice mn-notice-warning" x-show="blockedPreserve()">
        @include('_partials.icon', ['name' => 'info', 'size' => 16, 'class' => 'mt-0.5 flex-none text-warning'])
        <div class="min-w-0 flex-1">
            <p class="text-body font-semibold text-text">{{ $blocked['title'] }}</p>
            <p class="text-small text-text-secondary" x-text="encodingBody()"></p>
            <button type="button" class="mn-btn mn-btn-secondary mn-btn-small mt-3" x-on:click="setMode('convert')">{{ $blocked['action'] }}</button>
        </div>
    </div>

    {{-- What a conversion cannot carry, listed before anything is written. --}}
    <div class="mn-notice mn-notice-warning" x-show="needLoss()">
        @include('_partials.icon', ['name' => 'info', 'size' => 16, 'class' => 'mt-0.5 flex-none text-warning'])
        <div class="min-w-0 flex-1">
            <p class="text-body font-semibold text-text" x-text="lossTitle()"></p>
            <p class="text-small text-text-secondary">{{ $loss['body'] }}</p>
            <div class="mt-3 max-h-64 overflow-auto rounded-md border border-border bg-canvas" tabindex="0" role="region" aria-label="{{ $loss['caption'] }}">
                <table class="w-full border-collapse text-left text-[12.5px]">
                    <caption class="mn-sr">{{ $loss['caption'] }}</caption>
                    <thead class="sticky top-0 bg-surface text-xs text-text-muted">
                        <tr>
                            <th scope="col" class="px-3 py-2 font-medium">{{ $loss['file'] }}</th>
                            <th scope="col" class="px-3 py-2 font-medium">{{ $loss['record'] }}</th>
                            <th scope="col" class="px-3 py-2 font-medium">{{ $loss['property'] }}</th>
                            <th scope="col" class="px-3 py-2 font-medium">{{ $loss['why'] }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="row in lossRows()" x-bind:key="row.key">
                            <tr class="border-t border-border-subtle">
                                <td class="max-w-40 truncate px-3 py-1.5 text-text-secondary" x-text="row.file"></td>
                                <td class="px-3 py-1.5 text-text-secondary" x-text="number(row.ordinal)"></td>
                                <td class="px-3 py-1.5 font-mono text-text" x-text="row.property"></td>
                                <td class="px-3 py-1.5 text-text-secondary" x-text="row.why"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <p class="mt-1.5 text-xs text-text-muted" x-show="lossMore() !== ''" x-text="lossMore()"></p>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                <label class="mn-checkbox items-start text-[13.5px] font-medium text-text pointer-coarse:min-h-11">
                    <input type="checkbox" class="peer mn-sr" data-ack-loss x-bind:checked="lossAcknowledged()" x-on:change="toggleLoss($event)">
                    <span class="{{ $check }}">@include('_partials.icon', ['name' => 'check', 'size' => 12])</span>
                    {{ $loss['ack'] }}
                </label>
                <button type="button" class="{{ $ghost }}" x-on:click="setMode('preserve')">{{ $loss['back'] }}</button>
            </div>
        </div>
    </div>

    {{-- The file name. Changing it never changes the file's contents. --}}
    <div class="max-w-[420px]">
        <label for="merger-filename" class="mb-1.5 block text-xs font-medium text-text-soft">{{ $filename['label'] }}</label>
        <div class="flex items-stretch">
            <input
                id="merger-filename"
                type="text"
                class="mn-control rounded-r-none"
                spellcheck="false"
                autocomplete="off"
                value="merged-contacts"
                x-model="fname"
                x-bind:aria-invalid="fnameError() !== ''"
                aria-describedby="merger-filename-help"
            >
            <span aria-hidden="true" class="flex items-center rounded-r-md border border-l-0 border-border-strong bg-surface px-3 font-mono text-[13px] text-text-muted">.vcf</span>
        </div>
        <p id="merger-filename-help" class="mt-1.5 text-[12.5px] [overflow-wrap:anywhere]" x-bind:class="fnameError() !== '' ? 'text-danger' : 'text-text-muted'" x-text="fnameError() || t('filename.savedAs', { name: outName() })"></p>
    </div>
</div>

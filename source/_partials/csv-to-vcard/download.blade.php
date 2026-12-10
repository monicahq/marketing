@php
    $done = $converter['done'];
    $acknowledge = $converter['acknowledge'];
@endphp

{{-- What will be left out, to be accepted before the download; then the
     file to download, then, once downloaded, what next. --}}
<div x-show="phase === 'ready' && summary && summary.needsAcknowledgement && summary.eligible > 0 && summary.problems.length === 0" class="border-t border-border px-5 py-5">
    <div class="mn-notice mn-notice-warning flex-col gap-2" role="group" aria-labelledby="csv-acknowledge-title">
        <p id="csv-acknowledge-title" class="text-body font-semibold text-text">{{ $acknowledge['title'] }}</p>
        <ul class="m-0 flex list-disc flex-col gap-0.5 pl-5 text-body text-text-secondary">
            <template x-for="(line, i) in losses()" x-bind:key="i">
                <li x-text="line"></li>
            </template>
        </ul>
        <label class="mn-checkbox mt-1 items-center text-[13.5px] font-medium text-text pointer-coarse:min-h-11">
            <input type="checkbox" class="peer mn-sr" x-model="acknowledged">
            <span class="mn-mark size-4 rounded-xs peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-focus">@include('_partials.icon', ['name' => 'check', 'size' => 12])</span>
            {{ $acknowledge['confirm'] }}
        </label>
    </div>
</div>

<div x-show="phase === 'ready'" class="flex flex-wrap items-center justify-between gap-4 rounded-b-lg border-t border-border bg-surface px-5 py-4">
    <div class="min-w-0">
        <p class="font-mono text-[13px] font-semibold text-text">contacts.vcf</p>
        <p class="text-[12.5px] text-text-muted" x-text="outputMeta()"></p>
    </div>
    <button type="button" class="mn-btn mn-btn-primary pointer-coarse:min-h-11" x-bind:disabled="! canDownload()" x-on:click="download()">
        @include('_partials.icon', ['name' => 'download', 'size' => 15])
        <span x-text="downloadLabel()"></span>
    </button>
</div>

<div x-show="phase === 'done'" role="status" class="border-t border-border">
    <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-5">
        <div class="flex items-start gap-3">
            <div aria-hidden="true" class="grid size-9 flex-none place-items-center rounded-full border border-success-edge bg-success-subtle text-success">@include('_partials.icon', ['name' => 'check', 'size' => 18])</div>
            <div>
                <p class="text-[15px] font-semibold text-text">{{ $done['title'] }}</p>
                <p class="mt-0.5 text-[13px] text-text-secondary [overflow-wrap:anywhere]" x-text="doneMeta()"></p>
                <p class="mt-1 max-w-[520px] text-[13px] text-text-muted text-pretty">{{ $done['next'] }}</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" class="mn-btn mn-btn-secondary pointer-coarse:min-h-11" x-on:click="download()">{{ $done['again'] }}</button>
            <button type="button" class="mn-btn mn-btn-ghost pointer-coarse:min-h-11" x-on:click="startOver()">{{ $done['over'] }}</button>
        </div>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-b-lg border-t border-border bg-surface px-5 py-5">
        <div class="flex items-start gap-3.5">
            <img src="/assets/images/monica-panda-mark.svg" alt="" width="32" height="32" loading="lazy" decoding="async" class="size-8 flex-none">
            <div>
                <p class="text-[15px] font-semibold text-text">{{ $done['cta'] }}</p>
                <p class="mt-0.5 max-w-[520px] text-[13px] text-text-secondary text-pretty">{{ $done['ctaBody'] }}</p>
            </div>
        </div>
        <a href="{{ $page->route('home') }}" class="mn-btn mn-btn-secondary no-underline hover:no-underline">{{ $done['ctaLink'] }}@include('_partials.icon', ['name' => 'arrow-right', 'size' => 15])</a>
    </div>
</div>

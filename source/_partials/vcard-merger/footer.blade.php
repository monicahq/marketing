@php
    $build = $merger['build'];
    $failed = $merger['failed'];
@endphp

{{-- The bar at the foot of the merger: what will be written and the button,
     or the build under way, or why it failed. It stays in view while the
     reader scrolls through a long list of files. --}}
<div class="sticky bottom-0 z-10 rounded-b-lg border-t border-border bg-canvas px-4 py-3.5 md:px-5">
    <div x-show="phase === 'ready'" class="flex flex-wrap items-center justify-between gap-3">
        <div class="min-w-0 flex-[1_1_260px]">
            <p class="truncate font-mono text-[13px] font-semibold text-text" x-text="outName()"></p>
            <p class="text-xs" x-bind:class="reason().trim() !== '' ? 'text-warning' : 'text-text-muted'" x-text="footerMeta()"></p>
        </div>
        <button type="button" class="mn-btn mn-btn-primary" data-merge x-bind:disabled="!canMerge()" x-on:click="merge()">@include('_partials.icon', ['name' => 'download', 'size' => 15])<span x-text="mergeLabel()">{{ $build['merge'] }}</span></button>
    </div>

    <div x-show="phase === 'building'" style="display: none" class="flex flex-wrap items-center justify-between gap-3">
        <div class="min-w-0 flex-[1_1_260px]">
            <p class="text-[13.5px] font-semibold text-text" x-text="n('build.merging', plan?.readable ?? 0)"></p>
            <div role="progressbar" aria-label="{{ $build['bar'] }}" class="mt-2 h-1.5 w-full max-w-80 overflow-hidden rounded-full bg-surface-muted">
                <div class="h-full w-1/3 animate-pulse motion-reduce:animate-none rounded-full bg-primary"></div>
            </div>
        </div>
        <button type="button" class="mn-btn mn-btn-secondary" x-on:click="cancelMerge()">{{ $build['cancel'] }}</button>
    </div>

    <div x-show="phase === 'failed'" style="display: none" role="alert">
        <p class="text-body font-semibold text-text">{{ $failed['title'] }}</p>
        <p class="mt-0.5 text-small text-text-secondary" x-text="failure === 'out-of-memory' ? t('failed.memory') : t('failed.other')"></p>
        <div class="mt-3 flex flex-wrap gap-2">
            <button type="button" class="mn-btn mn-btn-primary mn-btn-small" x-on:click="retry()">{{ $failed['retry'] }}</button>
            <button type="button" class="mn-btn mn-btn-secondary mn-btn-small" x-on:click="backToSettings()">{{ $failed['back'] }}</button>
        </div>
    </div>
</div>

@php
    $done = $merger['done'];
    $cta = $merger['cta'];
@endphp

{{-- The file has been built and handed to the browser. --}}
<div x-show="phase === 'done'" style="display: none" class="p-4 md:p-6">
    <div class="flex items-start gap-3.5">
        <span aria-hidden="true" class="grid size-9 flex-none place-items-center rounded-full bg-success-subtle text-success">@include('_partials.icon', ['name' => 'check', 'size' => 18])</span>
        <div class="min-w-0 flex-1">
            <h3 class="text-lede-sm font-semibold text-text" x-text="doneTitle()">{{ $done['title'] }}</h3>
            <p class="mt-1 text-small text-text-secondary [overflow-wrap:anywhere]" x-text="doneMeta()"></p>
            <ul class="m-0 mt-3 flex list-none flex-col gap-1.5 p-0" x-show="(done?.caveats.length ?? 0) > 0">
                <template x-for="caveat in done?.caveats ?? []" x-bind:key="caveat">
                    <li class="flex items-center gap-2 text-small text-text">@include('_partials.icon', ['name' => 'info', 'size' => 14, 'class' => 'flex-none text-warning'])<span x-text="caveat"></span></li>
                </template>
            </ul>
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" class="mn-btn mn-btn-primary" data-download-again x-on:click="downloadAgain()">@include('_partials.icon', ['name' => 'download', 'size' => 15]){{ $done['again'] }}</button>
                <button type="button" class="mn-btn mn-btn-secondary" x-on:click="clear()">{{ $done['over'] }}</button>
            </div>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-5 rounded-lg border border-border bg-surface px-5 py-5">
        <div class="min-w-0 max-w-[520px] flex-[1_1_320px]">
            <p class="text-[15px] font-semibold text-text text-balance">{{ $cta['title'] }}</p>
            <p class="mt-1 text-small text-text-secondary text-pretty">{{ $cta['body'] }}</p>
        </div>
        <a href="{{ $page->route('home') }}" class="mn-btn mn-btn-primary no-underline hover:no-underline">{{ $cta['link'] }}@include('_partials.icon', ['name' => 'arrow-right', 'size' => 15])</a>
    </div>
</div>

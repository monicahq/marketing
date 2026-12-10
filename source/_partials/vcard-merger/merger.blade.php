@php
    $merger = $copy['merger'];
    $json = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
    $ghost = 'inline-flex h-8 items-center gap-1.5 rounded-md px-2.5 text-[13px] font-medium text-text hover:bg-hover pointer-coarse:h-11';
    $icon = 'grid size-8 place-items-center rounded-md text-text-soft hover:bg-hover hover:text-text disabled:pointer-events-none disabled:opacity-40 pointer-coarse:size-11';
    $heading = 'text-[15px] font-semibold tracking-[-0.01em] text-text';
    $check = 'mn-mark mt-0.5 size-4 flex-none rounded-xs peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-focus';
@endphp

{{--
    The merger. Everything in it is drawn by Alpine from the state of
    `vcardMerger` (source/_assets/js/tools/vcard-merger/controller.ts),
    except the empty state, which is in the markup so the page is whole
    before the script starts. The other states start as display: none.

    Its code is not in the site's script: `app.js` imports it only on this
    page, which is why the section starts as `x-ignore`. It needs JavaScript
    to do anything, so it is `js-only`, and `data-md-skip` keeps its controls
    out of the page's Markdown copy. Every value from a file is written with
    `x-text`, never as HTML.

    The bar at its foot sticks to the bottom of the window, so every control
    keeps a scroll margin as tall as the bar: one scrolled into view, by the
    keyboard or otherwise, is never left underneath it.
--}}
<section
    aria-labelledby="vcard-merger-title"
    class="js-only relative rounded-lg border border-border bg-canvas shadow-panel [&_:is(a,button,input,label,select,summary)]:scroll-mb-24"
    data-md-skip
    data-vcard-merger
    x-ignore
    x-data="vcardMerger({{ json_encode($merger, $json) }})"
    x-on:dragenter.prevent="dragEnter($event)"
    x-on:dragover.prevent
    x-on:dragleave="dragLeave($event)"
    x-on:drop.prevent="dropped($event)"
>
    <h2 id="vcard-merger-title" class="mn-sr">{{ $merger['heading'] }}</h2>
    <input
        x-ref="input"
        type="file"
        multiple
        accept=".vcf,.vcard,text/vcard,text/x-vcard,text/directory"
        aria-label="{{ $merger['choose'] }}"
        tabindex="-1"
        class="hidden"
        x-on:change="picked($event)"
    >
    <div class="mn-sr" aria-live="polite" x-text="live"></div>

    {{-- Something went wrong, or a request was refused or cancelled. --}}
    <div x-show="error !== ''" style="display: none" class="px-4 pt-4">
        <div class="mn-notice mn-notice-danger" role="alert">
            @include('_partials.icon', ['name' => 'info', 'size' => 16, 'class' => 'mt-0.5 flex-none text-danger'])
            <p class="min-w-0 flex-1 text-body text-text" x-text="error"></p>
            <button type="button" class="{{ $ghost }} -my-1" x-on:click="error = ''">{{ $merger['notices']['dismiss'] }}</button>
        </div>
    </div>
    <template x-if="notice !== null">
        <div class="px-4 pt-4">
            <div class="mn-notice mn-notice-warning" role="status">
                @include('_partials.icon', ['name' => 'info', 'size' => 16, 'class' => 'mt-0.5 flex-none text-warning'])
                <div class="min-w-0 flex-1">
                    <p class="text-body font-semibold text-text" x-text="notice.title"></p>
                    <p class="text-small text-text-secondary" x-text="notice.body"></p>
                </div>
                <button type="button" class="{{ $ghost }} -my-1" x-on:click="notice = null">{{ $merger['notices']['dismiss'] }}</button>
            </div>
        </div>
    </template>

    {{-- Empty, and drag over. --}}
    <div x-show="phase === 'empty'" class="p-4 md:p-5">
        <div
            class="flex min-h-75 flex-col items-center justify-center gap-1.5 rounded-lg border-[1.5px] px-6 py-10 text-center transition-colors duration-150 ease-standard"
            x-bind:class="dragging ? 'border-solid border-text bg-hover' : 'border-dashed border-border-strong bg-surface-subtle'"
        >
            <div aria-hidden="true" class="relative mb-4.5 h-16 w-24">
                <div class="absolute top-3 left-0 h-11 w-12 -rotate-8 rounded-md border border-border bg-surface"></div>
                <div class="absolute top-3 right-0 h-11 w-12 rotate-8 rounded-md border border-border bg-surface"></div>
                <div class="absolute top-0.5 left-5 flex h-13 w-14 flex-col justify-center gap-1.5 rounded-md border border-border-strong bg-canvas px-2.5 shadow-panel">
                    <div class="size-4 rounded-full bg-identity-1/14"></div>
                    <div class="h-1 w-4/5 rounded-xs bg-text-soft"></div>
                    <div class="h-0.75 w-3/5 rounded-xs bg-border-strong"></div>
                </div>
            </div>
            <p class="text-lede-sm font-semibold tracking-[-0.01em] text-text" x-text="dragging ? t('drop.over') : t('drop.title')">{{ $merger['drop']['title'] }}</p>
            <p class="text-body text-text-secondary">{{ $merger['drop']['help'] }}</p>
            <button type="button" class="mn-btn mn-btn-primary mt-4" data-browse x-on:click="browse()">@include('_partials.icon', ['name' => 'file', 'size' => 15]){{ $merger['drop']['browse'] }}</button>
            <p class="mt-3 max-w-[460px] text-small text-text-muted text-pretty">{{ $merger['drop']['limits'] }}</p>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 text-small text-text-muted">
            <p class="flex items-center gap-2">@include('_partials.icon', ['name' => 'lock', 'size' => 15]){{ $merger['private'] }}</p>
            <p>
                {{ $merger['sample']['before'] }}
                <button type="button" class="font-medium text-text underline decoration-border-strong underline-offset-3 hover:decoration-text" x-on:click="sample()">{{ $merger['sample']['action'] }}</button>
            </p>
        </div>
    </div>

    {{-- Reading. --}}
    <div x-show="phase === 'reading'" style="display: none" class="flex min-h-90 flex-col items-center justify-center gap-3 px-6 py-12 text-center">
        <p class="text-lede-sm font-semibold text-text">{{ $merger['reading']['title'] }}</p>
        <p class="max-w-[460px] text-body text-text-secondary [overflow-wrap:anywhere]" x-text="progressText"></p>
        <div
            role="progressbar"
            aria-label="{{ $merger['reading']['bar'] }}"
            aria-valuemin="0"
            aria-valuemax="100"
            x-bind:aria-valuenow="progress"
            class="h-1.5 w-full max-w-80 overflow-hidden rounded-full bg-surface-muted"
        >
            <div class="h-full rounded-full bg-primary transition-[width] duration-150" x-bind:style="`width: ${progress ?? 0}%`"></div>
        </div>
        <button type="button" class="mn-btn mn-btn-secondary mn-btn-small mt-2" x-on:click="cancelReading()">{{ $merger['reading']['cancel'] }}</button>
    </div>

    {{-- Files open: the settings, the preview and the button, or the result. --}}
    <div x-show="phase === 'ready' || phase === 'building' || phase === 'done' || phase === 'failed'" style="display: none">
        @include('_partials.vcard-merger.result')
        <div x-show="phase !== 'done'">
            @include('_partials.vcard-merger.files')
            @include('_partials.vcard-merger.settings')
            @include('_partials.vcard-merger.preview')
            @include('_partials.vcard-merger.footer')
        </div>
    </div>
</section>

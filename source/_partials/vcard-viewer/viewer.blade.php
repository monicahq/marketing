@php
    $viewer = $copy['viewer'];

    // The avatar colours, the same eight as `_partials/avatar-initials`. They
    // are written out here so Tailwind's scanner sees them; the script picks
    // one from the letters of each name.
    $tints = [
        'bg-identity-1/12 text-identity-1',
        'bg-identity-2/12 text-identity-2',
        'bg-identity-3/12 text-identity-3',
        'bg-identity-4/12 text-identity-4',
        'bg-identity-5/12 text-identity-5',
        'bg-identity-6/12 text-identity-6',
        'bg-identity-7/12 text-identity-7',
        'bg-identity-8/12 text-identity-8',
    ];
    $json = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
    $ghost = 'inline-flex h-8 items-center gap-1.5 rounded-md px-2.5 text-[13px] font-medium text-text hover:bg-hover pointer-coarse:h-11';
    $control = 'h-8 rounded-md border border-border-strong bg-canvas px-2.5 text-[13px] font-medium text-text pointer-coarse:h-11';
    $label = 'text-caption font-medium tracking-[0.08em] text-text-muted uppercase';
@endphp

{{--
    The viewer. Everything in it is drawn by Alpine from the state of
    `vcardViewer` (source/_assets/js/tools/vcard-viewer/controller.ts),
    except the empty state, which is in the markup so the page is whole
    before the script starts. The other states start as display: none.

    Its code is not in the site's script: `app.js` imports it only on this
    page, which is why the section starts as `x-ignore`. It needs JavaScript
    to do anything, so it is `js-only`, and `data-md-skip` keeps its controls
    out of the page's Markdown copy. Every value from a file is written with
    `x-text`, never as HTML.
--}}
<section
    aria-labelledby="vcard-viewer-title"
    class="js-only relative rounded-lg border border-border bg-canvas shadow-panel"
    data-md-skip
    data-vcard-viewer
    x-ignore
    x-data="vcardViewer({{ json_encode($viewer, $json) }}, {{ json_encode($tints) }})"
    x-on:dragenter.prevent="dragEnter($event)"
    x-on:dragover.prevent
    x-on:dragleave="dragLeave($event)"
    x-on:drop.prevent="dropped($event)"
>
    <h2 id="vcard-viewer-title" class="mn-sr">{{ $viewer['heading'] }}</h2>
    <input
        x-ref="input"
        type="file"
        multiple
        accept=".vcf,.vcard,text/vcard,text/x-vcard,text/directory"
        aria-label="{{ $viewer['choose'] }}"
        tabindex="-1"
        class="hidden"
        x-on:change="picked($event)"
    >
    <div class="mn-sr" aria-live="polite" x-text="live"></div>

    {{-- Something went wrong, or a request was refused or cancelled. --}}
    <div x-show="error !== ''" style="display: none" class="px-4 pt-4">
        <div class="mn-notice mn-notice-danger" role="alert">
            @include('_partials.icon', ['name' => 'info', 'size' => 16, 'class' => 'mt-0.5 flex-none text-danger'])
            <p class="text-body text-text" x-text="error"></p>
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
                <button type="button" class="{{ $ghost }} -my-1" x-on:click="notice = null">{{ $viewer['notices']['dismiss'] }}</button>
            </div>
        </div>
    </template>

    {{-- Empty, and drag over. --}}
    <div x-show="phase === 'empty'" class="p-4 md:p-5">
        <div
            class="flex min-h-75 flex-col items-center justify-center gap-1.5 rounded-lg border-[1.5px] px-6 py-10 text-center transition-colors duration-150 ease-standard"
            x-bind:class="dragging ? 'border-solid border-text bg-hover' : 'border-dashed border-border-strong bg-surface-subtle'"
        >
            <div aria-hidden="true" class="relative mb-4.5 h-16 w-22">
                <div class="absolute top-2 left-1 h-12 w-14 -rotate-6 rounded-md border border-border bg-surface"></div>
                <div class="absolute top-1 left-6 flex h-13 w-14 flex-col justify-center gap-1.5 rounded-md border border-border-strong bg-canvas px-2.5 shadow-panel">
                    <div class="size-4 rounded-full bg-identity-1/14"></div>
                    <div class="h-1 w-4/5 rounded-xs bg-text-soft"></div>
                    <div class="h-0.75 w-3/5 rounded-xs bg-border-strong"></div>
                </div>
            </div>
            <p class="text-lede-sm font-semibold tracking-[-0.01em] text-text" x-text="dragging ? t('drop.over') : t('drop.title')">{{ $viewer['drop']['title'] }}</p>
            <p class="text-body text-text-secondary">{{ $viewer['drop']['or'] }}</p>
            <button type="button" class="mn-btn mn-btn-primary mt-4" x-on:click="browse()">@include('_partials.icon', ['name' => 'file', 'size' => 15]){{ $viewer['drop']['browse'] }}</button>
            <p class="mt-3 max-w-[460px] text-small text-text-muted text-pretty">{{ $viewer['drop']['supports'] }}</p>
        </div>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 text-small text-text-muted">
            <p class="flex items-center gap-2">@include('_partials.icon', ['name' => 'lock', 'size' => 15]){{ $viewer['private'] }}</p>
            <p>
                {{ $viewer['sample']['before'] }}
                <button type="button" class="font-medium text-text underline decoration-border-strong underline-offset-3 hover:decoration-text" x-on:click="sample()">{{ $viewer['sample']['action'] }}</button>
            </p>
        </div>
    </div>

    {{-- Reading. --}}
    <div x-show="phase === 'reading'" style="display: none" class="flex min-h-90 flex-col items-center justify-center gap-3 px-6 py-12 text-center">
        <p class="text-lede-sm font-semibold text-text">{{ $viewer['reading']['title'] }}</p>
        <p class="max-w-[460px] text-body text-text-secondary [overflow-wrap:anywhere]" x-text="progressText"></p>
        <div
            role="progressbar"
            aria-label="{{ $viewer['reading']['bar'] }}"
            aria-valuemin="0"
            aria-valuemax="100"
            x-bind:aria-valuenow="progress"
            class="h-1.5 w-full max-w-80 overflow-hidden rounded-full bg-surface-muted"
        >
            <div class="h-full rounded-full bg-primary transition-[width] duration-150" x-bind:style="`width: ${progress}%`"></div>
        </div>
        <button type="button" class="mn-btn mn-btn-secondary mn-btn-small mt-2" x-on:click="cancel()">{{ $viewer['reading']['cancel'] }}</button>
    </div>

    <div x-show="phase === 'ready'" style="display: none">
        @include('_partials.vcard-viewer.files')

        {{-- Files were opened, and not one record could be read. --}}
        <div x-show="totals.readable === 0 && totals.unreadable === 0" class="flex min-h-90 flex-col items-center justify-center gap-2 px-6 py-10 text-center">
            <div aria-hidden="true" class="mb-2 grid size-11 place-items-center rounded-lg border border-border bg-surface text-text-soft">@include('_partials.icon', ['name' => 'file', 'size' => 20])</div>
            <p class="text-lede-sm font-semibold tracking-[-0.02em] text-text">{{ $viewer['recovery']['title'] }}</p>
            <p class="mb-3.5 max-w-[460px] text-body text-text-secondary text-pretty">{{ $viewer['recovery']['body'] }}</p>
            <div class="flex flex-wrap justify-center gap-2">
                <button type="button" class="mn-btn mn-btn-primary" x-on:click="browse()">{{ $viewer['recovery']['again'] }}</button>
                <button type="button" class="mn-btn mn-btn-ghost" x-on:click="clear()">{{ $viewer['summary']['clear'] }}</button>
            </div>
        </div>

        <div
            x-show="totals.records > 0"
            class="grid md:h-170 md:grid-cols-[340px_minmax(0,1fr)]"
        >
            @include('_partials.vcard-viewer.list')
            @include('_partials.vcard-viewer.detail')
        </div>
    </div>

    {{-- A copy, or a copy refused. --}}
    <template x-if="toast !== null">
        <div class="fixed right-4 bottom-4 z-50 w-[min(360px,calc(100vw-32px))]">
            <div class="mn-toast mn-toast-in" role="status">
                <span class="mn-toast-mark" x-bind:class="toast.tone === 'success' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'">
                    <span x-show="toast.tone === 'success'">@include('_partials.icon', ['name' => 'check', 'size' => 16])</span>
                    <span x-show="toast.tone !== 'success'">@include('_partials.icon', ['name' => 'info', 'size' => 16])</span>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-body font-semibold text-text" x-text="toast.title"></p>
                    <p class="text-small text-text-secondary text-pretty" x-text="toast.body"></p>
                </div>
                <button type="button" class="grid size-7 flex-none place-items-center rounded-md text-text-muted hover:bg-hover hover:text-text" aria-label="{{ $viewer['toast']['dismiss'] }}" x-on:click="toast = null">@include('_partials.icon', ['name' => 'close', 'size' => 14])</button>
            </div>
        </div>
    </template>
</section>

@php
    $converter = $copy['converter'];
@endphp

{{--
    The converter. Everything in it is drawn by Alpine from the state of
    `vcardConverter` (source/_assets/js/tools/vcard-to-csv/controller.ts),
    except the empty state, which is in the markup so the page is whole
    before the script starts. The other states start as display: none and
    `x-show` reveals them.

    Its code is not in the site's script: `app.js` imports it only on this
    page, which is why the section starts as `x-ignore` (see there).

    It needs JavaScript to do anything, so it is `js-only`, and the notice
    under it says so to a reader without. It is `data-md-skip` because the
    page's Markdown copy has no use for buttons. Every value from a file is
    written with `x-text`, never as HTML.
--}}
<section
    aria-labelledby="vcard-converter-title"
    class="js-only relative rounded-lg border border-border bg-canvas shadow-panel"
    data-md-skip
    data-vcard-converter
    x-ignore
    x-data="vcardConverter({{ json_encode($converter, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }})"
    x-on:dragenter.prevent="dragEnter($event)"
    x-on:dragover.prevent
    x-on:dragleave="dragLeave($event)"
    x-on:drop.prevent="dropped($event)"
>
    <h2 id="vcard-converter-title" class="mn-sr">{{ $converter['heading'] }}</h2>
    <input
        x-ref="input"
        type="file"
        multiple
        accept=".vcf,.vcard,text/vcard,text/x-vcard,text/directory"
        aria-label="{{ $converter['choose'] }}"
        tabindex="-1"
        class="hidden"
        x-on:change="picked($event)"
    >
    <div class="mn-sr" aria-live="polite" x-text="live"></div>

    <div x-show="error !== ''" style="display: none" class="px-5 pt-5">
        <div class="mn-notice mn-notice-danger" role="alert">
            @include('_partials.icon', ['name' => 'info', 'size' => 16, 'class' => 'mt-0.5 flex-none text-danger'])
            <p class="text-body text-text" x-text="error"></p>
        </div>
    </div>

    {{-- Empty, and drag over. --}}
    <div x-show="phase === 'empty'" class="p-5">
        <div
            class="flex min-h-75 flex-col items-center justify-center gap-1.5 rounded-lg border-[1.5px] px-6 py-10 text-center transition-colors duration-150 ease-standard"
            x-bind:class="dragging ? 'border-solid border-text bg-hover' : 'border-dashed border-border-strong bg-surface-subtle'"
        >
            <div aria-hidden="true" class="relative mb-4.5 h-16 w-22">
                <div class="absolute top-2 left-1 h-12 w-14 -rotate-6 rounded-md border border-border bg-surface"></div>
                <div class="absolute top-1 left-6 flex h-13 w-14 flex-col justify-center gap-1.5 rounded-md border border-border-strong bg-canvas px-2.5 shadow-panel">
                    <div class="flex items-center gap-1.5"><div class="size-3 rounded-full bg-border-strong"></div><div class="h-1 flex-1 rounded-xs bg-text-soft"></div></div>
                    <div class="h-0.75 w-4/5 rounded-xs bg-border-strong"></div>
                    <div class="h-0.75 w-3/5 rounded-xs bg-border-strong"></div>
                </div>
            </div>
            <p class="text-[18px] font-semibold tracking-[-0.02em] text-text" x-text="dragging ? t('drop.over') : t('drop.title')">{{ $converter['drop']['title'] }}</p>
            <p class="mb-4.5 text-[13.5px] text-text-muted">{{ $converter['drop']['or'] }}</p>
            <button type="button" class="mn-btn mn-btn-primary" x-on:click="browse()">{{ $converter['drop']['browse'] }}</button>
            <p class="mt-4 text-[12.5px] text-text-muted">{{ $converter['drop']['supports'] }}</p>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 px-1 pt-4">
            <p class="flex items-center gap-2 text-[13px] text-text-soft">@include('_partials.icon', ['name' => 'lock', 'size' => 15]){{ $converter['private'] }}</p>
            <p class="text-[13px] text-text-muted">
                {{ $converter['sample']['before'] }}
                <button type="button" class="cursor-pointer text-text underline decoration-border-strong underline-offset-[3px] hover:decoration-text pointer-coarse:min-h-11" x-on:click="sample()">{{ $converter['sample']['action'] }}</button>
            </p>
        </div>
    </div>

    {{-- Reading. --}}
    <div x-show="phase === 'parsing'" style="display: none" role="status" class="flex min-h-85 flex-col items-center justify-center gap-3.5 px-6 py-10 text-center">
        <p class="text-[18px] font-semibold tracking-[-0.02em] text-text">{{ $converter['reading']['title'] }}</p>
        <p class="text-[13.5px] text-text-muted [overflow-wrap:anywhere]" x-text="progressText"></p>
        <div
            role="progressbar"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-label="{{ $converter['reading']['bar'] }}"
            x-bind:aria-valuenow="progress"
            class="mt-1.5 h-1.5 w-[min(360px,100%)] overflow-hidden rounded-xs bg-hover"
        >
            <div class="h-full rounded-xs bg-primary transition-[width] duration-150 ease-linear motion-reduce:transition-none" x-bind:style="{ width: progress + '%' }"></div>
        </div>
        <p class="mb-2 text-[12.5px] text-text-muted tabular-nums" x-text="number(progress) + '%'"></p>
        <button type="button" class="mn-btn mn-btn-secondary mn-btn-small pointer-coarse:min-h-11" x-on:click="cancel()">{{ $converter['reading']['cancel'] }}</button>
    </div>

    {{-- Ready, and done. --}}
    <div x-show="phase === 'ready' || phase === 'done'" style="display: none">
        @include('_partials.vcard-to-csv.files')
        @include('_partials.vcard-to-csv.issues')

        <template x-if="summary && summary.contacts > 0">
            <div>
                @include('_partials.vcard-to-csv.settings')
                @include('_partials.vcard-to-csv.preview')
            </div>
        </template>

        @include('_partials.vcard-to-csv.download')
    </div>
</section>

<noscript>
    <p class="mn-notice mn-notice-quiet text-body text-text-secondary">{{ $copy['noscript'] }}</p>
</noscript>

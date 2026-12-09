@php
    $preview = $converter['preview'];
@endphp

{{--
    The first rows of the file, built by the same code as the download, so
    what is shown is what is written. Twenty rows a page; the search filters
    these rows only, and says so.
--}}
<div class="border-t border-border px-5 py-6">
    <div class="mb-1.5 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h3 class="{{ $heading }}">{{ $preview['title'] }}</h3>
            <p class="mt-0.5 text-[13px] text-text-muted" aria-live="polite" x-text="previewLabel()"></p>
        </div>
        <div class="w-full max-w-[280px]">
            <label for="vcard-search" class="mn-sr">{{ $preview['search'] }}</label>
            <div class="relative">
                <span aria-hidden="true" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-text-muted">@include('_partials.icon', ['name' => 'search', 'size' => 15])</span>
                <input
                    id="vcard-search"
                    type="search"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="{{ $preview['placeholder'] }}"
                    aria-describedby="vcard-search-help"
                    class="h-9 w-full rounded-md border border-border bg-canvas pr-3 pl-9 text-[13.5px] text-text placeholder:text-text-muted focus:border-focus focus:outline-2 focus:outline-offset-1 focus:outline-focus pointer-coarse:h-11"
                    x-model="query"
                    x-on:input.debounce.150ms="search()"
                >
            </div>
        </div>
    </div>
    <p id="vcard-search-help" class="mb-3 text-[12.5px] text-text-muted">{{ $preview['searchHelp'] }}</p>

    <div class="overflow-auto rounded-lg border border-border" tabindex="0" role="region" aria-label="{{ $preview['region'] }}">
        <table class="w-full border-collapse text-[13px]">
            <caption class="mn-sr" x-text="previewLabel()"></caption>
            <thead>
                <tr class="bg-surface text-left">
                    <th scope="col" class="border-b border-border px-3 py-2 text-xs font-medium text-text-muted">#</th>
                    <template x-for="(header, i) in preview ? preview.headers : []" x-bind:key="i">
                        <th scope="col" class="border-b border-border px-3 py-2 text-xs font-medium whitespace-nowrap text-text-muted" x-text="header"></th>
                    </template>
                </tr>
            </thead>
            <tbody>
                <template x-for="(row, r) in preview ? preview.rows : []" x-bind:key="preview.rowNumbers[r]">
                    <tr class="hover:bg-hover">
                        <th scope="row" class="border-b border-border-subtle px-3 py-2 text-left font-normal text-text-muted tabular-nums" x-text="number(preview.rowNumbers[r])"></th>
                        <template x-for="(cell, c) in row" x-bind:key="c">
                            <td class="max-w-70 truncate border-b border-border-subtle px-3 py-2 text-text-secondary" x-bind:title="cell">
                                <span x-show="cell === ''"><span aria-hidden="true" class="text-text-muted">—</span><span class="mn-sr">{{ $preview['empty'] }}</span></span><span x-text="cell"></span>
                            </td>
                        </template>
                    </tr>
                </template>
            </tbody>
        </table>
        <p x-show="preview && preview.matches === 0" class="px-4 py-6 text-center text-[13px] text-text-muted" x-text="t('preview.noMatches', { query: query })"></p>
    </div>

    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
        <p class="text-[12.5px] text-text-muted">{{ $preview['emptyNote'] }}</p>
        <div class="flex items-center gap-2" x-show="preview && preview.pages > 1">
            <button type="button" class="mn-btn mn-btn-secondary mn-btn-small pointer-coarse:min-h-11" x-bind:disabled="! preview || preview.page === 0" x-on:click="goTo(preview.page - 1)">{{ $preview['previous'] }}</button>
            <span class="px-1.5 text-[13px] text-text-soft tabular-nums" x-text="pageLabel()"></span>
            <button type="button" class="mn-btn mn-btn-secondary mn-btn-small pointer-coarse:min-h-11" x-bind:disabled="! preview || preview.page >= preview.pages - 1" x-on:click="goTo(preview.page + 1)">{{ $preview['next'] }}</button>
        </div>
    </div>
</div>

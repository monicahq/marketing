@php
    $preview = $converter['preview'];
    $cell = 'border-b border-border-subtle px-3 py-2';
@endphp

{{--
    The contacts as they will be written, built by the same code as the
    download. Twenty a page; a row opens to show every field it fills. The
    search filters these rows only, and says so.
--}}
<div x-show="summary && summary.eligible > 0" class="border-t border-border px-5 py-6">
    <div class="mb-1.5 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h3 class="{{ $heading }}">{{ $preview['title'] }}</h3>
            <p class="mt-0.5 text-[13px] text-text-muted" aria-live="polite" x-text="previewLabel()"></p>
        </div>
        <div class="w-full max-w-[280px]">
            <label for="csv-search" class="mn-sr">{{ $preview['search'] }}</label>
            <div class="relative">
                <span aria-hidden="true" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-text-muted">@include('_partials.icon', ['name' => 'search', 'size' => 15])</span>
                <input
                    id="csv-search"
                    type="search"
                    autocomplete="off"
                    spellcheck="false"
                    placeholder="{{ $preview['placeholder'] }}"
                    aria-describedby="csv-search-help"
                    class="h-9 w-full rounded-md border border-border bg-canvas pr-3 pl-9 text-[13.5px] text-text placeholder:text-text-muted focus:border-focus focus:outline-2 focus:outline-offset-1 focus:outline-focus pointer-coarse:h-11"
                    x-model="query"
                    x-on:input.debounce.150ms="search()"
                >
            </div>
        </div>
    </div>
    <p id="csv-search-help" class="mb-3 text-[12.5px] text-text-muted">{{ $preview['searchHelp'] }}</p>

    <div class="relative overflow-auto rounded-lg border border-border" tabindex="0" role="region" aria-label="{{ $preview['region'] }}">
        <table class="w-full min-w-[640px] border-collapse text-[13px]">
            <caption class="mn-sr" x-text="previewLabel()"></caption>
            <thead>
                <tr class="bg-surface text-left">
                    @foreach (['row', 'name', 'emails', 'phones', 'company', 'birthday'] as $column)
                        <th scope="col" class="border-b border-border px-3 py-2 text-xs font-medium whitespace-nowrap text-text-muted">{{ $preview[$column] }}</th>
                    @endforeach
                    <th scope="col" class="border-b border-border px-3 py-2"><span class="mn-sr">{{ $preview['more'] }}</span></th>
                </tr>
            </thead>
            <template x-for="row in preview ? preview.rows : []" x-bind:key="row.position">
                <tbody>
                    <tr class="hover:bg-hover">
                        <th scope="row" class="{{ $cell }} text-left font-normal text-text-muted tabular-nums" x-text="number(row.recordIndex)"></th>
                        <td class="{{ $cell }} max-w-56 truncate font-medium text-text" x-text="row.name"></td>
                        <td class="{{ $cell }} max-w-56 truncate text-text-secondary" x-text="row.emails.join(', ') || '—'"></td>
                        <td class="{{ $cell }} max-w-44 truncate text-text-secondary" x-text="row.phones.join(', ') || '—'"></td>
                        <td class="{{ $cell }} max-w-44 truncate text-text-secondary" x-text="row.company || '—'"></td>
                        <td class="{{ $cell }} whitespace-nowrap text-text-secondary tabular-nums" x-text="row.birthday || '—'"></td>
                        <td class="{{ $cell }} text-right">
                            <button
                                type="button"
                                class="grid size-7 cursor-pointer place-items-center rounded-md text-text-muted hover:bg-hover hover:text-text pointer-coarse:size-11"
                                x-bind:aria-expanded="expanded === row.position"
                                x-bind:aria-label="(expanded === row.position ? t('preview.less') : t('preview.more')) + ', ' + row.name"
                                x-on:click="toggle(row)"
                            ><span class="inline-flex transition-transform duration-150 motion-reduce:transition-none" x-bind:class="expanded === row.position ? 'rotate-180' : ''">@include('_partials.icon', ['name' => 'chevron-down', 'size' => 15])</span></button>
                        </td>
                    </tr>
                    <tr x-show="expanded === row.position" class="bg-surface-subtle">
                        <td colspan="7" class="border-b border-border-subtle px-3 py-3">
                            <dl class="grid gap-x-6 gap-y-1.5 sm:grid-cols-[max-content_minmax(0,1fr)]">
                                <template x-for="([key, value], d) in row.details" x-bind:key="d">
                                    <div class="contents">
                                        <dt class="text-xs text-text-muted" x-text="detailLabel(key)"></dt>
                                        <dd class="m-0 text-[13px] whitespace-pre-line text-text [overflow-wrap:anywhere]" x-text="value"></dd>
                                    </div>
                                </template>
                            </dl>
                        </td>
                    </tr>
                </tbody>
            </template>
        </table>
        <p x-show="preview && preview.matches === 0" class="px-4 py-6 text-center text-[13px] text-text-muted" x-text="t('preview.noMatches', { query: query })"></p>
    </div>

    <div class="mt-3 flex flex-wrap items-center justify-end gap-3" x-show="preview && preview.pages > 1">
        <button type="button" class="mn-btn mn-btn-secondary mn-btn-small pointer-coarse:min-h-11" x-bind:disabled="! preview || preview.page === 0" x-on:click="goTo(preview.page - 1)">{{ $preview['previous'] }}</button>
        <span class="px-1.5 text-[13px] text-text-soft tabular-nums" x-text="pageLabel()"></span>
        <button type="button" class="mn-btn mn-btn-secondary mn-btn-small pointer-coarse:min-h-11" x-bind:disabled="! preview || preview.page >= preview.pages - 1" x-on:click="goTo(preview.page + 1)">{{ $preview['next'] }}</button>
    </div>
</div>

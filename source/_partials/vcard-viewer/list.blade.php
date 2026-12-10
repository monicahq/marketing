@php
    $list = $viewer['list'];
    $groups = ['details' => ['email', 'phone', 'bday', 'photo'], 'missing' => ['noemail', 'nophone'], 'issues' => ['issues']];
@endphp

{{-- The list: search, sort, filters, and the records that match. On a
     narrow screen it gives way to the selected record, and Back returns. --}}
<div class="flex min-h-0 min-w-0 flex-col md:border-r md:border-border" x-show="!narrow || !showDetail">
    <div class="flex flex-col gap-2 border-b border-border px-3.5 pt-3.5 pb-2.5">
        <label for="viewer-search" class="mn-sr">{{ $list['search'] }}</label>
        <div class="relative">
            <span aria-hidden="true" class="absolute top-2.5 left-2.5 flex text-text-muted">@include('_partials.icon', ['name' => 'search', 'size' => 15])</span>
            <input
                id="viewer-search"
                type="search"
                autocomplete="off"
                placeholder="{{ $list['search'] }}"
                aria-describedby="viewer-search-help"
                class="h-9 w-full rounded-md border border-border-strong bg-canvas pr-2.5 pl-8 text-[13.5px] text-text focus:border-focus focus:outline-2 focus:outline-offset-1 focus:outline-focus pointer-coarse:h-11"
                x-model="search"
                x-on:input="searched()"
            >
        </div>
        <p id="viewer-search-help" class="text-xs text-text-muted">{{ $list['searchHelp'] }}</p>

        <div class="flex flex-wrap items-center gap-1.5">
            <select aria-label="{{ $list['sortLabel'] }}" class="{{ $control }} min-w-0 flex-[1_1_120px] cursor-pointer px-2" x-model="sort" x-on:change="sorted()">
                @foreach ($list['sorts'] as $key => $sortLabel)
                    <option value="{{ $key }}">{{ $sortLabel }}</option>
                @endforeach
            </select>
            <button
                type="button"
                class="{{ $control }} tabular-nums hover:bg-hover disabled:cursor-default disabled:text-text-disabled disabled:hover:bg-canvas"
                x-bind:disabled="sort === 'original'"
                x-bind:aria-label="t('list.direction', { direction: directionLabel() })"
                x-on:click="flip()"
                x-text="directionLabel()"
            >{{ $list['ascending'] }}</button>
            <button
                type="button"
                class="inline-flex h-8 items-center gap-1.5 rounded-md border px-2.5 text-[13px] font-medium pointer-coarse:h-11"
                x-bind:class="filters.length > 0 ? 'border-primary bg-primary text-on-primary' : 'border-border-strong bg-canvas text-text hover:bg-hover'"
                x-bind:aria-expanded="filtersOpen"
                aria-controls="viewer-filters"
                x-on:click="filtersOpen = !filtersOpen"
            >@include('_partials.icon', ['name' => 'tag', 'size' => 15])<span x-text="filtersLabel()">{{ $list['filters'] }}</span></button>
        </div>

        <div id="viewer-filters" x-show="filtersOpen" style="display: none" class="flex flex-col gap-3 pt-2.5 pb-1">
            @foreach ($groups as $group => $items)
                <fieldset class="m-0 min-w-0 border-0 p-0">
                    <legend class="{{ $label }} mb-1.5 p-0">{{ $list['groups'][$group] }}</legend>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($items as $item)
                            <button type="button" class="mn-chip h-7 px-2.5 text-[12.5px]" x-bind:aria-pressed="filterOn('{{ $item }}')" x-on:click="toggleFilter('{{ $item }}')">
                                {{ $list['filterItems'][$item] }}<span class="mn-chip-count" x-text="number(filterCounts['{{ $item }}'] ?? 0)"></span>
                            </button>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
            <fieldset class="m-0 min-w-0 border-0 p-0" x-show="sources.length > 1">
                <legend class="{{ $label }} mb-1.5 p-0">{{ $list['groups']['source'] }}</legend>
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="source in sources" x-bind:key="source.id">
                        <button type="button" class="mn-chip h-7 max-w-full px-2.5 text-[12.5px]" x-bind:aria-pressed="filterOn(`src:${source.id}`)" x-on:click="toggleFilter(`src:${source.id}`)">
                            <span class="truncate" x-text="source.name"></span><span class="mn-chip-count" x-text="number(filterCounts[`src:${source.id}`] ?? 0)"></span>
                        </button>
                    </template>
                </div>
            </fieldset>
            <p class="text-xs text-text-muted">{{ $list['filterHelp'] }}</p>
        </div>

        <div class="flex min-h-6 items-center justify-between gap-2">
            <p aria-live="polite" class="text-small text-text-muted tabular-nums" x-text="countLabel()"></p>
            <button type="button" x-show="canClear()" class="text-small font-medium text-text underline decoration-border-strong underline-offset-3 hover:decoration-text" x-on:click="clearQuery()">{{ $list['clear'] }}</button>
        </div>
    </div>

    <ul aria-label="{{ $list['label'] }}" class="m-0 min-h-0 flex-auto list-none overflow-auto p-1.5">
        <template x-for="row in rows" x-bind:key="row.id">
            <li>
                <button
                    type="button"
                    class="flex min-h-13 w-full items-center gap-3 rounded-md px-2.5 py-2 text-left"
                    x-bind:class="row.id === selected ? 'bg-hover shadow-nav-active' : 'hover:bg-hover'"
                    x-bind:data-record="row.id"
                    x-bind:aria-current="row.id === selected ? 'true' : 'false'"
                    x-on:click="select(row.id)"
                >
                    <span class="grid size-8 flex-none place-items-center">
                        <template x-if="photo(row.id) !== ''">
                            <img x-bind:src="photo(row.id)" alt="" width="32" height="32" class="size-8 rounded-full object-cover">
                        </template>
                        <template x-if="photo(row.id) === '' && row.readable && row.initials !== ''">
                            <span aria-hidden="true" class="flex size-8 items-center justify-center rounded-full text-xs font-bold select-none" x-bind:class="tint(row.name)" x-text="row.initials"></span>
                        </template>
                        <template x-if="photo(row.id) === '' && (!row.readable || row.initials === '')">
                            <span aria-hidden="true" class="grid size-8 place-items-center rounded-full border border-dashed border-border-strong bg-surface text-text-muted">
                                <span x-show="row.readable">@include('_partials.icon', ['name' => 'profile', 'size' => 15])</span>
                                <span x-show="!row.readable">@include('_partials.icon', ['name' => 'info', 'size' => 15])</span>
                            </span>
                        </template>
                    </span>
                    <span class="flex min-w-0 flex-1 flex-col">
                        <span class="truncate text-[13.5px]" x-bind:class="row.readable && row.name !== '' ? 'font-semibold text-text' : 'font-medium text-text-secondary'" x-text="rowName(row)"></span>
                        <span class="truncate text-small text-text-muted" x-text="rowSecondary(row)"></span>
                    </span>
                    <span x-show="row.issues > 0" class="flex flex-none text-warning" x-bind:title="n('list.issues', row.issues)">
                        @include('_partials.icon', ['name' => 'info', 'size' => 15])
                        <span class="mn-sr" x-text="n('list.issues', row.issues)"></span>
                    </span>
                </button>
            </li>
        </template>
        <li x-show="rows.length < count" class="px-1 py-2">
            <button type="button" class="mn-btn mn-btn-secondary mn-btn-small w-full" x-on:click="more()" x-text="moreLabel()"></button>
        </li>
        <li x-show="count === 0" class="px-4 py-10 text-center">
            <p class="text-[14px] font-semibold text-text">{{ $list['noResults'] }}</p>
            <p class="mt-1 mb-3.5 text-body text-text-muted text-pretty [overflow-wrap:anywhere]" x-text="noResultsBody()"></p>
            <button type="button" class="mn-btn mn-btn-secondary mn-btn-small" x-on:click="clearQuery()">{{ $list['clear'] }}</button>
        </li>
    </ul>
</div>

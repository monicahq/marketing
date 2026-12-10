@php
    $detail = $viewer['detail'];
    $copyButton = 'h-7 flex-none rounded-md px-2 text-small font-medium text-text-soft hover:bg-hover hover:text-text pointer-coarse:h-11';
    $tabs = ['overview' => $detail['overview'], 'properties' => $detail['properties'], 'raw' => $detail['raw']];
@endphp

{{-- The selected record. On a narrow screen it replaces the list until Back. --}}
<div class="min-h-0 min-w-0 md:overflow-auto" x-show="!narrow || showDetail">
    <div x-show="detail === null" class="flex h-full min-h-70 flex-col items-center justify-center gap-1 px-6 py-10 text-center">
        <p class="text-[15px] font-semibold text-text">{{ $viewer['list']['noSelection'] }}</p>
        <p class="max-w-[340px] text-body text-text-muted">{{ $viewer['list']['noSelectionBody'] }}</p>
    </div>

    <template x-if="detail !== null">
        <article aria-labelledby="detail-name">
            <div class="px-4 pt-5 md:px-6">
                <button type="button" x-show="narrow" class="{{ $ghost }} -ml-2.5 mb-3 min-h-10" x-on:click="back()">
                    @include('_partials.icon', ['name' => 'chevron-left', 'size' => 15]){{ $detail['back'] }}
                </button>

                <div class="flex flex-wrap items-start gap-4">
                    <div class="grid size-14 flex-none place-items-center">
                        <template x-if="photo(detail.id) !== ''">
                            <img x-bind:src="photo(detail.id)" alt="" width="56" height="56" class="size-14 rounded-full object-cover">
                        </template>
                        <template x-if="photo(detail.id) === '' && detail.readable && detail.initials !== ''">
                            <span aria-hidden="true" class="flex size-14 items-center justify-center rounded-full text-[21px] font-bold select-none" x-bind:class="tint(detail.name)" x-text="detail.initials"></span>
                        </template>
                        <template x-if="photo(detail.id) === '' && (!detail.readable || detail.initials === '')">
                            <span aria-hidden="true" class="grid size-14 place-items-center rounded-full border border-dashed border-border-strong bg-surface text-text-muted">@include('_partials.icon', ['name' => 'profile', 'size' => 22])</span>
                        </template>
                    </div>
                    <div class="min-w-0 flex-[1_1_220px]">
                        <h3 id="detail-name" tabindex="-1" class="text-heading font-semibold text-text [overflow-wrap:anywhere] focus:outline-none" x-text="detailName()"></h3>
                        <p x-show="detail.role !== ''" class="text-body text-text-secondary [overflow-wrap:anywhere]" x-text="detail.role"></p>
                        <p x-show="!detail.readable" class="text-body text-text-secondary">{{ $detail['unreadableSub'] }}</p>
                        <p class="mt-0.5 text-small text-text-muted [overflow-wrap:anywhere]" x-text="detailMeta()"></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" x-show="detail.readable" class="mn-btn mn-btn-secondary mn-btn-small" x-on:click="copyDetails()">{{ $detail['copyDetails'] }}</button>
                        <button
                            type="button"
                            class="mn-btn mn-btn-primary mn-btn-small"
                            x-bind:disabled="!detail.downloadable"
                            x-bind:aria-describedby="detail.downloadable ? null : 'detail-no-download'"
                            x-on:click="download()"
                        >@include('_partials.icon', ['name' => 'download', 'size' => 15]){{ $detail['download'] }}</button>
                    </div>
                </div>
                <p id="detail-no-download" x-show="!detail.downloadable" class="mt-2 text-small text-text-muted text-pretty">{{ $detail['downloadUnavailable'] }}</p>

                {{-- What to check in this record, most serious first. --}}
                <div
                    x-show="issues().length > 0"
                    role="note"
                    class="mt-4.5 rounded-lg border px-3.5 py-3"
                    x-bind:class="issuesTone() === 'danger' ? 'border-danger-edge bg-danger-subtle' : issuesTone() === 'warning' ? 'border-warning-edge bg-warning-subtle' : 'border-border bg-surface'"
                >
                    <p class="flex items-center gap-2 text-body font-semibold text-text">
                        <span class="flex" x-bind:class="issuesTone() === 'danger' ? 'text-danger' : issuesTone() === 'warning' ? 'text-warning' : 'text-text-muted'">@include('_partials.icon', ['name' => 'info', 'size' => 16])</span>
                        <span x-text="issuesTitle()"></span>
                    </p>
                    <ul class="m-0 mt-2 flex list-none flex-col gap-1.5 p-0 pl-6">
                        <template x-for="(issue, index) in issues()" x-bind:key="`${detail.id}:${index}`">
                            <li class="flex flex-wrap items-baseline gap-x-2 gap-y-1 text-[13px] text-text-secondary">
                                <span
                                    class="mn-badge"
                                    x-bind:class="issue.severity === 'error' ? 'mn-badge-danger' : issue.severity === 'warning' ? 'mn-badge-warning' : 'mn-badge-neutral'"
                                    x-text="t(`detail.severity.${issue.severity}`)"
                                ></span>
                                <span x-show="where(issue) !== ''" class="font-mono text-xs text-text-soft" x-text="where(issue)"></span>
                                <span class="min-w-0 flex-[1_1_240px] text-pretty" x-text="message(issue)"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                <div role="tablist" aria-label="{{ $detail['tabs'] }}" class="mn-tabs mt-4.5" x-on:keydown="tabKey($event)">
                    @foreach ($tabs as $key => $tabLabel)
                        <button
                            type="button"
                            role="tab"
                            id="viewer-tab-{{ $key }}"
                            aria-controls="viewer-panel-{{ $key }}"
                            class="mn-tab"
                            x-bind:aria-selected="tab === '{{ $key }}' ? 'true' : 'false'"
                            x-bind:tabindex="tab === '{{ $key }}' ? 0 : -1"
                            @if ($key !== 'raw') x-show="detail.readable" @endif
                            x-on:click="selectTab('{{ $key }}')"
                        >{{ $tabLabel }}</button>
                    @endforeach
                </div>
            </div>

            <div class="px-4 pt-5 pb-8 md:px-6">
                @include('_partials.vcard-viewer.overview')
                @include('_partials.vcard-viewer.properties')
                @include('_partials.vcard-viewer.raw')
            </div>
        </article>
    </template>
</div>

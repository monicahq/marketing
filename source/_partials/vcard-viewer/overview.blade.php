{{-- The Overview: what the record says, grouped as a person reads it. Each
     value is the file's own text, and each can be copied on its own. --}}
<div id="viewer-panel-overview" role="tabpanel" aria-labelledby="viewer-tab-overview" tabindex="0" x-show="tab === 'overview'" class="flex flex-col gap-7 focus:outline-none">
    <template x-for="section in detail.sections" x-bind:key="`${detail.id}:${section.key}`">
        <section>
            <h4 class="{{ $label }} mb-1.5" x-text="sectionTitle(section)"></h4>
            <dl class="m-0">
                <template x-for="(row, index) in section.rows" x-bind:key="`${detail.id}:${section.key}:${index}`">
                    <div class="flex flex-wrap items-start gap-x-4 gap-y-0.5 border-b border-border-subtle py-2">
                        <dt class="flex-[0_0_132px] pt-px text-[13px] text-text-muted [overflow-wrap:anywhere]" x-text="rowLabel(row)"></dt>
                        <dd class="m-0 flex min-w-0 flex-[1_1_220px] flex-col gap-0.5">
                            <span class="text-[13.5px] whitespace-pre-wrap text-text [overflow-wrap:anywhere]" x-bind:class="row.mono ? 'font-mono text-[12.5px]' : ''" x-text="rowValue(row)"></span>
                            <span x-show="rowNote(row) !== ''" class="text-small text-warning" x-text="rowNote(row)"></span>
                        </dd>
                        <button
                            type="button"
                            x-show="row.labelKey !== 'photo'"
                            class="{{ $copyButton }} ml-auto"
                            x-bind:aria-label="t('detail.copyValue', { label: rowLabel(row) })"
                            x-on:click="copyValue(row.value)"
                        >{{ $detail['copy'] }}</button>
                    </div>
                </template>
            </dl>
        </section>
    </template>
</div>

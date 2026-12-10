@php
    $properties = $viewer['properties'];
@endphp

{{-- Every property of the record, in the order of the file, custom ones
     included: custom does not mean invalid. A binary value (a photo, a
     sound) is described, never printed. --}}
<div id="viewer-panel-properties" role="tabpanel" aria-labelledby="viewer-tab-properties" tabindex="0" x-show="tab === 'properties'" style="display: none" class="focus:outline-none">
    <p class="mb-2.5 text-small text-text-muted text-pretty">{{ $properties['intro'] }}</p>
    <ol class="m-0 list-none border-t border-border p-0">
        <template x-for="(property, index) in detail.properties" x-bind:key="`${detail.id}:${index}`">
            <li class="flex flex-col gap-1 border-b border-border-subtle py-2.5">
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1.5">
                    <span class="font-mono text-[12.5px] font-semibold text-text [overflow-wrap:anywhere]" x-text="propertyName(property)"></span>
                    <template x-for="param in propertyParams(property)">
                        <span class="rounded-xs border border-border bg-surface px-1.5 font-mono text-[11.5px] leading-4.5 text-text-soft [overflow-wrap:anywhere]" x-text="param"></span>
                    </template>
                    <span x-show="!property.known" class="mn-badge mn-badge-neutral">{{ $properties['custom'] }}</span>
                    <template x-if="propertyIssue(property) !== undefined">
                        <span class="mn-badge" x-bind:class="propertyIssue(property).severity === 'error' ? 'mn-badge-danger' : 'mn-badge-warning'" x-text="t(`detail.severity.${propertyIssue(property).severity}`)"></span>
                    </template>
                    <span class="ml-auto flex items-center gap-1">
                        <span class="text-xs text-text-muted tabular-nums" x-text="t('properties.line', { line: property.line })"></span>
                        <button
                            type="button"
                            x-show="property.value !== null"
                            class="{{ $copyButton }}"
                            x-bind:aria-label="t('properties.copy', { name: property.name })"
                            x-on:click="copyValue(property.value)"
                        >{{ $detail['copy'] }}</button>
                    </span>
                </div>
                <p x-show="property.value === null" class="text-[13px] text-text-secondary" x-text="t('properties.binary', { size: size(property.binaryBytes ?? 0) })"></p>
                <template x-if="property.value !== null">
                    <div class="flex flex-col gap-1">
                        <p class="text-[13.5px] whitespace-pre-wrap text-text [overflow-wrap:anywhere]" x-text="propertyValue(property, index)"></p>
                        <button
                            type="button"
                            x-show="propertyLong(property)"
                            class="self-start py-0.5 text-small font-medium text-text underline decoration-border-strong underline-offset-3 hover:decoration-text"
                            x-bind:aria-expanded="open.includes(index)"
                            x-on:click="toggleProperty(index)"
                            x-text="open.includes(index) ? t('properties.showLess') : t('properties.showAll', { count: number(property.value.length) })"
                        ></button>
                    </div>
                </template>
                <template x-if="propertyIssue(property) !== undefined">
                    <p class="text-small text-text-secondary" x-text="message(propertyIssue(property))"></p>
                </template>
            </li>
        </template>
    </ol>
</div>

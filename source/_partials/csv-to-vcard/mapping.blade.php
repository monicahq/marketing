@php
    $mapping = $converter['mapping'];
    $sections = [];

    foreach (['givenName' => 'name', 'familyName' => 'name', 'additionalName' => 'name', 'namePrefix' => 'name', 'nameSuffix' => 'name', 'fullName' => 'name', 'nickname' => 'name',
              'email' => 'email', 'emailType' => 'email', 'phone' => 'phone', 'phoneType' => 'phone',
              'addressStreet' => 'address', 'addressExtended' => 'address', 'addressPoBox' => 'address', 'addressLocality' => 'address', 'addressRegion' => 'address', 'addressPostalCode' => 'address', 'addressCountry' => 'address', 'addressType' => 'address',
              'company' => 'work', 'department' => 'work', 'title' => 'work', 'role' => 'work',
              'birthday' => 'dates', 'anniversary' => 'dates',
              'url' => 'other', 'urlType' => 'other', 'note' => 'other', 'category' => 'other', 'uid' => 'other'] as $key => $section) {
        $sections[$section][] = $key;
    }
@endphp

{{--
    One row per column of each distinct set of headings: the heading, its
    first value, and a native select of the closed list of vCard fields
    (contact-engine/mapping/registry.ts, in the same order). A field of an
    email, phone, address or website asks which one it fills and, for a
    value, which label to give it. Files with equal headings share one
    mapping, so a second export of the same spreadsheet needs nothing.
    Three columns from `md`, a card per column below it.
--}}
<template x-for="schema in summary ? summary.mappings : []" x-bind:key="schema.schemaKey">
    <div class="border-t border-border px-5 py-6">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div class="min-w-0">
                <h3 class="{{ $heading }}">{{ $mapping['title'] }}</h3>
                <p class="mt-0.5 text-[13px] text-text-muted [overflow-wrap:anywhere]" x-text="schemaTitle(schema)"></p>
            </div>
            <button type="button" class="mn-btn mn-btn-ghost mn-btn-small pointer-coarse:min-h-11" x-on:click="suggestAgain(schema)">{{ $mapping['reset'] }}</button>
        </div>
        <p class="mb-4 max-w-[640px] text-[13px] text-text-secondary text-pretty">{{ $mapping['help'] }}</p>

        <div class="hidden grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1.3fr)] gap-4 border-b border-border px-3 pb-2 text-xs font-medium text-text-muted md:grid" aria-hidden="true">
            <span>{{ $mapping['heading'] }}</span><span>{{ $mapping['example'] }}</span><span>{{ $mapping['target'] }}</span>
        </div>
        <ul class="flex flex-col gap-2 md:gap-0">
            <template x-for="entry in schema.columns" x-bind:key="entry.column">
                <li
                    class="grid gap-3 rounded-lg border px-3 py-3 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1.3fr)] md:gap-4 md:rounded-none md:border-0 md:border-b md:border-border-subtle"
                    x-bind:class="['collision', 'typeless'].includes(status(schema, entry)) ? 'border-danger-edge bg-danger-subtle' : 'border-border'"
                >
                    <div class="min-w-0">
                        <p class="text-[13.5px] font-semibold text-text [overflow-wrap:anywhere]" x-text="heading(schema, entry.column)"></p>
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-[13px] text-text-secondary" x-bind:title="example(schema, entry.column)">
                            <span class="text-xs text-text-muted md:hidden">{{ $mapping['example'] }}: </span><span x-text="example(schema, entry.column) || '—'"></span>
                        </p>
                    </div>
                    <div class="flex min-w-0 flex-col gap-2">
                        <select
                            class="{{ $select }}"
                            x-bind:aria-label="t('mapping.targetFor', { column: heading(schema, entry.column) })"
                            x-bind:value="targetValue(entry)"
                            x-on:change="setTarget(schema, entry, $event.target.value)"
                        >
                            <option value="">{{ $mapping['choose'] }}</option>
                            <option value="ignore">{{ $mapping['ignore'] }}</option>
                            @foreach ($sections as $section => $keys)
                                <optgroup label="{{ $converter['sections'][$section] }}">
                                    @foreach ($keys as $key)
                                        <option value="{{ $key }}">{{ $converter['targets'][$key] }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <div x-show="isGroup(entry)" class="grid grid-cols-2 gap-2">
                            <select
                                class="{{ $select }}"
                                x-bind:aria-label="t('mapping.valueFor', { column: heading(schema, entry.column) })"
                                x-on:change="setGroup(schema, entry, $event.target.value)"
                            >
                                <template x-for="number in groupOptions(schema, entry)" x-bind:key="number">
                                    <option x-bind:value="number" x-bind:selected="number === groupOf(entry)" x-text="t('mapping.valueNumber', { number: number })"></option>
                                </template>
                            </select>
                            <select
                                x-show="acceptsType(entry)"
                                class="{{ $select }}"
                                x-bind:aria-label="t('mapping.typeFor', { column: heading(schema, entry.column) })"
                                x-on:change="setFixedType(schema, entry, $event.target.value)"
                            >
                                <option value="" x-bind:selected="fixedTypeOf(entry) === ''">{{ $mapping['noType'] }}</option>
                                <template x-for="type in fixedTypes(entry)" x-bind:key="type">
                                    <option x-bind:value="type" x-bind:selected="fixedTypeOf(entry) === type" x-text="t('types.' + type)"></option>
                                </template>
                            </select>
                        </div>
                        <p class="flex items-start gap-1.5 text-[12.5px]" x-bind:class="{ 'text-danger': ['collision', 'typeless'].includes(status(schema, entry)), 'text-warning': status(schema, entry) === 'unassigned', 'text-text-muted': ['mapped', 'ignored'].includes(status(schema, entry)) }">
                            <span aria-hidden="true" class="mt-0.5 inline-flex flex-none" x-show="['collision', 'typeless'].includes(status(schema, entry))">@include('_partials.icon', ['name' => 'info', 'size' => 13])</span>
                            <span aria-hidden="true" class="mt-0.5 inline-flex flex-none" x-show="status(schema, entry) === 'mapped'">@include('_partials.icon', ['name' => 'check', 'size' => 13])</span>
                            <span x-text="statusText(schema, entry)"></span>
                        </p>
                    </div>
                </li>
            </template>
        </ul>
    </div>
</template>

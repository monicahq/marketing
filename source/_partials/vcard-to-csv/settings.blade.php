@php
    // The columns of Standard CSV, grouped as the design groups them. The
    // file keeps its own fixed order whatever order these are ticked in.
    $groups = [
        'name' => ['firstName', 'lastName', 'fullName', 'additionalNames', 'prefix', 'suffix', 'nickname'],
        'contact' => ['emails', 'phones', 'urls'],
        'work' => ['company', 'department', 'title', 'role'],
        'dates' => ['birthday', 'anniversary'],
        'places' => ['addresses'],
        'other' => ['notes', 'categories', 'uid'],
    ];
    $all = array_merge(...array_values($groups));
    $defaults = ['firstName', 'lastName', 'fullName', 'emails', 'phones', 'birthday', 'company', 'addresses', 'notes'];
    $options = $converter['options'];
    $fieldLabel = 'mb-1.5 text-xs font-medium text-text-soft';
@endphp

<div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] gap-8 border-t border-border px-5 py-6">
    <fieldset class="m-0 min-w-0 border-0 p-0">
        <legend class="{{ $heading }} mb-3 p-0">{{ $converter['format']['legend'] }}</legend>
        <div class="flex flex-col gap-2">
            @foreach (['standard', 'google', 'outlook'] as $profile)
                <label class="mn-option-row items-start gap-3 rounded-lg px-3.5 py-3">
                    <input type="radio" name="vcard-profile" value="{{ $profile }}" class="mt-0.75 size-4 flex-none accent-primary" x-model="profile" x-on:change="changed()" @if ($profile === 'standard') checked @endif>
                    <span class="flex min-w-0 flex-col gap-0.5">
                        <span class="text-[13.5px] font-semibold text-text">{{ $converter['format'][$profile]['label'] }}</span>
                        <span class="text-[12.5px] leading-[1.45] text-text-muted">{{ $converter['format'][$profile]['description'] }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <div class="min-w-0">
        <h3 class="{{ $heading }} mb-3">{{ $options['title'] }}</h3>

        <div x-show="isStandard()" class="flex flex-col gap-5">
            <div>
                <p id="vcard-delimiter" class="{{ $fieldLabel }}">{{ $options['delimiter'] }}</p>
                <div role="group" aria-labelledby="vcard-delimiter" class="inline-flex gap-0.5 rounded-lg border border-border bg-hover p-0.75">
                    @foreach ([',' => 'comma', ';' => 'semicolon'] as $character => $name)
                        <button
                            type="button"
                            class="min-h-8 cursor-pointer rounded-md px-3.5 text-[13px] font-medium pointer-coarse:min-h-11"
                            x-bind:aria-pressed="delimiter === '{{ $character }}'"
                            x-bind:class="delimiter === '{{ $character }}' ? 'bg-canvas text-text shadow-nav-active' : 'text-text-secondary hover:text-text'"
                            x-on:click="setDelimiter('{{ $character }}')"
                        >{{ $options[$name] }}</button>
                    @endforeach
                </div>
                <p class="mt-1.5 text-[12.5px] text-text-muted">{{ $options['delimiterHelp'] }}</p>
            </div>

            <label class="mn-checkbox items-center text-[13.5px] text-text pointer-coarse:min-h-11">
                <input type="checkbox" class="peer mn-sr" x-model="bom" x-on:change="changed()" checked>
                <span class="mn-mark size-4 rounded-xs peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-focus">@include('_partials.icon', ['name' => 'check', 'size' => 12])</span>
                {{ $options['bom'] }}
            </label>

            <button
                type="button"
                class="flex min-h-11 w-full cursor-pointer items-center justify-between gap-3 rounded-md border border-border bg-canvas px-3.5 text-[13.5px] font-medium text-text transition-colors duration-150 hover:bg-hover"
                aria-controls="vcard-columns"
                x-bind:aria-expanded="columnsOpen"
                x-on:click="columnsOpen = ! columnsOpen"
            >
                <span>{{ $options['columns'] }}</span>
                <span class="flex items-center gap-2 text-[13px] font-normal text-text-muted">
                    <span x-text="t('options.columnCount', { selected: fields.length, total: fieldTotal })"></span>
                    <span x-bind:class="columnsOpen ? 'rotate-180' : ''" class="inline-flex transition-transform duration-150 motion-reduce:transition-none">@include('_partials.icon', ['name' => 'chevron-down', 'size' => 15])</span>
                </span>
            </button>
        </div>

        {{-- Google Contacts and Outlook: fixed columns and options. --}}
        <div x-show="! isStandard()" class="flex flex-col gap-3">
            <p class="text-[13.5px] text-text-secondary text-pretty" x-text="t('preset.' + profile)"></p>
            <template x-if="preview && preview.presetDropped > 0">
                <div class="flex flex-col gap-3">
                    <div class="mn-notice mn-notice-warning flex-col gap-1" role="note">
                        <p class="text-body font-semibold text-text" x-text="n('preset.dropped', preview.presetDropped, { format: t('format.' + profile + '.label') })"></p>
                        <p class="text-body text-text-secondary text-pretty" x-text="t('preset.droppedBody.' + profile)"></p>
                    </div>
                    <div><button type="button" class="mn-btn mn-btn-secondary mn-btn-small pointer-coarse:min-h-11" x-on:click="useStandard()">{{ $converter['preset']['useStandard'] }}</button></div>
                </div>
            </template>
        </div>
    </div>
</div>

<div id="vcard-columns" x-show="isStandard() && columnsOpen" class="mx-5 mb-6 rounded-lg border border-border bg-surface px-4.5 pt-4.5 pb-4">
    <div class="mb-3.5 flex flex-wrap items-center justify-between gap-2">
        <p class="text-[13px] text-text-muted">{{ $options['columnsHelp'] }}</p>
        <div class="flex flex-wrap gap-1">
            <button type="button" class="mn-btn mn-btn-ghost mn-btn-small pointer-coarse:min-h-11" x-on:click="selectFields({{ json_encode($all) }})">{{ $options['all'] }}</button>
            <button type="button" class="mn-btn mn-btn-ghost mn-btn-small pointer-coarse:min-h-11" x-on:click="selectFields({{ json_encode($defaults) }})">{{ $options['reset'] }}</button>
            <button type="button" class="mn-btn mn-btn-ghost mn-btn-small pointer-coarse:min-h-11" x-on:click="selectFields([])">{{ $options['none'] }}</button>
        </div>
    </div>
    <div class="grid grid-cols-[repeat(auto-fill,minmax(160px,1fr))] gap-x-6 gap-y-5">
        @foreach ($groups as $group => $keys)
            <fieldset class="m-0 min-w-0 border-0 p-0">
                <legend class="{{ $eyebrow }} mb-2 p-0">{{ $converter['groups'][$group] }}</legend>
                <div class="flex flex-col gap-1.5">
                    @foreach ($keys as $key)
                        <label class="mn-checkbox items-center text-[13.5px] text-text pointer-coarse:min-h-11">
                            <input type="checkbox" class="peer mn-sr" value="{{ $key }}" x-model="fields" x-on:change="changed()" @if (in_array($key, $defaults, true)) checked @endif>
                            <span class="mn-mark size-4 rounded-xs peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-focus">@include('_partials.icon', ['name' => 'check', 'size' => 12])</span>
                            {{ $converter['fields'][$key] }}
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
    </div>
</div>

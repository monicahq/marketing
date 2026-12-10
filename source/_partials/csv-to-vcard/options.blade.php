@php
    $options = $converter['options'];
    $fieldLabel = 'mb-1.5 block text-xs font-medium text-text-soft';
@endphp

{{-- What the file is written as. Every change asks the worker again, so the
     preview, the counts and the go-ahead follow it. --}}
<div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))] gap-8 border-t border-border px-5 py-6">
    <fieldset class="m-0 min-w-0 border-0 p-0">
        <legend class="{{ $heading }} mb-3 p-0">{{ $options['version'] }}</legend>
        <div class="flex flex-col gap-2">
            @foreach ($options['versions'] as $version => $description)
                <label class="mn-option-row items-start gap-3 rounded-lg px-3.5 py-3">
                    <input type="radio" name="csv-version" value="{{ $version }}" class="mt-0.75 size-4 flex-none accent-primary" x-model="version" x-on:change="changed()" @if ($version === '3.0') checked @endif>
                    <span class="text-[13.5px] text-text">{{ $description }}</span>
                </label>
            @endforeach
        </div>
        <p class="mt-2 text-[12.5px] text-text-muted">{{ $options['versionHelp'] }}</p>
    </fieldset>

    <div class="flex min-w-0 flex-col gap-5">
        <h3 class="{{ $heading }}">{{ $options['title'] }}</h3>
        <label>
            <span class="{{ $fieldLabel }}">{{ $options['dateFormat'] }}</span>
            <select class="{{ $select }}" x-model="dateFormat" x-on:change="changed()" aria-describedby="csv-date-help">
                @foreach ($options['dateFormats'] as $format => $name)
                    <option value="{{ $format }}">{{ $name }}</option>
                @endforeach
            </select>
            <span id="csv-date-help" class="mt-1.5 block text-[12.5px] text-text-muted">{{ $options['dateHelp'] }}</span>
        </label>
        <div>
            <label class="mn-checkbox items-start text-[13.5px] text-text pointer-coarse:min-h-11">
                <input type="checkbox" class="peer mn-sr" x-model="nameFallback" x-on:change="changed()" aria-describedby="csv-fallback-help">
                <span class="mn-mark mt-0.5 size-4 flex-none rounded-xs peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-focus">@include('_partials.icon', ['name' => 'check', 'size' => 12])</span>
                {{ $options['nameFallback'] }}
            </label>
            <p id="csv-fallback-help" class="mt-1.5 text-[12.5px] text-text-muted">{{ $options['nameFallbackHelp'] }}</p>
        </div>
    </div>
</div>

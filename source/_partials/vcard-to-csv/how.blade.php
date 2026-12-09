@php
    $how = $copy['how'];
    $vignette = 'grid h-35 place-items-center rounded-lg border border-border bg-surface px-5';
    $tile = 'rounded-md border border-border bg-canvas shadow-panel';
@endphp

<section aria-labelledby="vcard-how" class="mt-section-sm border-t border-border py-section-sm lg:mt-section lg:py-section">
    <div class="{{ $container }}">
        <p class="{{ $eyebrow }} mb-3">{{ $how['eyebrow'] }}</p>
        <h2 id="vcard-how" class="{{ $sectionTitle }} max-w-[640px]">{{ $how['title'] }}</h2>

        <ol class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($how['steps'] as $step)
                <li class="flex flex-col gap-5">
                    {{-- A small drawing of each step, decorative: the text under it says it all. --}}
                    <div aria-hidden="true" class="{{ $vignette }}">
                        @if ($loop->index === 0)
                            <div class="{{ $tile }} flex w-full max-w-60 items-center gap-3 px-3.5 py-3">
                                <div class="grid size-8 flex-none place-items-center rounded-md border border-border bg-surface text-text-soft">@include('_partials.icon', ['name' => 'file', 'size' => 15])</div>
                                <div class="min-w-0"><p class="truncate text-[13px] font-semibold text-text">{{ $how['file'] }}</p><p class="text-xs text-text-muted">{{ $how['fileMeta'] }}</p></div>
                            </div>
                        @elseif ($loop->index === 1)
                            <div class="flex w-full max-w-60 flex-col gap-1.5">
                                @foreach (['standard', 'google', 'outlook'] as $profile)
                                    <div class="flex items-center gap-2.5 rounded-md border px-3 py-1.5 text-[13px] {{ $loop->first ? 'border-border-strong bg-canvas text-text' : 'border-border bg-canvas/60 text-text-secondary' }}">
                                        <span class="grid size-3.5 place-items-center rounded-full border {{ $loop->first ? 'border-text' : 'border-border-strong' }}">@if ($loop->first)<span class="size-1.5 rounded-full bg-text"></span>@endif</span>
                                        {{ $copy['converter']['format'][$profile]['label'] }}
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="{{ $tile }} w-full max-w-60 overflow-hidden text-xs">
                                @foreach ([['First Name', 'Last Name', 'Email 1'], ['Alice', 'Martin', 'alice@exa…'], ['Théo', 'Dubois', 'theo@exa…']] as $cells)
                                    <div class="grid grid-cols-3 {{ $loop->first ? 'bg-surface font-medium text-text-muted' : 'border-t border-border-subtle text-text-secondary' }}">
                                        @foreach ($cells as $cell)<span class="truncate px-2.5 py-1.5">{{ $cell }}</span>@endforeach
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div>
                        <p aria-hidden="true" class="mb-2 font-mono text-xs text-text-muted">{{ $loop->iteration }}</p>
                        <h3 class="text-lede-sm font-semibold tracking-[-0.01em]">{{ $step['title'] }}</h3>
                        <p class="mt-1.5 text-body text-text-secondary text-pretty">{{ $step['body'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>

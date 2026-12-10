@php
    $how = $copy['how'];
    $vignette = 'grid h-35 place-items-center rounded-lg border border-border bg-surface px-5';
    $tile = 'rounded-md border border-border bg-canvas shadow-panel';
@endphp

<section aria-labelledby="viewer-how" class="mt-section-sm border-t border-border py-section-sm lg:mt-section lg:py-section">
    <div class="{{ $container }}">
        <p class="{{ $eyebrow }} mb-3">{{ $how['eyebrow'] }}</p>
        <h2 id="viewer-how" class="{{ $sectionTitle }} max-w-[640px]">{{ $how['title'] }}</h2>

        <ol class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($how['steps'] as $step)
                <li class="flex flex-col gap-5">
                    {{-- A small drawing of each step, decorative: the text under it says it all. --}}
                    <div aria-hidden="true" class="{{ $vignette }}">
                        @if ($loop->index === 0)
                            <div class="{{ $tile }} flex w-full max-w-60 items-center gap-3 px-3.5 py-3">
                                <div class="grid size-8 flex-none place-items-center rounded-md border border-border bg-surface text-text-soft">@include('_partials.icon', ['name' => 'file', 'size' => 15])</div>
                                <div class="min-w-0"><p class="truncate font-mono text-[13px] font-semibold text-text">contacts.vcf</p><p class="text-xs text-text-muted">vCard 3.0</p></div>
                            </div>
                        @elseif ($loop->index === 1)
                            <div class="{{ $tile }} flex w-full max-w-60 flex-col gap-1 p-1.5">
                                @foreach (['Alice Martin', 'Kenji Watanabe', 'Théo Dubois'] as $name)
                                    <div class="flex items-center gap-2.5 rounded-sm px-2 py-1.5 {{ $loop->first ? 'bg-hover' : '' }}">
                                        @include('_partials.avatar-initials', ['name' => $name, 'size' => 22])
                                        <span class="truncate text-[13px] font-medium text-text">{{ $name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="{{ $tile }} flex w-full max-w-60 flex-col gap-1.5 px-3.5 py-3 font-mono text-[11.5px] text-text-soft">
                                <span>BEGIN:VCARD</span>
                                <span>FN:Alice Martin</span>
                                <span>END:VCARD</span>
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

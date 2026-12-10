@php
    $how = $copy['how'];
    $vignette = 'grid h-35 place-items-center rounded-lg border border-border bg-surface px-5';
    $tile = 'rounded-md border border-border bg-canvas shadow-panel';
@endphp

<section aria-labelledby="merger-how" class="mt-section-sm border-t border-border py-section-sm lg:mt-section lg:py-section">
    <div class="{{ $container }}">
        <p class="{{ $eyebrow }} mb-3">{{ $how['eyebrow'] }}</p>
        <h2 id="merger-how" class="{{ $sectionTitle }} max-w-[640px]">{{ $how['title'] }}</h2>

        <ol class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($how['steps'] as $step)
                <li class="flex flex-col gap-5">
                    {{-- A small drawing of each step, decorative: the text under it says it all.
                         File names stay as they are in every language, as a file's would. --}}
                    <div aria-hidden="true" class="{{ $vignette }}">
                        @if ($loop->index === 0)
                            <div class="flex w-full max-w-60 flex-col gap-1.5">
                                @foreach (['iPhone 2019.vcf', 'Google Contacts.vcf', 'Work Outlook.vcf'] as $name)
                                    <div class="{{ $tile }} flex items-center gap-2.5 px-3 py-2">
                                        <span class="flex text-text-muted">@include('_partials.icon', ['name' => 'grip', 'size' => 13])</span>
                                        <span class="truncate font-mono text-xs font-semibold text-text">{{ $name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($loop->index === 1)
                            <div class="flex w-full max-w-60 flex-col gap-1.5">
                                @foreach (['Preserve', 'Convert'] as $mode)
                                    <div class="{{ $tile }} flex items-center gap-2.5 px-3 py-2.5">
                                        <span class="size-3.5 flex-none rounded-full border-[1.5px] {{ $loop->first ? 'border-[4px] border-text' : 'border-border-strong' }}"></span>
                                        <span class="h-1.5 rounded-xs {{ $loop->first ? 'w-3/5 bg-text-soft' : 'w-2/5 bg-border-strong' }}"></span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="{{ $tile }} flex w-full max-w-60 items-center gap-3 px-3.5 py-3">
                                <div class="grid size-8 flex-none place-items-center rounded-md border border-border bg-surface text-text-soft">@include('_partials.icon', ['name' => 'download', 'size' => 15])</div>
                                <div class="min-w-0"><p class="truncate font-mono text-[13px] font-semibold text-text">merged-contacts.vcf</p><p class="text-xs text-text-muted">vCard</p></div>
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

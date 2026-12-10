@php
    $hero = $copy['hero'];
@endphp

{{-- No picture yet: the panda illustrations are the owner's to commission,
     and the first converter's pair shows the other direction. The space the
     design gives one holds a drawing of the conversion in markup instead,
     decorative, because the headline says it. --}}
<section class="flex flex-wrap items-end justify-between gap-8 pt-10 pb-9">
    <div class="min-w-0 max-w-[640px] flex-[1_1_520px]">
        <p class="{{ $eyebrow }} mb-3.5">{{ $hero['eyebrow'] }}</p>
        <h1 class="text-[clamp(32px,5vw,46px)] leading-[1.08] font-semibold tracking-[-0.035em] text-balance">{{ $hero['title'] }}</h1>
        <p class="mt-4.5 max-w-[520px] text-[17px] leading-[1.55] text-text-secondary text-pretty">{{ $hero['lede'] }}</p>
        <ul class="mt-6 flex flex-wrap gap-x-5.5 gap-y-2.5 text-[13px] text-text-soft">
            @foreach ($hero['chips'] as $chip)
                <li class="flex items-center gap-1.75">@include('_partials.icon', ['name' => $chip['icon'], 'size' => 15]){{ $chip['label'] }}</li>
            @endforeach
        </ul>
    </div>

    <div aria-hidden="true" class="relative hidden h-44 w-55 max-w-full flex-none md:block">
        <div class="absolute top-4 left-0 w-30 overflow-hidden rounded-md border border-border bg-canvas text-[10px] shadow-panel">
            @foreach ([['a', 'b'], ['', ''], ['', ''], ['', '']] as $cells)
                <div class="grid grid-cols-2 {{ $loop->first ? 'bg-surface' : 'border-t border-border-subtle' }}">
                    @foreach ($cells as $cell)<span class="px-2 py-1.5"><span class="block h-1 rounded-xs {{ $loop->parent->first ? 'bg-text-soft' : 'bg-border-strong' }}"></span></span>@endforeach
                </div>
            @endforeach
        </div>
        <div class="absolute top-16 left-27 grid size-7 place-items-center rounded-full border border-border bg-canvas text-text-soft">@include('_partials.icon', ['name' => 'arrow-right', 'size' => 14])</div>
        <div class="absolute top-6 right-0 flex h-28 w-20 flex-col gap-2 rounded-md border border-border-strong bg-canvas p-2.5 shadow-panel">
            <div class="size-6 rounded-full bg-identity-1/14"></div>
            <div class="h-1 w-4/5 rounded-xs bg-text-soft"></div>
            <div class="h-0.75 w-3/5 rounded-xs bg-border-strong"></div>
            <div class="h-0.75 w-4/5 rounded-xs bg-border-strong"></div>
            <div class="mt-auto font-mono text-[10px] text-text-muted">.vcf</div>
        </div>
    </div>
</section>

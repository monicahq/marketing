@php
    $people = $copy['people'];
    $file = 'rounded-md border border-border bg-canvas shadow-panel';
    $caption = 'flex items-center gap-2 border-b border-border bg-surface px-3 py-2 font-mono text-xs text-text-soft';

    // Who is in each file of the drawing. Names stay as they are in every
    // language, as they would in a contact file.
    $old = ['Alice Martin', 'Kenji Watanabe'];
    $new = ['Alice Martin', 'Noor Haddad'];
@endphp

{{-- What the tool does not do: it combines files, and leaves people alone. --}}
<section aria-labelledby="merger-people" class="border-y border-border bg-surface-subtle py-section-sm lg:py-section">
    <div class="{{ $container }} grid items-center gap-12 md:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
        <div>
            <p class="{{ $eyebrow }} mb-3">{{ $people['eyebrow'] }}</p>
            <h2 id="merger-people" class="{{ $sectionTitle }}">{{ $people['title'] }}</h2>
            <p class="{{ $paragraph }} mt-4">{{ $people['body'] }}</p>
            <p class="mt-4 text-body text-text-muted text-pretty">{{ $people['note'] }}</p>
        </div>

        <figure class="m-0 flex flex-col items-center gap-3">
            <div aria-hidden="true" class="grid w-full grid-cols-2 gap-3">
                @foreach ([[$people['old'], $old], [$people['new'], $new]] as [$name, $names])
                    <div class="{{ $file }} overflow-hidden">
                        <p class="{{ $caption }}">@include('_partials.icon', ['name' => 'file', 'size' => 13]){{ $name }}</p>
                        <ul class="m-0 flex list-none flex-col gap-1 p-1.5">
                            @foreach ($names as $person)
                                <li class="flex items-center gap-2 rounded-sm px-1.5 py-1">@include('_partials.avatar-initials', ['name' => $person, 'size' => 20])<span class="truncate text-[12.5px] font-medium text-text">{{ $person }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <span aria-hidden="true" class="flex rotate-90 text-text-muted">@include('_partials.icon', ['name' => 'arrow-right', 'size' => 16])</span>
            <div aria-hidden="true" class="{{ $file }} w-full max-w-80 overflow-hidden">
                <p class="{{ $caption }} justify-between"><span class="flex items-center gap-2">@include('_partials.icon', ['name' => 'file', 'size' => 13]){{ $people['merged'] }}</span><span class="font-sans text-text-muted">{{ $people['count'] }}</span></p>
                <ul class="m-0 flex list-none flex-col gap-1 p-1.5">
                    @foreach ([...$old, ...$new] as $person)
                        <li class="flex items-center gap-2 rounded-sm px-1.5 py-1 {{ $person === 'Alice Martin' ? 'bg-hover' : '' }}">@include('_partials.avatar-initials', ['name' => $person, 'size' => 20])<span class="truncate text-[12.5px] font-medium text-text">{{ $person }}</span></li>
                    @endforeach
                </ul>
            </div>
            <figcaption class="mn-sr">{{ $people['figure'] }}</figcaption>
        </figure>
    </div>
</section>

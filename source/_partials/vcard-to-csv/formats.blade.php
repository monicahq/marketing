@php
    $formats = $copy['formats'];
    $figure = 'm-0 overflow-hidden rounded-lg border border-border bg-canvas';
    $caption = 'flex items-center justify-between gap-3 border-b border-border bg-surface px-4 py-2.5 text-xs text-text-muted';
    $list = 'mt-3 flex flex-col gap-2 text-body text-text-secondary';

    // One contact, as the vCard writes it and as the CSV reads. The values
    // are the converter's own output for this card, and stay as they are in
    // every language, as a file would.
    $rows = [
        ['First Name', 'Alice', null],
        ['Last Name', 'Martin', null],
        ['Email 1 · Type', 'alice@example.com', 'home'],
        ['Email 2 · Type', 'alice@work.example', 'work'],
        ['Phone 1 · Type', '514-555-0101', 'cell'],
        ['Birthday', '1989-03-14', null],
        ['Company', 'Northwind Studio', null],
    ];
@endphp

<section aria-labelledby="vcard-formats" class="border-y border-border bg-surface-subtle py-section-sm lg:py-section">
    <div class="{{ $container }}">
        <p class="{{ $eyebrow }} mb-3">{{ $formats['eyebrow'] }}</p>
        <h2 id="vcard-formats" class="{{ $sectionTitle }}">{{ $formats['title'] }}</h2>
        <p class="{{ $paragraph }} mt-4 max-w-[640px]">{{ $formats['body'] }}</p>

        <div class="mt-10 grid items-start gap-6 md:grid-cols-2">
            <figure class="{{ $figure }}">
                <figcaption class="{{ $caption }}"><span class="font-mono">alice.vcf</span><span class="mn-sr">, </span><span>{{ $formats['cardCaption'] }}</span></figcaption>
                <pre class="m-0 overflow-x-auto px-4 py-3.5 font-mono text-xs leading-[1.7] text-text-secondary">BEGIN:VCARD
VERSION:3.0
N:Martin;Alice;;;
FN:Alice Martin
EMAIL;TYPE=HOME:alice@example.com
EMAIL;TYPE=WORK:alice@work.example
TEL;TYPE=CELL:514-555-0101
BDAY:1989-03-14
ORG:Northwind Studio
END:VCARD</pre>
            </figure>
            <figure class="{{ $figure }}">
                <figcaption class="{{ $caption }}"><span class="font-mono">contacts.csv</span><span class="mn-sr">, </span><span>{{ $formats['csvCaption'] }}</span></figcaption>
                <table class="w-full border-collapse text-[13px]">
                    <caption class="mn-sr">{{ $formats['tableCaption'] }}</caption>
                    <tbody>
                        @foreach ($rows as [$header, $value, $type])
                            <tr class="border-b border-border-subtle last:border-b-0">
                                <th scope="row" class="w-2/5 px-4 py-2 text-left font-mono text-xs font-normal text-text-muted">{{ $header }}</th>
                                <td class="px-4 py-2 text-text">{{ $value }}@if ($type)<span class="text-text-muted"> · {{ $type }}</span>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </figure>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-3">
            <div>
                <h3 class="{{ $heading }}">{{ $formats['versions']['title'] }}</h3>
                <ul class="{{ $list }}">
                    @foreach ($formats['versions']['items'] as $item)
                        <li class="flex items-center gap-2.5"><span class="rounded-xs border border-border bg-canvas px-1.5 py-0.5 font-mono text-xs text-text">{{ $item['version'] }}</span>{{ $item['label'] }}</li>
                    @endforeach
                </ul>
                <p class="{{ $note }} mt-3">{{ $formats['versions']['mixed'] }}</p>
            </div>
            @foreach (['from', 'to'] as $key)
                <div>
                    <h3 class="{{ $heading }}">{{ $formats[$key]['title'] }}</h3>
                    <ul class="{{ $list }}">
                        @foreach ($formats[$key]['items'] as $item)
                            <li class="flex items-start gap-2.5">@include('_partials.icon', ['name' => 'check', 'size' => 15, 'class' => 'mt-1 flex-none text-text-muted']){{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

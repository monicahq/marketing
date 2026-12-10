@php
    $example = $copy['example'];
    $fields = $copy['fields'];
    $figure = 'm-0 overflow-hidden rounded-lg border border-border bg-canvas';
    $caption = 'flex items-center justify-between gap-3 border-b border-border bg-surface px-4 py-2.5 text-xs text-text-muted';
    $list = 'mt-3 flex flex-col gap-2 text-body text-text-secondary';

    // One row, and the card this converter writes for it. Both stay as
    // they are in every language, as a file would.
    $row = [
        ['First Name', 'Alice'],
        ['Last Name', 'Martin'],
        ['Email', 'alice@example.com'],
        ['Work Email', 'alice@work.example'],
        ['Mobile', '514-555-0101'],
        ['Birthday', '1989-03-14'],
        ['Company', 'Northwind Studio'],
    ];
@endphp

<section aria-labelledby="csv-example" class="border-y border-border bg-surface-subtle py-section-sm lg:py-section">
    <div class="{{ $container }}">
        <p class="{{ $eyebrow }} mb-3">{{ $example['eyebrow'] }}</p>
        <h2 id="csv-example" class="{{ $sectionTitle }}">{{ $example['title'] }}</h2>
        <p class="{{ $paragraph }} mt-4 max-w-[640px]">{{ $example['body'] }}</p>

        <div class="mt-10 grid items-start gap-6 md:grid-cols-2">
            <figure class="{{ $figure }}">
                <figcaption class="{{ $caption }}"><span class="font-mono">contacts.csv</span><span class="mn-sr">, </span><span>{{ $example['csvCaption'] }}</span></figcaption>
                <table class="w-full border-collapse text-[13px]">
                    <caption class="mn-sr">{{ $example['csvCaption'] }}</caption>
                    <tbody>
                        @foreach ($row as [$header, $value])
                            <tr class="border-b border-border-subtle last:border-b-0">
                                <th scope="row" class="w-2/5 px-4 py-2 text-left font-mono text-xs font-normal text-text-muted">{{ $header }}</th>
                                <td class="px-4 py-2 text-text">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </figure>
            <figure class="{{ $figure }}">
                <figcaption class="{{ $caption }}"><span class="font-mono">contacts.vcf</span><span class="mn-sr">, </span><span>{{ $example['cardCaption'] }}</span></figcaption>
                <pre class="m-0 overflow-x-auto px-4 py-3.5 font-mono text-xs leading-[1.7] text-text-secondary">BEGIN:VCARD
VERSION:3.0
N:Martin;Alice;;;
FN:Alice Martin
ORG:Northwind Studio
EMAIL;TYPE=INTERNET:alice@example.com
EMAIL;TYPE=INTERNET,WORK:alice@work.example
TEL;TYPE=CELL:514-555-0101
BDAY:1989-03-14
END:VCARD</pre>
            </figure>
        </div>

        <div class="mt-12 grid gap-8 md:grid-cols-2">
            <div>
                <h3 class="{{ $heading }}">{{ $fields['title'] }}</h3>
                <ul class="{{ $list }}">
                    @foreach ($fields['items'] as $item)
                        <li class="flex items-start gap-2.5">@include('_partials.icon', ['name' => 'check', 'size' => 15, 'class' => 'mt-1 flex-none text-text-muted']){{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="{{ $heading }}">{{ $fields['versionsTitle'] }}</h3>
                <ul class="{{ $list }}">
                    @foreach ($fields['versions'] as $item)
                        <li class="flex items-start gap-2.5"><span class="mt-0.5 rounded-xs border border-border bg-canvas px-1.5 py-0.5 font-mono text-xs text-text">{{ $item['version'] }}</span>{{ $item['label'] }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

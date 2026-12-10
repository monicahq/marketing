# Research: Free vCard viewer

Every decision of the converters ([008](../008-vcard-to-csv/research.md), [009](../009-csv-to-vcard/research.md)) holds unless a line below replaces it. Product spec sections are written §.

## R1. A card's text range

Decision: `splitCards(text, { ranges: true })` also returns each card's character offsets, from the start of its `BEGIN:VCARD` line to the end of its `END:VCARD` line break, computed by scanning line breaks rather than `split`, so CRLF, LF and CR are kept. The Raw tab is `text.slice(start, end)`. Without the option the result is unchanged, so the converters' golden files cannot move.

## R2. Exact bytes for "Download vCard"

Decision: character offsets become byte offsets by the encoding the file was decoded with: UTF-8 (BOM + UTF-8 length of the prefix, counted incrementally), UTF-16 LE/BE (BOM + 2 per code unit), windows-1252 (1 per character). Any other `CHARSET` encoding is `range-unreliable` and the download is disabled with its reason (FR-008). The page downloads `file.slice(byteStart, byteEnd)` from the `File` it already holds, so no copy of the bytes is kept. Rejected: re-encoding the text (not the original bytes); the 009 serializer (a reconstruction).

## R3. Binary values

Decision: `splitCards(text, { binary: 'keep' })` keeps PHOTO, LOGO, SOUND and KEY as content lines instead of skipping them; a value over 7 MiB of base64 is kept as its length only, with `photo-too-large`. Default stays `skip`.

## R4. Records the viewer shows

Decision: one record per `BEGIN:VCARD`. An unterminated card is an error record: no contact, raw text kept, as the design draws it and §3.9 asks ("do not invent contacts from ambiguous boundaries"). The converters keep their own rule. A card with no name is a readable contact, "Unnamed contact".

## R5. What the Overview reads beyond `Contact`

Decision: `viewer/overview.ts` reads IMPP, LABEL, RELATED, `X-ABRELATEDNAMES`, PHOTO, LOGO and the Apple `itemN.X-ABLabel` labels from the card's lines; `Contact` is not extended, so the converters' model and tests stay as they are. Properties tab: every line, with `known` from one set of names (the design's `KNOWN`).

## R6. Search, sort and filters

Decision: in the worker, one folded index string per record (names, nicknames, emails, organisation; `fold` from `search.ts`) plus one digits string for phones, built once; every term must match. `Intl.Collator(pageLocale)` for alphabetic sorts, ties by ordinal, missing values last both ways. Filters: OR within a group, AND across, as product spec §3.3. Rejected: a fuzzy index (out of scope).

## R7. The list

Decision: the worker returns the first N ids of the result and the rows to draw, N growing by 100 with "Show 100 more", as the design draws it. Rejected: a virtual list (custom scroll and ARIA work for a gain only past several thousand rows, which the 100 step already avoids rendering).

## R8. Photos

Decision: the worker checks the signature (JPEG, PNG, GIF, WebP), reads the dimensions from the header (16 megapixels maximum) and sends the bytes, transferred, only for rows drawn and the selected contact. The page makes object URLs and revokes them when rows change, on removal and on clear. SVG and any other signature: `photo-unsupported`. A URI: `photo-remote`, never fetched.

## R9. Cancelling

Decision: the worker reads one file at a time and yields every 500 cards; a `cancel` message drops the files of that request and keeps the ones already open. Rejected: terminating the worker (would lose the open files).

## R10. Rendering untrusted values

Decision: `x-text` and `:value` only, never `x-html`; no imported value becomes an `href` or a `src` other than a `blob:` URL the page created. Download names: the display name stripped of control and path characters, 80 characters at most, "Unnamed contact" otherwise, `.vcf`.

## R11. Route

Decision: `vcardViewer` under the pageless `tools` prefix: en `tools/vcard-viewer`, fr `outils/visionneuse-vcard`, de `werkzeuge/vcard-viewer`, es `herramientas/visor-vcard`, pt `ferramentas/visualizador-vcard`, nl `tools/vcard-viewer`, zh `tools/vcard-viewer`, ru `instrumenty/prosmotr-vcard`.

## R12. Sample

Decision: the design's two files (an iCloud-style export with Alice Martin, an unnamed contact and a card with a warning; an old phone's 2.1 file), fictional, `example.com` addresses and 555 numbers, bundled and fetched only on "Try with sample contacts".

## R13. Accessibility details

Decision: the live region says "N contacts loaded", the result count after a debounce, and copy results; tabs move with arrow keys and Home/End; on a phone "Back to contacts" returns focus to the row; no autofocus on import.

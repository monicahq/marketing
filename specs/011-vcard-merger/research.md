# Research: Free vCard merger

Every decision follows the three earlier tools unless stated here. Engine paths are under `source/_assets/js/tools/contact-engine/`.

## R1. Reading the files

Decision: the merger's worker holds a `ViewerSession` (`viewer/session.ts`) as its store, unchanged: it already decodes each file once, keeps its text, cuts cards with `ranges` and `binary: 'keep'`, gives each record a byte range, a `Contact`, diagnostics, and the search index the preview needs. The merger adds only its own file order (R3).
Rationale: product spec §1 forbids a fourth parser; the viewer's record is everything the merge needs.
Alternatives: a new `merger/` reader (duplicates the viewer's); the converters' `Batch` (drops binary values and ranges).

## R2. Which records go in

Decision: a record is included when it reached `END:VCARD` and states a `VERSION` (the design's two left out reasons, `card-unterminated` and `version-missing`). Everything else readable goes in, warnings included. A failed source counts for nothing.
Rationale: without a version the record cannot be preserved meaningfully nor converted without guessing.

## R3. Order

Decision: the worker keeps `order: number[]` (source ids); output is sources in that order, records in ordinal order. The preview's index is rebuilt in that order on a move. Nothing is ever keyed by name, email or UID.

## R4. Preserve mode builds from the reader's own bytes

Decision: the worker answers a build with a list of parts, `{ sourceId, start, end }` byte ranges and separators; the page builds `new Blob(parts)` from `File.slice()`, as the viewer's download does. A separator (CRLF in the shared encoding) is added only after a record whose range does not end in a line break (the last card of a file without one). No BOM inside; a UTF-16 output starts with one BOM.
Rationale: exact bytes, photos never copied through the worker or the page's memory.
Alternatives: concatenating decoded text and re-encoding (TextEncoder only writes UTF-8, and it is not the record's bytes).

## R5. When preserve is blocked

Decision: blocked (`encoding-mixed`) when the included records' files are not one encoding, counting a pure ASCII file as compatible with any ASCII-compatible encoding (UTF-8 and the single-byte ones); also blocked (`range-unreliable`) when any included record has no exact byte range (Shift_JIS and other multi-byte legacy encodings). The block names the encodings and offers "Convert to one version"; the mode never changes by itself.

## R6. Convert mode rewrites line by line

Decision: a new `vcard/transcode.ts` rewrites each content line of a record into the target version, rather than going through `Contact` and `serializeCard`, which keep no photo, no `X-` property, no group and no unknown property.
Per line: decode the transfer encoding and `CHARSET` (`decodeValue`); map parameters (2.1 bare types to `TYPE=`, `PREF`/`pref` both ways, `ENCODING=b` vs `data:` URIs for embedded binaries); re-escape text values and fold at 75 octets with `vcard/fold.ts`; write UTF-8 with CRLF. Groups, unknown and `X-` properties are kept as text. Output has `BEGIN`, `VERSION:<target>` first, `END`.
Rationale: product spec §3.4 asks for photos and custom properties retained when representable; the `Contact` route would report most real files as lossy.
Alternatives: `serializeCard` (loses the above); extending `Contact` with every property (a second model in all but name).

## R7. What a target cannot hold

Decision: a closed table in `vcard/transcode.ts`, each loss reported as `property-lost` with file, record, property and a reason key:

| Target | Lost |
| :--- | :--- |
| 3.0 | `KIND`, `GENDER`, `ANNIVERSARY`, `LANG`, `MEMBER`, `RELATED`, `CLIENTPIDMAP`, `XML`; a partial date (`--0312`) in `BDAY` |
| 4.0 | `LABEL`, `AGENT`, `MAILER`, `NAME`, `PROFILE`, `CLASS`, `SORT-STRING` |

Plus, in both: a binary value the splitter could not keep (`droppedLength`, over `BINARY_LIMIT`), a nested 2.1 `AGENT`, and a value whose `CHARSET` cannot be decoded. A date is never completed with a guessed year.

## R8. 2.1 target

Decision: not offered at launch (the design's disabled chip with its reason). Rewriting into quoted-printable and `CHARSET` has no import fixtures yet. 2.1 records are still preserved.

## R9. Acknowledgments

Decision: two booleans on the page, `ackSkip` and `ackLoss`, each stored with the revision it was given at. Any add, remove, move, clear or mode or target change raises the revision, so a stale tick reads as unticked. The file name is outside the revision (product spec §5.4).

## R10. Repeated files

Decision: on the page, a file whose name, size and `lastModified` equal an earlier one's is marked "Possible repeat", nothing more. No content hash.

## R11. Route

Decision: `vcardMerger` under `tools`: en `tools/vcard-merger`, fr `outils/fusion-vcard`, de `werkzeuge/vcard-zusammenfuehren`, es `herramientas/unir-vcard`, pt `ferramentas/juntar-vcard`, nl `tools/vcard-samenvoegen`, zh `tools/vcard-merger`, ru `instrumenty/obedinenie-vcard`.

## R12. Sample

Decision: three fictional files in `source/assets/tools/merger-*.vcf`, as drawn: `iphone-2019` (3.0, two remote photos), `google-contacts` (3.0 with some 4.0 cards), `work-outlook` (2.1, two incomplete records, address labels), fetched only on request.

## R13. Preview

Decision: `viewer/query.ts` `runQuery` with search only, original order, 20 rows then 50 more a step (the design), rows from `row()`. No sort, no filter.

## R14. Analytics and limits

Decision: no custom events (as the viewer). Limits are `LIMITS`; the 5,000 and 50,000 record timings go in the pull request.

# Data model: Free vCard viewer

The converters' types ([008 data model](../008-vcard-to-csv/data-model.md)) are reused as they are. Additions only.

## Engine additions (`contact-engine/types.ts`, `split.ts`)

| Addition | Shape | Used by |
| :--- | :--- | :--- |
| `RawCard.range?` | `{ start: number; end: number }`, character offsets in the decoded text | R1 |
| `Diagnostic.severity` | adds `'info'` | R4, R8 |
| `Diagnostic.line?` | 1-based line in the file | Properties, diagnostics list |
| `DiagnosticCode` | adds `record-no-name`, `version-unknown`, `photo-remote`, `photo-unsupported`, `photo-too-large`, `range-unreliable` | R2 to R8 |

## Viewer (`contact-engine/viewer/`)

| Type | Fields | Rules |
| :--- | :--- | :--- |
| `ViewerSource` | `id`, `name`, `size`, `encoding`, `versions[]`, `records`, `unreadable`, `withIssues`, `failed` | `id` never reused in a session |
| `ViewerRecord` | `id` (`<sourceId>:<ordinal>`), `sourceId`, `ordinal`, `contact: Contact \| null`, `version`, `properties: ViewerProperty[]`, `textRange`, `byteRange \| null`, `diagnostics[]`, `photo: PhotoInfo \| null` | `contact` null only for an unterminated card (R4); `byteRange` null when `range-unreliable` |
| `ViewerProperty` | `group?`, `name`, `params: [key, values[]][]`, `value` (decoded text, or `null` for binary), `binaryBytes?`, `line`, `known`, `diagnostic?` | file order, repeats kept |
| `PhotoInfo` | `kind: 'embedded' \| 'uri' \| 'unsupported' \| 'large'`, `format?`, `bytes?`, `width?`, `height?` | bytes sent only on request (R8) |
| `ViewerQuery` | `search`, `sort: 'original' \| 'displayName' \| 'firstName' \| 'lastName' \| 'company'`, `direction`, `filters: string[]`, `limit` | `direction` ignored for `original` |
| `ListRow` | `id`, `name`, `secondary`, `issues`, `readable`, `hasPhoto`, `source?` | `name` empty means "Unnamed contact" or "Unreadable record N", chosen by the page |
| `RecordDetail` | `id`, `header` (name, role, organisation, source, ordinal), `sections` (Overview), `properties`, `raw` (first 6,000 characters), `rawLength`, `downloadable`, `diagnostics` | raw beyond 6,000 sent on "Show everything" or copy |

## Filters

`email`, `phone`, `bday`, `photo` (Details); `noemail`, `nophone` (Missing); `issues` (Issues); `src:<sourceId>` (Source file, shown with two files or more). A yearless valid birthday counts; a photo URI does not count as "Has photo".

## States (page)

`empty` → `reading` (progress, cancel) → `ready` | `recovery` (no readable record); `reading` → `empty` or back to `ready` on cancel; any → `empty` on "Clear all". Inside `ready`: `selected` | `none-selected` | `no-results`; on a phone, `list` | `detail`.

# Data model: Free CSV to vCard converter

The first tool's [data model](../008-vcard-to-csv/data-model.md) holds: `Contact`, `TypedValue`, `PostalAddress`, `ContactDate`, `Diagnostic`. Additions below, all in `contact-engine/types.ts` unless named.

## CSV side

| Type | Fields | Rules |
| :--- | :--- | :--- |
| `CsvOptions` | `delimiter: ',' \| ';' \| '\t'`, `encoding: 'utf-8' \| 'utf-16le' \| 'utf-16be' \| 'windows-1252'`, `hasHeader` | detected (R2, R3), then overridable |
| `CsvRecord` | `recordIndex` (1-based, logical), `line` (first physical line), `cells: string[]` | blank records never reach here |
| `CsvColumn` | `index` (0-based), `heading` | heading is `Column N` when headerless; duplicates and empties kept |
| `CsvFileSummary` | the first tool's `FileSummary` minus `versions`, plus `options`, `detected: CsvOptions`, `rows`, `blank`, `columns: CsvColumn[]`, `schemaKey`, `sample: string[][]` (first 5 rows) | `schemaKey` is the folded headings joined; equal keys share a mapping |

Headings are never object keys: columns live in arrays by index, so `__proto__` is a heading like any other.

## Mapping

| Type | Fields | Rules |
| :--- | :--- | :--- |
| `TargetKey` | closed union from `mapping/registry.ts` (R5) | the select lists only these |
| `MappingTarget` | `key: TargetKey`, `group?: number` (1-based), `fixedType?: 'home' \| 'work' \| 'cell' \| 'fax'` | `group` only on group targets, `fixedType` only on a value target with no type column in its group |
| `ColumnMapping` | `column: number`, `target: MappingTarget \| 'ignore' \| null`, `origin: 'automatic' \| 'manual'` | `'ignore'` is "Do not import"; `null` is unassigned, and asks for a go-ahead when the column holds values |
| `Mapping` | `schemaKey`, `columns: ColumnMapping[]` | one per distinct schema; never applied to another key |

`validateMapping(mapping, summary)` returns the blocking `mapping-collision` and `type-without-value` problems and the unmapped columns holding data.

## Export

| Type | Fields | Default |
| :--- | :--- | :--- |
| `VCardVersion` | `'2.1' \| '3.0' \| '4.0'` | `'3.0'` |
| `VCardOptions` | `version`, `dateFormat: 'iso' \| 'dmy' \| 'mdy'`, `nameFallback: boolean` | `iso`, `false` |

## Eligibility of a row

A row becomes a `Contact` when, after mapping, it has a formatted name, a name part, or (with `nameFallback`) an email or a phone. Otherwise it is skipped with `row-no-identity`. `FN` comes from the full name, else from the parts in order (prefix, given, additional, family, suffix; family then given, without a space, for a name in Chinese, Japanese or Korean script), else from the fallback: the company, then the first email, then the first phone. `Contact.source` is `{ fileIndex, recordIndex, version: 'csv' }`.

## New diagnostic codes

`Diagnostic` gains `column?: number`. No value is ever carried.

| Code | Severity | Meaning |
| :--- | :--- | :--- |
| `file-not-csv` | error | binary or not delimited text; `.xlsx`, `.xls`, `.numbers`, `.ods` get the save-as-CSV help |
| `csv-unterminated-quote` | error | file stopped (R4) |
| `delimiter-uncertain` | warning | settings opened (R3) |
| `row-too-wide`, `row-too-short` | warning | R4 |
| `too-many-rows`, `too-many-columns` | error | `LIMITS.contacts`, `LIMITS.columns` |
| `row-no-identity` | warning | row skipped |
| `date-ambiguous`, `date-unreadable` | warning | R8; value left out |
| `date-partial-unsupported` | warning | yearless or partial date in 2.1 or 3.0; left out |
| `label-dropped` | warning | R10 |
| `property-unsupported` | warning | the version has no such property (contracts/vcard-output.md); left out |
| `mapping-collision`, `type-without-value` | error | block export, per column |

## State of the page

`empty` → `reading` → (`failed` per file) → `mapping` (blocked while any problem or unacknowledged column remains) → `ready` → `exporting` → `done`. Any change of settings or mapping returns to `mapping` or `ready` and drops stale replies (contracts/worker-protocol.md).

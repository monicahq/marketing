# Data model: vCard to CSV

The engine's types, in `source/_assets/js/tools/contact-engine/types.ts`. They refine §5.2 of [product-spec.md](product-spec.md) and lose nothing from it.

| Type | Fields | Rules |
| :--- | :--- | :--- |
| `ContentLine` | `group?`, `name` (upper case), `params: Map<string, string[]>` (upper-case keys, values in order), `value` (raw, unescaped later), `line` (1-based) | One per unfolded line. 2.1 bare parameters (`TEL;CELL:`) become `TYPE`. |
| `TypedValue<T>` | `value: T`, `types: string[]` (lower case, order kept, `pref` removed), `label?` (Apple `X-ABLabel`, `_$!<Home>!$_` unwrapped), `preference?` (1 to 100) | `types` never translated; an unknown label is kept verbatim. |
| `PostalAddress` | `poBox`, `extended`, `street`, `locality`, `region`, `postalCode`, `country` (all optional) | Components joined with `\n` when a vCard repeats one with commas. |
| `ContactDate` | `raw`, `year?`, `month?`, `day?` | Only what the card states. `--0314` has no year, and none is ever added. Text dates (`VALUE=text`) keep `raw` only. |
| `Contact` | as §5.2; `organization` is the name then its units, as `ORG` lists them | `source = {fileIndex, recordIndex, version}`; `recordIndex` is 1-based within its file. |
| `Diagnostic` | `severity: 'error' \| 'warning'`, `code`, `fileIndex`, `recordIndex?`, `property?` | Never carries a value. Codes below. |
| `FileSummary` | `index`, `name`, `size`, `versions: string[]`, `contacts`, `skipped`, `warnings`, `failed: boolean`, `encoding` | `name` stays in the page; never sent anywhere. |
| `ExportOptions` | `profile: 'standard' \| 'google' \| 'outlook'`, `fields: FieldKey[]`, `delimiter: ',' \| ';'`, `bom: boolean` | Presets ignore `fields`, `delimiter` and `bom` and use their fixed format. |
| `Column` | `header`, `read(contact) => string` | A schema is `Column[]`, computed over every exportable contact before any row is written. |

## Field keys

`firstName`, `lastName`, `additionalNames`, `prefix`, `suffix`, `fullName`, `nickname`, `emails`, `phones`, `urls`, `company`, `department`, `title`, `role`, `birthday`, `anniversary`, `addresses`, `notes`, `categories`, `uid`. Defaults on: `firstName`, `lastName`, `fullName`, `emails`, `phones`, `birthday`, `company`, `addresses`, `notes`. The order of this list is the column order.

## Diagnostic codes

| Severity | Code | When |
| :--- | :--- | :--- |
| error | `file-not-vcard` | No `BEGIN:VCARD` found in the file. |
| error | `file-too-large`, `too-many-files`, `too-many-contacts`, `too-many-columns` | A limit of the spec is crossed (the batch keeps what fits; never a silent cut). |
| error | `card-empty` | A card with no readable property besides its version: skipped. |
| warning | `card-unterminated` | A `BEGIN:VCARD` with no `END:VCARD` before the next one or the end of the file: the card is read up to there and kept, so a lost END costs no contact. |
| warning | `line-unreadable` | A line with no `:` or no name, inside a card: the line is left out, the card kept. |
| warning | `encoding-assumed` | No BOM, not valid UTF-8, no `CHARSET`: read as windows-1252. |
| warning | `charset-unsupported` | A `CHARSET` the browser cannot decode; the value is read as the file's encoding. |
| warning | `photo-skipped` | `PHOTO`, `LOGO`, `SOUND`, `KEY` with inline data. |
| warning | `property-unmapped` | Any other property with no column (`X-*` included), once per property name per card. |
| warning | `date-unreadable` | A `BDAY` or `ANNIVERSARY` that is neither a full nor a partial date; exported as written. |
| warning | `version-missing` | No `VERSION` line; read with 3.0 rules. |

A value a preset has no slot for (a fourth Outlook email, a birthday with no year for Outlook) is not a diagnostic: it depends on the export, so the preview counts the contacts losing one (`presetDropped`).

## States of the converter

`empty` → (files added) `parsing` → `ready` → (download) `done`. `parsing` → (cancel) `empty`, keeping no file. `ready` and `done` → (add files) `parsing`; (start over) `empty`. `ready` with no exportable contact is the failure state: download disabled, reason shown.

# Data model: Free vCard merger

The worker's store is a `ViewerSession` (research R1), so `ViewerSource` and `ViewerRecord` (`contact-engine/viewer/types.ts`) are reused as they are. The merger adds the types below, in `contact-engine/merger/types.ts`. `MergeSession` (`contact-engine/merger/session.ts`) wraps the `ViewerSession` and keeps the reader's order of the files, so `planMerge` and `buildMerge` take the session and the settings only.

## MergeSettings

| Field | Type | Rule |
| :--- | :--- | :--- |
| `mode` | `'preserve' \| 'convert'` | `preserve` by default |
| `version` | `'3.0' \| '4.0'` | `3.0` by default; read only in `convert` (R8) |
| `revision` | number | raised by the page on any change to files, order, mode or version (R9) |

The file name and the acknowledgments live on the page, not here.

## MergePlan

What the summary, the issues and the button read. Computed by `planMerge(session, settings)`; only the losses are cached, per file and target version.

| Field | Type | Rule |
| :--- | :--- | :--- |
| `revision` | number | the settings' revision it answers; an older one is dropped |
| `files` / `readableFiles` | number | `readableFiles` counts sources with at least one included record |
| `readable` | number | included records; equals the output count |
| `leftOut` | `{ sourceId, ordinal, code }[]` | `card-unterminated`, `version-missing` or `version-unknown` (a version other than 2.1, 3.0 and 4.0) (R2) |
| `withWarnings` | number | included records with a warning; never added to `readable` |
| `versions` | string[] | versions the output will contain: the sources' in preserve, the target in convert |
| `encodings` | string[] | the clashing encodings when `encoding-mixed`, otherwise every encoding of the included records |
| `blocked` | `null \| 'too-few-files' \| 'encoding-mixed' \| 'range-unreliable'` | no acknowledgment overrides it |
| `losses` | `{ sourceId, ordinal, property, reason }[]` | convert only (R7); `reason` is one of `not-in-target`, `partial-date`, `date-unreadable`, `too-large`, `nested-card`, `charset-unsupported`, `unreadable-line` |
| `lossContacts` | number | distinct records in `losses` |

Rules: `readable + leftOut.length` equals the records of the non-failed sources. `too-few-files` when `readableFiles < 2`. `encoding-mixed` and `range-unreliable` apply to preserve only (R5).

## MergeOutput

| Field | Type | Rule |
| :--- | :--- | :--- |
| `revision` | number | equal to the plan's it was built from |
| `parts` | `({ sourceId, start, end } \| { bytes: number[] })[]` | preserve: byte ranges of the reader's files (R4), with `bytes` for a UTF-16 byte order mark and a line break in the output's encoding after a record without one |
| `bytes` | `ArrayBuffer` | convert: UTF-8, CRLF, transferred to the page |
| `encoding` | string | the output's, for the media type `text/vcard;charset=…` |
| `count` / `size` | number | count equals the plan's `readable` |
| `versions` | string[] | the versions written, for the done line |

## MergeSource and PreviewRow

`MergeSource` is a `ViewerSource` plus `included`, `leftOut`, `withWarnings`, `issues` (the first 50 `{ ordinal, kind: 'left-out' | 'warning', code }`, in record order) and `issueCount`. `PreviewRow` is the viewer's `ListRow` plus `position` (in the output) and `warned`.

## Page state (controller)

| Field | Rule |
| :--- | :--- |
| `phase` | `empty`, `reading`, `ready`, `building`, `done`, `failed` |
| `sources` | the worker's `MergeSource[]` in order; the page keeps each `File` (what preserve slices) and its name, size and date (what flags a possible repeat) by source id, outside Alpine's state |
| `fname` | basename, validated per product spec §3.7; outside the revision |
| `ackSkip`, `ackLoss` | the revision ticked, or null; true only when equal to the current revision |
| `done` | the last `MergeOutput` summary; cleared by any revision change |
| `query`, `shown` | preview only, never sent with a build |

## Diagnostic codes added to `types.ts`

`encoding-mixed`, `property-lost`. Reasons for `property-lost` are keys under `vcardMerger.loss.*` in `lang/`.

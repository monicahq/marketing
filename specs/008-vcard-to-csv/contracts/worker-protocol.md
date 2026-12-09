# Contract: page ⇄ worker

`source/_assets/js/tools/vcard-to-csv/protocol.ts` declares these as discriminated unions on `type`. Every request carries `id`; the page drops any reply whose `id` is not the last it sent for that kind, which is what makes a stale preview harmless. Types are in [data-model.md](../data-model.md).

## Page to worker

| `type` | Payload | Reply |
| :--- | :--- | :--- |
| `add` | `files: File[]` (structured clone; the worker reads the bytes) | `progress`* then `summary` |
| `remove` | `fileIndex` | `summary` |
| `preview` | `options: ExportOptions`, `page` (0-based), `query` | `preview` |
| `export` | `options: ExportOptions` | `export` |

There is no `cancel` or `reset` message: the page terminates the worker and creates a new one, which also frees every byte it held.

## Worker to page

| `type` | Payload |
| :--- | :--- |
| `progress` | `fileIndex`, `bytesRead`, `bytesTotal`, `contacts` (so far) |
| `summary` | `files: FileSummary[]`, `contacts` (exportable), `skipped`, `warnings`, `diagnostics: Diagnostic[]` (first 500, plus `diagnosticsTotal`) |
| `preview` | `headers: string[]`, `rows: string[][]` (at most 20, cells as exported, formula guard included), `rowNumbers: number[]`, `matches`, `total`, `columnCount`, `presetDropped` (contacts losing a value) |
| `export` | `bytes: ArrayBuffer` (transferred), `filename`, `rows`, `columns` |
| `error` | `code` (`too-many-columns`, `out-of-memory`, `internal`) |

## Guarantees

- The worker never calls `fetch`, `importScripts` or any network API, and holds no reference to the DOM.
- Preview and export call the same `schema()` and `row()` functions; a preview cell is byte-identical to the exported cell before quoting.
- Search matches the formatted name, every email and every phone (digits compared without punctuation), case and accent insensitive; it never changes `export`.
- An `error` reply leaves the previous summary valid; the page shows the reason and keeps the files.

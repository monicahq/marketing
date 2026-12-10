# Contract: page and worker

The first tool's [protocol](../../008-vcard-to-csv/contracts/worker-protocol.md) holds (ids, stale replies dropped, cancelling is terminating). Types in `csv-to-vcard/protocol.ts`.

## Page to worker

Every request but `export` carries `view: { options: VCardOptions, page, query }` and is answered with one `state`, the summary and the preview page computed together, so they never disagree. The page shows only the reply to its latest request.

| Request | Carries | Answer |
| :--- | :--- | :--- |
| `add` | `files: File[]` | `progress`*, then `state` |
| `remove` | `fileIndex` | `state` |
| `configure` | `fileIndex`, `csv: CsvOptions` | `state` (file reread; its mapping kept only when its `schemaKey` is unchanged) |
| `map` | `mapping: Mapping` | `state` |
| `suggest` | `schemaKey`, `keepManual: boolean` | `state` (automatic mapping rerun; `false` is "reset") |
| `view` | nothing more | `state` (another page, search or option) |
| `export` | `options: VCardOptions`, `acknowledged: boolean` | `export`, or `error` |

Files whose headings are equal share one `schemaKey`, and so one mapping, without being asked: there is no `apply`.

## Worker to page

| Reply | Carries |
| :--- | :--- |
| `progress` | `file`, `files`, `share` (0 to 1), `rows` |
| `state` | `summary`: `files`, `mappings`, `problems` (blocking, per column), `unmapped` (unassigned columns, with how many rows hold a value), `rows`, `eligible`, `skipped`, `warnings`, `generatedNames`, `needsAcknowledgement`, `counts`, `diagnostics` (first 500), `diagnosticsTotal`; `preview`: `rows` (20), `page`, `pages`, `matches`, `total` |
| `export` | `bytes: ArrayBuffer` (transferred), `filename`, `contacts` |
| `error` | `code`: `mapping-blocked`, `not-acknowledged`, `empty`, `out-of-memory`, `internal` |

`PreviewContact` is `{ position, fileIndex, recordIndex, name, emails, phones, company, birthday, details: [label key, value][] }`, plain strings, rendered with `x-text` only. Label keys are registry keys; the page translates them.

## Guarantees

- `export` writes from the same `Contact` list the preview reads, under the same options.
- `export` refuses while a problem remains, and while a loss (an unassigned column holding values, a skipped row, a date left out, a value or label the version cannot carry) exists without `acknowledged`. A column set to "Do not import" is a choice, not a loss.
- The page posts plain copies of its requests: Alpine's proxies cannot be cloned.
- The worker imports no network API, and no reply carries a raw cell except as part of a preview or the file.

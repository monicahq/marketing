# Worker protocol: Free vCard viewer

Same rules as the [converters' protocol](../../008-vcard-to-csv/contracts/worker-protocol.md): every request carries an `id`, every reply repeats it, and the page drops a reply to a request it has since replaced. Types from [data-model.md](../data-model.md).

## Requests (page → worker)

| type | payload | reply |
| :--- | :--- | :--- |
| `add` | `files: File[]`, `locale` | `progress`*, then `summary` |
| `cancel` | `of: number` (the `add` id) | `summary` (files already open) |
| `remove` | `sourceId` | `summary` |
| `clear` | none | `summary` (empty) |
| `query` | `query: ViewerQuery`, `selected: string \| null` | `list` |
| `detail` | `recordId` | `detail` |
| `raw` | `recordId` | `raw` (full text, for copy and "Show everything") |
| `photos` | `recordIds: string[]` | `photo`* |

## Replies (worker → page)

| type | payload |
| :--- | :--- |
| `progress` | `file`, `files`, `share` (0 to 1), `records` |
| `summary` | `sources: ViewerSource[]` (without records), `totals: { records, readable, unreadable, withIssues }`, `refused?: { code: 'too-many-files' \| 'file-too-large' \| 'too-many-contacts' }` |
| `list` | `rows: ListRow[]`, `count` (matching), `total`, `filterCounts: Record<string, number>`, `selected: string \| null` (kept if still visible, else the first readable match, else null) |
| `detail` | `detail: RecordDetail` |
| `raw` | `recordId`, `text` |
| `photo` | `recordId`, `bytes: ArrayBuffer` (transferred), `format` |
| `error` | `code: 'out-of-memory' \| 'internal'` |

## Rules

- Nothing in a reply is ever sent elsewhere; the page never logs a payload.
- A refused `add` adds nothing (limits checked on sizes and count before reading).
- "Download vCard" needs no message: the page slices its own `File` with the detail's `byteRange`.
- `photo` bytes are only those the R8 checks passed.

# Contract: merger worker protocol

`source/_assets/js/tools/vcard-merger/protocol.ts`. Same shape as the viewer's: every request has an `id`, every reply names it, and the page drops a reply to a request it has since replaced. Types are in [data-model.md](../data-model.md).

## Page to worker

| Message | Payload | Reply |
| :--- | :--- | :--- |
| `add` | `files: File[]` (cloned by reference; the worker reads them) | `progress` while reading, then `sources` |
| `cancel` | `of`: the request to stop | a running `add` stops after the file being read and replies `sources` with `cancelled: true`; a running `build` replies `cancelled` |
| `remove` | `sourceId` | `sources` |
| `clear` | none | `sources` (empty) |
| `order` | `sourceIds: number[]` | `sources` |
| `plan` | `MergeSettings` | `plan` |
| `preview` | `search`, `limit` | `rows` |
| `build` | `MergeSettings` | `progress`, then `output`, `cancelled` or `error` |
| (no `sample`) | | the page fetches `merger-*.vcf` itself and sends `add` |

Refusals: `add` past `LIMITS` replies `sources` with `refused` set to `too-many-files` or `file-too-large` and adds nothing (the viewer's rule).

## Worker to page

| Message | Payload |
| :--- | :--- |
| `progress` | `{ stage: 'reading' \| 'building', file, files, share }`: the index of the file being read, how many, and the share of it read |
| `sources` | `{ sources: MergeSource[], refused?, cancelled? }` in the current order |
| `plan` | `MergePlan` |
| `rows` | `{ rows: PreviewRow[], matched: number, total: number }` |
| `output` | `MergeOutput` (`bytes` transferred) |
| `error` | `{ code: 'out-of-memory' \| 'build-failed' \| 'internal' }`; the session is kept |
| `cancelled` | none |

## Rules

- `build` replans first; if the plan is `blocked`, it replies `error` with `build-failed` and builds nothing. The page drops an `output` whose revision is no longer its own.
- Requests are handled one at a time, in order; only `cancel` is handled at once.
- No message ever carries a contact value to analytics or the network; diagnostics carry codes, ordinals and property names only.
- The page saves with `shared/download.ts` (`saveFile`): preserve passes `new Blob(parts)` sliced from its `File`s, convert passes `bytes`.

# Free tools

The free tools on the marketing site, written in TypeScript and bundled by Vite with the site's one script. There are two, sharing one engine: the vCard to CSV converter (route key `vcardToCsv`, `/en/tools/vcard-to-csv/`) and its inverse, the CSV to vCard converter (route key `csvToVcard`, `/en/tools/csv-to-vcard/`).

## The vCard to CSV converter

It reads vCard files and writes a CSV, entirely in the reader's browser. Nothing is uploaded, nothing is stored, and no request carries a value from a file. The specification, the research behind every decision and the task list are in `specs/008-vcard-to-csv/`.

### Where things are

| What | Where |
| :--- | :--- |
| The engine: bytes in, CSV bytes out, no DOM | `contact-engine/` |
| Decoding the file (BOM, UTF-16, UTF-8, `CHARSET`, windows-1252) | `contact-engine/decode.ts` |
| Cutting cards and unfolding lines, per version | `contact-engine/split.ts` |
| Reading a content line (RFC 6350 §3.3) | `contact-engine/content-line.ts` |
| Decoding values (quoted-printable, escapes, dates) | `contact-engine/values.ts` |
| One card to one `Contact` | `contact-engine/normalize.ts` |
| The three profiles: Standard, Google Contacts, Outlook | `contact-engine/profiles/` |
| The formula guard and the RFC 4180 writer | `contact-engine/guard.ts`, `contact-engine/csv.ts` |
| The batch: files, limits, preview, export | `contact-engine/batch.ts` |
| The worker and its messages | `vcard-to-csv/worker.ts`, `handler.ts`, `protocol.ts` |
| The page side (`Alpine.data('vcardConverter')`) | `vcard-to-csv/controller.ts` |
| Saving a file, for both tools | `shared/download.ts` |
| The markup | `source/_partials/vcard-to-csv/` |
| The copy | `vcardToCsv` in `lang/<locale>.php` |
| The sample file | `source/assets/tools/vcard-sample.vcf` |

### How it runs

The page draws the empty state in its markup. When a file is added, the controller starts a module worker, which holds the batch: the contacts never exist on the page's thread, so fifty thousand of them never freeze it, and cancelling or starting over is terminating the worker. Every request carries an id, and a reply to a request that has since been replaced is dropped.

The preview and the download are built by the same code (`buildSchema` and `row`), so the twenty rows on screen are the file's own.

### Formats

- vCard 2.1, 3.0 and 4.0, mixed in one file or across files. Unfolding follows each version's rule; 2.1 quoted-printable values are decoded through their `CHARSET`.
- Photos, logos, sounds and keys are skipped without being decoded, and said so.
- A card without `END:VCARD` is kept, with a note. A card with nothing exportable is skipped, with the reason.
- Standard CSV: the columns the reader picks, in a fixed order, numbered for repeated values, comma or semicolon, UTF-8 with or without a BOM.
- Google Contacts and Outlook: the column names each application's import expects, pinned in `tests/fixtures/presets/`. Their options are fixed.
- Every cell that a spreadsheet could read as a formula gets a leading apostrophe. In the two presets, plain phone numbers and dates are left alone, since those applications read them as text.

### Limits

50 files, 50 MB in total, 50,000 contacts and 500 columns, in `LIMITS` in `contact-engine/types.ts`. A file past a limit is refused with its reason; a column count past the limit refuses the export rather than cutting it short.

### Tests

```
npm test            # the engine, against the fixtures and the golden files
npm run typecheck   # strict TypeScript, the engine and the tests
npm run test:e2e    # the page in Chromium, Firefox and WebKit, after npm run build
```

`tests/contact-engine/golden/` holds each fixture converted to each profile. A change to the output shows there as a diff: read it, then run `UPDATE_GOLDEN=1 npm test` to accept it. `node scripts/fixtures/synthetic.mjs` writes the large generated files the performance tests use.

### Known gaps

- The Google Contacts and Outlook presets need a real import into each application before they are advertised (`specs/008-vcard-to-csv/import-check.md`).
- Outlook is checked against its English (United States) import only.

## The CSV to vCard converter

It reads CSV files, matches their columns to vCard fields, and writes one `.vcf`, in the reader's browser, under the same rules as the first tool. Its specification, research (R1 to R15) and tasks are in `specs/009-csv-to-vcard/`.

| What | Where |
| :--- | :--- |
| Decoding a CSV (BOM, UTF-16, strict UTF-8, then windows-1252) | `contact-engine/decode.ts` (`decodeCsv`) |
| Spotting a spreadsheet or a binary, guessing the delimiter | `contact-engine/csv-detect.ts` |
| Reading records (RFC 4180, quoted line breaks) | `contact-engine/csv-read.ts` |
| The closed list of vCard fields, the aliases, the automatic mapping, its checks | `contact-engine/mapping/` |
| Reading a cell's type words and dates | `contact-engine/csv-values.ts` |
| One row to one `Contact` | `contact-engine/map-row.ts` |
| Writing vCard 2.1, 3.0 and 4.0 (folding, escaping, quoted-printable) | `contact-engine/vcard/` |
| The batch: files, mappings, preview, export | `contact-engine/csv-batch.ts` |
| The worker, the page side (`Alpine.data('csvConverter')`) | `csv-to-vcard/` |
| The markup, the copy, the sample | `source/_partials/csv-to-vcard/`, `csvToVcard` in `lang/`, `source/assets/tools/csv-sample.csv` |

- **A heading never becomes a property name.** A column goes to one of the fields in `mapping/registry.ts` or nowhere, and files whose headings are equal share one mapping.
- **Nothing is left out silently.** A column with values that is not matched, a row without a name, a date that could be read two ways, a value the chosen version cannot carry: each is counted, and the download waits until the reader accepts the list. Two columns filling one single field block it.
- **Dates are never guessed.** `1990-04-03` is always read; `03/04/1990` waits for the reader to choose day first or month first.
- `tests/contact-engine/golden-vcard/` holds each CSV fixture written in each version, read back with ical.js; `roundtrip.test.ts` takes every vCard fixture through Standard CSV and back.
- Known gap: the imports into iCloud, Google Contacts, Outlook and Android (`specs/009-csv-to-vcard/import-check.md`) are still to be checked by hand.

# Research: Free CSV to vCard converter

Every decision of the first tool ([008 research](../008-vcard-to-csv/research.md)) holds here unless a line below replaces it. Section numbers of the product spec are written §.

## R1. CSV reader: our own, in the engine

Decision: a quote-aware state machine in `contact-engine/csv-read.ts` (RFC 4180 plus `;` and tab), yielding records with their logical index and first physical line. Rationale: it is small, it must report malformed quotes and widths per record (§3.2), and the first tool already writes RFC 4180. Rejected: Papa Parse (a runtime dependency, and its recovery shifts cells).

## R2. Encoding

Decision: the first tool's BOM, UTF-16 and strict UTF-8 steps move into a shared `decodeText(bytes)`; `decodeFile` keeps its vCard `CHARSET` step on top. A CSV that fails strict UTF-8 is read as windows-1252 with `encoding-assumed`, and the settings open. Overrides: UTF-8, UTF-16 LE, UTF-16 BE, Western European. Browsers alias ISO-8859-1 to windows-1252, so the two are one choice, named for both. Rejected: listing ISO-8859-1 separately (it would decode identically).

## R3. Delimiter and header

Decision: parse the first 64 KiB with each of `,`, `;`, tab and keep the one giving the most records of one width above 1; a tie goes to the extension (`.tsv` tab, else comma). No consistent width gives `delimiter-uncertain` and opens the settings. The first non-blank record is the header unless the reader turns it off. Rejected: guessing whether a header exists (a names-only file looks like data either way).

## R4. Rows that cannot be read

Decision: an unclosed quote at end of file is fatal for that file (`csv-unterminated-quote`): record boundaries after it cannot be trusted. A short row is padded with a warning; a long row is kept whole, its extra cells reported (`row-too-wide`) and never assigned. Blank records are counted, not reported.

## R5. Targets and suggestions

Decision: a closed registry (`mapping/registry.ts`) of the §3.3 targets, each scalar or repeatable, plus `group` for emails, phones, addresses, websites. Suggestions compare a folded heading (lower case, accents and punctuation removed, spaces collapsed) to exact aliases in `mapping/aliases.ts`: the eight site languages, the first tool's Standard, Google and Outlook headings (patterns with a number for groups), and common CRM spellings. A heading matching two targets is left unmapped. Rejected: fuzzy or edit-distance matching (§5.3 forbids uncertain mappings).

Aliases are data the engine reads, not interface copy, so they live in the engine, not in `lang/`.

## R6. Collisions and acknowledgement

Decision: a scalar target (name parts, full name, company, department, birthday, anniversary, UID, and each address part of one group) mapped twice is a `mapping-collision` that blocks export. A repeatable target (nickname, title, role, note, category) mapped twice keeps every value in column order. Unmapped columns with data need one acknowledgement per export; so does a partial export.

## R7. Values

Decision: §3.4 as written. Type cells are read as the first tool writes them: words that are known vCard types (and `pref`) become types; anything else is a label. A cell starting with `'` followed by `=`, `+`, `-`, `@`, tab or CR loses the apostrophe, undoing the first tool's guard. Several values in one cell stay one value (spec Assumptions). Spreadsheet serial dates are `date-unreadable`.

## R8. Dates

Decision: ISO dates (`YYYY-MM-DD`, `--MM-DD`, `YYYY-MM`) are read without asking. `D/M/Y` and `M/D/Y` (with `/`, `.` or `-`) are read only after the reader picks a date format; until then they are `date-ambiguous` and left out. A day both formats agree on (13 or more) still waits: a column is read one way. Calendar validity includes leap years.

## R9. vCard writer: our own, one profile per version

Decision: `vcard/serialize.ts` with `vcard/profiles.ts` (contracts/vcard-output.md). Rejected: vcard-creator and similar packages (one version, no 2.1 quoted-printable, and a runtime dependency). Folding counts UTF-8 bytes and never cuts a code point. 2.1 writes non-ASCII and multi-line values as `CHARSET=UTF-8;ENCODING=QUOTED-PRINTABLE`, as Outlook and Nokia exports do.

## R10. Labels and types

Decision: types map per version (contract). A free-text label with no standard type is not written, in any version: `X-ABLabel` is Apple's extension and §5.4 forbids extensions by default. It is a `label-dropped` warning, and the value is kept.

## R11. Validation of the output

Decision: golden files per version and fixture, plus `ical.js` (Mozilla, MPL 2.0) as a **dev dependency awaiting approval**, which parses 3.0 and 4.0 independently in the tests. 2.1 is checked by the first tool's parser and by real imports. Without approval, 3.0 and 4.0 fall back to the same two checks.

## R12. Round trip

Decision: vCard fixture to Standard CSV (first tool) to vCard 4.0 and 3.0 (this tool) to Standard CSV again gives the same CSV, cell for cell, for every 008 fixture, except for the losses the converter announces: types and labels a version does not define, dates that are not a calendar date, and, in 3.0, partial dates and anniversaries. Comparing CSV to CSV is what makes the first tool's own joins (department, nickname) a non-issue. `tests/contact-engine/roundtrip.test.ts`.

## R13. Page and code layout

Decision: a second worker and controller, loaded only on this page, as the first tool's are; `app.js` gains one more `data-*` hook in the same block. `download.ts` moves to `tools/shared/` and takes a MIME type. The mapping uses native `<select>` with `<optgroup>` (type-ahead built in), plus a group number and a fixed type select shown only when they apply. Rejected: a custom searchable combobox (Alpine-heavy, worse with screen readers).

## R14. Route

Decision: `csvToVcard` under the pageless `tools` prefix: en `tools/csv-to-vcard`, fr `outils/csv-en-vcard`, de `werkzeuge/csv-zu-vcard`, es `herramientas/csv-a-vcard`, pt `ferramentas/csv-para-vcard`, nl `tools/csv-naar-vcard`, zh `tools/csv-to-vcard`, ru `instrumenty/csv-v-vcard`. The `tools` 302 keeps pointing at the first tool (spec FR-015).

## R15. Compatibility claims

Decision: `import-check.md` records each real import (iOS Contacts through iCloud, Google Contacts, Outlook, Android) per version. The page names an application only once its row passes; until then the copy says "address books and contact apps".

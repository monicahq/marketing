# Tasks: Free CSV to vCard converter

Input: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/), [quickstart.md](quickstart.md). Tests are required by SC-001 to SC-004. Engine paths below are relative to `source/_assets/js/tools/`.

## Phase 1: Setup

- [x] T001 Ask the owner to approve `ical.js` as a dev dependency (R11); if approved, `npm install --save-dev ical.js`, otherwise note the fallback in research.md R11
- [x] T002 [P] Move `vcard-to-csv/download.ts` to `shared/download.ts` with a MIME type parameter, update the first tool's controller import, and run `npm test` and `npm run typecheck` to show nothing else moved

## Phase 2: Foundational (blocks every story)

- [x] T003 Add the data-model.md types to `contact-engine/types.ts` (CsvOptions, CsvRecord, CsvColumn, CsvFileSummary, MappingTarget, ColumnMapping, Mapping, VCardVersion, VCardOptions, `Diagnostic.column`, the new codes), additions only
- [x] T004 [P] Write the synthetic fixtures in `tests/fixtures/csv/`, all fictional: common-headings, standard-from-008, google-export, outlook-export, crm-export, semicolon-1252, tab.tsv, utf16-bom, headerless, duplicate-headings (with `__proto__`), quoted-multiline, unterminated-quote, ragged-rows, ambiguous-dates, partial-dates, full-name-only, email-only, injection, rtl-cjk, many-values, report.xlsx (a real minimal XLSX)
- [x] T005 [P] Extend `scripts/fixtures/synthetic.mjs` to write `synthetic-{1000,10000,50000}.csv` into `tests/fixtures/csv/generated/` (gitignored)
- [x] T006 Extract `decodeText` from `contact-engine/decode.ts` (R2) and add `decodeCsv` with the windows-1252 fallback and the overrides; keep the 008 decode tests and golden files passing; test in `tests/contact-engine/csv-decode.test.ts`
- [x] T007 Write the quote-aware reader in `contact-engine/csv-read.ts` (R1, R4: records with index and line, blank count, short and wide rows, unterminated quote fatal); test in `tests/contact-engine/csv-read.test.ts`
- [x] T008 Write delimiter and binary detection in `contact-engine/csv-detect.ts` (R3, `file-not-csv` for ZIP and OLE signatures with the spreadsheet help); test in `tests/contact-engine/csv-detect.test.ts`
- [x] T009 Write the target registry in `contact-engine/mapping/registry.ts` (R5, R6: scalar or repeatable, group targets, type targets) and its select labels' keys
- [x] T010 Write `contact-engine/map-row.ts`: a row and a Mapping to a Contact or a skip (R7, R8, data-model.md eligibility and FN rule); test in `tests/contact-engine/map-row.test.ts`, full-name-only, leading zeros, apostrophe guard and leap days included
- [x] T011 Write `contact-engine/vcard/fold.ts` (byte folding, quoted-printable with soft breaks) and `vcard/profiles.ts` and `vcard/serialize.ts` per contracts/vcard-output.md; test in `tests/contact-engine/vcard.test.ts`, injection and four-byte characters at the fold included
- [x] T012 Write `contact-engine/csv-batch.ts` (files, limits, schemas, mappings, preview pages, export, acknowledgement rule from contracts/worker-protocol.md, Guarantees)
- [x] T013 Write `csv-to-vcard/protocol.ts`, `handler.ts` and `worker.ts` from contracts/worker-protocol.md, with no network API; test the handler directly in `tests/contact-engine/csv-worker.test.ts`
- [x] T014 Add route key `csvToVcard` with the R14 slugs to `config.php`, its `lastmod`, and its place in the `Tools` section of `llms`
- [x] T015 Create the eight page files and `source/_partials/csv-to-vcard/page.blade.php` with the hero (H1, lede, reassurance chips, the 220 by 176 `aria-hidden` illustration slot), following the first tool's `page.blade.php`
- [x] T016 Add `csvToVcard` (hero and converter copy, one and other forms) and `meta.csvToVcard` (title, description, breadcrumb, ogImage) to `lang/en.php`

## Phase 3: User Story 1, turn a spreadsheet into a vCard file (P1, MVP)

- [x] T017 [US1] Write `contact-engine/mapping/aliases.ts` and `suggest.ts` (R5: folded headings, eight languages, the first tool's three header sets, numbered patterns, ambiguity left unmapped, manual choices kept); test in `tests/contact-engine/mapping.test.ts`, the 008 preset fixtures included
- [x] T018 [P] [US1] Write golden files `tests/contact-engine/golden-vcard/<fixture>.3.0.vcf` and `tests/contact-engine/golden-vcard.test.ts`, which also runs `ical.js` over each output when T001 was approved
- [x] T019 [P] [US1] Write `tests/contact-engine/roundtrip.test.ts` (R12) over every `tests/fixtures/vcard/` fixture
- [x] T020 [US1] Write `csv-to-vcard/controller.ts` (`Alpine.data('csvConverter')`, page states from data-model.md, request ids, worker termination on cancel and start over, Intl plurals and numbers) and its lazy hook `data-csv-converter` in `source/_assets/js/app.js`
- [x] T021 [US1] Draw the converter in `source/_partials/csv-to-vcard/converter.blade.php`, `files.blade.php`, `preview.blade.php` (expandable rows), `export.blade.php` and `done.blade.php`, with text-only bindings, `aria-live`, a captioned table, `js-only` and `data-md-skip`
- [x] T022 [P] [US1] Add `source/assets/tools/csv-sample.csv` (fictional) and "Try it with a sample file"
- [x] T023 [P] [US1] Write `tests/e2e/csv-convert.spec.ts` for quickstart scenarios 1, 2 and 11 (bytes against golden, canary request interception)

## Phase 4: User Story 2, map my own column names (P1)

- [x] T024 [US2] Write `contact-engine/mapping/validate.ts` (collisions, type without value, unmapped columns with data); extend `tests/contact-engine/mapping.test.ts`
- [x] T025 [US2] Draw `source/_partials/csv-to-vcard/mapping.blade.php`: a row per column (heading, sample, native grouped select, group and fixed type selects when they apply, status text and icon), three columns on desktop and a card per column on a phone, mapped and unmapped counts, reset and re-run, the acknowledgement
- [x] T026 [P] [US2] Write `tests/e2e/csv-mapping.spec.ts` for quickstart scenarios 3 and 4, keyboard only

## Phase 5: User Story 3, see what could not be converted (P1)

- [x] T027 [US3] Draw the issue summary and list in `source/_partials/csv-to-vcard/issues.blade.php` (file, row, column, reason, never a value), the "Could not be read" and no-eligible states, the partial export confirmation, and the date format select; a message per new diagnostic code in `lang/en.php`
- [x] T028 [P] [US3] Write `tests/e2e/csv-issues.spec.ts` for quickstart scenarios 5 and 8

## Phase 6: User Story 4, choose the vCard version (P2)

- [x] T029 [P] [US4] Add golden files `<fixture>.2.1.vcf` and `<fixture>.4.0.vcf` and the version warnings to the preview reply
- [x] T030 [US4] Add the version select with its one-line help to `export.blade.php`, and the warning counts that follow it
- [x] T031 [P] [US4] Write `tests/e2e/csv-versions.spec.ts` for quickstart scenario 6
- [ ] T032 [US4] Import the golden files into iOS Contacts (through iCloud), Google Contacts, Outlook.com and Android, record each in `specs/009-csv-to-vcard/import-check.md` (R15), and fix what does not land

## Phase 7: User Stories 5 and 6, several files and overrides (P2)

- [x] T033 [US5] Add per-schema mappings to `mapping.blade.php`: files with equal headings share one mapping on their own, so no "Apply to matching files" control is needed (see contracts/worker-protocol.md)
- [x] T034 [US6] Draw `source/_partials/csv-to-vcard/csv-settings.blade.php` in a native `<details>` (delimiter, encoding, header row, raw sample table), open when detection is uncertain
- [x] T035 [P] [US5] [US6] Write `tests/e2e/csv-files.spec.ts` for quickstart scenarios 7 and 9

## Phase 8: User Stories 7 and 8, large files and no JavaScript (P3)

- [x] T036 [US7] Draw progress and cancel in `converter.blade.php`; write `tests/e2e/csv-performance.spec.ts` for quickstart scenario 10 and record the 50,000 row timing in `import-check.md`
- [x] T037 [US8] Draw how it works, the example CSV, supported fields, version guidance, privacy, the FAQ (shared `_partials/faq`, product spec §6 topics) and the Monica CTA, with the `<noscript>` notice and their copy in `lang/en.php`
- [x] T038 [US8] Add the `WebApplication` node for `csvToVcard` in `source/_partials/seo.blade.php`
- [x] T039 [P] [US8] Link the tool from `resources-menu.blade.php` and `site-footer.blade.php`, and link the two converters to each other
- [x] T040 [P] [US8] Write `tests/e2e/csv-static.spec.ts` for quickstart scenario 12

## Phase 9: Polish

- [x] T041 Translate every new key into fr, de, es, pt, nl, zh and ru with the `translate` skill
- [x] T042 Draw the social cards with `npm run og -- csvToVcard`, look at them, commit them
- [x] T043 Amend `.claude/CLAUDE.md` ("Where things go", the free tools section) and `source/_assets/js/tools/README.md`
- [x] T044 Add the `changes.php` entry with the `site-changes` skill
- [x] T045 Run `npm test`, `npm run typecheck`, `npm run build`, `npm run test:e2e` and every quickstart scenario in both themes, at 320 px, in German and Chinese; confirm the 008 golden files are unchanged

## Dependencies

Setup → Foundational (T003 before T006 to T013; T009 before T010; T014 before T015) → US1 → US2 → US3 → US4, US5 and US6 in any order → US7 and US8 → Polish. T032 needs T029. T018 needs T001's answer. [P] tasks touch distinct files: T004 and T005; T018, T019, T022 and T023; T039 and T040.

## Strategy

MVP is Phases 1 to 3: the automatic mapping already recognises common headings and the first tool's, so a Standard CSV converts end to end. US2 makes any CSV work, US3 makes loss visible; together they are the first shippable release. The import check (T032) gates naming any application on the page (FR-019).

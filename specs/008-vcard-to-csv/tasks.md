# Tasks: Free vCard to CSV converter

Input: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/), [quickstart.md](quickstart.md). Tests are required by SC-001 and SC-003. Engine paths below are relative to `source/_assets/js/tools/`.

## Phase 1: Setup

- [x] T001 Get the owner's approval for `typescript`, `vitest` and `@playwright/test` (plan, Technical Context), then add them with `npm install --save-dev` and the `test`, `test:e2e` and `typecheck` scripts in `package.json`
- [x] T002 [P] Add `tsconfig.json` (strict, `noEmit`, DOM libs; the worker types its own global scope in T013)
- [x] T003 [P] Add `vitest.config.ts` (`tests/contact-engine/**/*.test.ts`) and `playwright.config.ts` (three browsers, `npm run serve` on `build_production/`, `tests/e2e/`)
- [x] T004 [P] Run `npm run typecheck` and `npm test` before the production build and `npm run test:e2e` after it, before the deploy, in `.github/workflows/ci.yml`

## Phase 2: Foundational (blocks every story)

- [x] T005 Write the engine's types in `contact-engine/types.ts`, as data-model.md defines them: ContentLine, TypedValue, PostalAddress, ContactDate, Contact, Diagnostic (`Diagnostic.code` limited to the codes table), FileSummary, ExportOptions, Column, and the FieldKey list in column order
- [x] T006 [P] Write the synthetic fixtures in `tests/fixtures/vcard/`, one `.vcf` per exporter and edge case in spec.md and R1 (apple-icloud, google, android, outlook-21-qp, thunderbird, samsung, carddav-40, mixed-versions, mixed-broken, utf16-bom, latin1-no-charset, many-values, partial-dates, formula-injection, rtl-cjk, not-a-vcard), all fictional; large photos come from the generator
- [x] T007 [P] Write `scripts/fixtures/synthetic.mjs`, which generates `synthetic-{100,1000,10000,50000}.vcf` into `tests/fixtures/vcard/generated/` (gitignored), deterministically from a seed
- [x] T008 Decode a file's bytes in `contact-engine/decode.ts` (R2), returning text plus FileSummary.encoding and the `encoding-assumed` and `charset-unsupported` diagnostics; test in `tests/contact-engine/decode.test.ts`
- [x] T009 Split cards, unfold lines and parse content lines in `contact-engine/split.ts` and `content-line.ts` (R1), giving data-model.md ContentLine (`ContentLine.params` with bare 2.1 types folded into TYPE, `ContentLine.line`). Skip inline PHOTO, LOGO, SOUND and KEY values without decoding them, keep an unterminated card with `card-unterminated`, and skip a `card-empty` one; test in `tests/contact-engine/parse.test.ts`
- [x] T010 Decode values per version in `contact-engine/values.ts`: QP to bytes through its CHARSET, backslash unescaping per component, `tel:` scheme removal, and dates into data-model.md ContactDate (`ContactDate.year` only when written); test in `tests/contact-engine/values.test.ts`
- [x] T011 Normalise cards into data-model.md Contact in `contact-engine/normalize.ts`: TypedValue (`TypedValue.types` lower case without pref, `TypedValue.label` from Apple `X-ABLabel` groups, `TypedValue.preference`), PostalAddress, `Contact.source`, and the `property-unmapped`, `photo-skipped`, `date-unreadable` and `version-missing` diagnostics; test in `tests/contact-engine/normalize.test.ts`
- [x] T012 Write the cell guard in `contact-engine/guard.ts` (R5) and the RFC 4180 writer in `contact-engine/csv.ts` (R6, row-length assertion, BOM, CRLF); test in `tests/contact-engine/csv.test.ts`, the formula-injection cases included
- [x] T013 Write `vcard-to-csv/protocol.ts` from contracts/worker-protocol.md, and `vcard-to-csv/worker.ts` handling `add` (progress per 256 KiB, limits from FileSummary and the `too-many-*` codes) and `remove`, with no network API; test the worker's handlers directly in `tests/contact-engine/worker.test.ts`
- [x] T014 Add route key `vcardToCsv` (slugs: en `tools/vcard-to-csv`, fr `outils/vcard-en-csv`, de `werkzeuge/vcard-zu-csv`, es `herramientas/vcard-a-csv`, pt `ferramentas/vcard-para-csv`, nl `tools/vcard-naar-csv`, zh `tools/vcard-to-csv`, ru `instrumenty/vcard-v-csv`) and the pageless `tools` prefix to `config.php`, with `lastmod` and a `Tools` section in `llms`
- [x] T015 Extend the `_redirects` listener in `bootstrap.php` to send each locale's `tools` prefix to its converter with a 302 (R9)
- [x] T016 Create the eight page files `source/<locale>/<slug>.blade.php` and `source/_partials/vcard-to-csv/page.blade.php` with the hero (the H1, the lede, three reassurance chips, and the illustration slot: an `aria-hidden` 220 by 176 tinted panel), from the design file
- [x] T017 Add `vcardToCsv` (hero and converter copy, `one` and `other` forms per R10) and `meta.vcardToCsv` (title, description, breadcrumb, ogImage) to `lang/en.php`

## Phase 3: User Story 1, turn a vCard file into a spreadsheet (P1, MVP)

- [x] T018 [P] [US1] Write the Standard profile in `contact-engine/profiles/standard.ts` and the schema in `contact-engine/schema.ts`, following contracts/csv-output.md and the default ExportOptions (data-model.md ExportOptions.fields, the defaults list)
- [x] T019 [P] [US1] Write the golden files `tests/contact-engine/golden/<fixture>.standard.csv` and a test `tests/contact-engine/golden.test.ts` that converts each fixture and compares bytes
- [x] T020 [US1] Add `preview` (20 rows, same `schema()` and `row()` as the export) and `export` (transferred ArrayBuffer) to `vcard-to-csv/worker.ts`
- [x] T021 [US1] Write `vcard-to-csv/download.ts` (Blob, object URL revoked after the click, `data-turbo="false"` anchor) and `vcard-to-csv/controller.ts` (`Alpine.data('vcardConverter')`: phases from data-model.md "States of the converter", request ids, worker termination on cancel and start over, Intl plurals and numbers); register it in `source/_assets/js/app.js`
- [x] T022 [US1] Draw the converter in `source/_partials/vcard-to-csv/converter.blade.php`, `drop-zone.blade.php`, `files.blade.php`, `preview.blade.php`, `download.blade.php` and `done.blade.php`, from the design's empty, drag over, parsing, ready and success states, with text-only bindings, `aria-live`, a captioned table, `js-only` and `data-md-skip`
- [x] T023 [P] [US1] Add `source/assets/tools/vcard-sample.vcf` (fictional) and the "Try it with a sample file" action, which fetches it from the site's own origin
- [x] T024 [P] [US1] Write `tests/e2e/convert.spec.ts` for quickstart scenarios 2, 3 and 10 (the download's bytes against golden, and request interception that fails on any fixture value)

## Phase 4: User Story 2, understand what could not be converted (P1)

- [x] T025 [US2] Draw the issue summary and the expandable list (file, record, property, what happened, never a value) in `source/_partials/vcard-to-csv/issues.blade.php`, plus the failure and the no-valid-contact states, with a message per data-model.md Diagnostic.code in `lang/en.php`
- [x] T026 [P] [US2] Write `tests/e2e/issues.spec.ts` for quickstart scenario 4 and an unreadable file kept beside a valid one

## Phase 5: User Story 3, choose the columns and the CSV dialect (P2)

- [x] T027 [US3] Draw the format, delimiter, BOM and column panel (select all, reset defaults, select none, grouped as the design groups them) in `source/_partials/vcard-to-csv/settings.blade.php`, wired to data-model.md ExportOptions (`ExportOptions.fields`, `ExportOptions.delimiter`, `ExportOptions.bom`), and disable the download when no field is selected
- [x] T028 [US3] Add the preview search to `contact-engine/search.ts` (contracts/worker-protocol.md, Guarantees) and to the preview partial, with the "only filters this preview" note; test in `tests/contact-engine/search.test.ts`
- [x] T029 [P] [US3] Write `tests/e2e/settings.spec.ts` for quickstart scenarios 5 and 6

## Phase 6: User Story 4, export for Google Contacts or Outlook (P2)

- [x] T030 [P] [US4] Write `contact-engine/profiles/google.ts` (R3) with golden `tests/contact-engine/golden/<fixture>.google.csv`, and a test that its fixed headers are a subset of `tests/fixtures/presets/google-template.csv` in the template's order
- [x] T031 [P] [US4] Write `contact-engine/profiles/outlook.ts` (R4) with golden `<fixture>.outlook.csv`, and a test that its header row equals `tests/fixtures/presets/outlook-sample.csv`'s, and that `drops()` is true once per contact losing a value
- [x] T032 [US4] Add the preset note, the fixed-options state and the "Use Standard CSV instead" warning to `settings.blade.php`, with the export's filename from contracts/csv-output.md
- [ ] T033 [US4] Import every `golden/*.google.csv` and `*.outlook.csv` into a test Google account, Outlook.com and classic Outlook (English) with fictional contacts, fix the mappings until they land in the right fields, and record the results in `specs/008-vcard-to-csv/import-check.md`
- [x] T034 [P] [US4] Write `tests/e2e/presets.spec.ts` for quickstart scenario 7

## Phase 7: User Story 5, large batches stay usable (P2)

- [x] T035 [US5] Draw the parsing state (determinate progress, status, cancel) in `converter.blade.php`, and confirm the limits refuse with their reason in `worker.ts`
- [x] T036 [P] [US5] Write `tests/e2e/performance.spec.ts` for quickstart scenarios 8 and 9 (10,000 contacts in 5 s or less on Chromium, no long task over 50 ms on the main thread, cancel within 1 s), and record the measured 50,000 timing in `specs/008-vcard-to-csv/import-check.md`

## Phase 8: User Story 6, learn about the tool without JavaScript (P3)

- [x] T037 [US6] Draw how it works, supported formats, privacy, the FAQ (shared `_partials/faq`) and the Monica CTA in `source/_partials/vcard-to-csv/how.blade.php`, `formats.blade.php` and `privacy.blade.php`, with the `<noscript>` notice, and their copy in `lang/en.php`
- [x] T038 [US6] Add the `WebApplication` node (`<canonical>#app`, free, no rating) for `vcardToCsv` in `source/_partials/seo.blade.php`
- [x] T039 [P] [US6] Add the Free tools section to the Resources menu's aside in `source/_partials/resources-menu.blade.php` and under Comparisons in `source/_partials/site-footer.blade.php`
- [x] T040 [P] [US6] Write `tests/e2e/static.spec.ts` for quickstart scenarios 1, 11 and 12

## Phase 9: Polish

- [x] T041 Translate every new key into fr, de, es, pt, nl, zh and ru with the `translate` skill, keeping the CSV headers English
- [x] T042 Draw the eight social cards with `npm run og -- vcardToCsv`, look at them, and commit them in `source/og/`
- [x] T043 Amend `.claude/CLAUDE.md` ("Where things go", the `tools` prefix, the test commands) and document the tool's architecture, formats, limits and known gaps in `source/_assets/js/tools/README.md`
- [x] T044 Add the `changes.php` entry with the `site-changes` skill
- [ ] T045 Run `npm test`, `npm run typecheck`, `npm run build`, `npm run test:e2e` and every quickstart scenario, and open each Standard golden file in Excel, Google Sheets, Numbers and LibreOffice

## Dependencies

Setup → Foundational (T005 before T008 to T013; T014 before T016) → US1 → US2, US3, US4 and US5 in any order → US6 → Polish. US4's T033 needs T030 and T031. Inside a story, [P] tasks touch distinct files. Examples: T018, T019, T023 and T024 together; T030 and T031 together; T039 and T040 together.

## Strategy

MVP is Phases 1 to 3: one profile, the full engine and the page shell, testable end to end. Each later phase adds one story with its own e2e test. The import check (T033) gates advertising the presets, as FR-009 requires.

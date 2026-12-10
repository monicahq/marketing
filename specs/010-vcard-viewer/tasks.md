# Tasks: Free vCard viewer

Input: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/), [quickstart.md](quickstart.md). Tests are required by SC-001 to SC-003. Engine paths below are relative to `source/_assets/js/tools/`.

## Phase 1: Setup

- [X] T001 Run `npm test` and `npm run typecheck` on the untouched branch and keep the result as the baseline the converters' golden files are compared with

## Phase 2: Foundational (blocks every story)

- [X] T002 Add to `contact-engine/types.ts` the data-model.md engine additions (`RawCard.range`, `Diagnostic.severity` `'info'`, `Diagnostic.line`, the new `DiagnosticCode` values), additions only
- [X] T003 [P] Write the fictional fixtures in `tests/fixtures/viewer/`: icloud-groups (Apple `itemN.X-ABLabel`, X-SOCIALPROFILE, embedded PNG), bom-crlf-multibyte (three records, BOM, CRLF, accents and CJK), lf-only, mixed-versions (2.1 quoted-printable, 3.0, 4.0, unknown 5.0), broken (unterminated card, line without colon, `BDAY:2023-02-30`, no VERSION), photos (valid JPEG, GIF, WebP, SVG, PNG over 16 MP header, URI), hostile (markup and script in FN, NOTE, a parameter and the filename), no-records.txt, duplicates (same name, same UID), rtl-cjk
- [X] T004 [P] Extend `scripts/fixtures/synthetic.mjs` to write `synthetic-viewer-{1000,5000,50000}.vcf` into `tests/fixtures/viewer/generated/` (gitignored), behind `--viewer` so the browser tests never wait on them
- [X] T005 Add the `ranges` and `binary: 'keep'` options to `contact-engine/split.ts` (R1, R3), scanning line breaks for offsets, default output unchanged; test in `tests/contact-engine/split-ranges.test.ts` (CRLF, LF, CR, BOM, folds, 2.1 base64 without indent) and confirm the 008 and 009 golden files are unchanged
- [X] T006 Write `contact-engine/ranges.ts` (R2: character offsets to byte offsets for UTF-8, UTF-16 LE/BE and windows-1252, `range-unreliable` otherwise); test in `tests/contact-engine/viewer-ranges.test.ts` that every record of `bom-crlf-multibyte` and `mixed-versions` slices to its exact source bytes
- [X] T007 Export `fold` from `contact-engine/search.ts`, behaviour unchanged
- [X] T008 Write `contact-engine/viewer/record.ts`: one RawCard to a ViewerRecord (data-model.md `ViewerRecord.id`, `ViewerRecord.contact`, `ViewerRecord.byteRange`, `ViewerProperty.value`, `ViewerProperty.known`, `ViewerProperty.binaryBytes`), R4 for unterminated cards, `record-no-name` and `version-unknown`; test in `tests/contact-engine/viewer-record.test.ts`
- [X] T009 Write `contact-engine/viewer/session.ts`: sources, limits checked before reading, add with progress and yielding every 500 cards (R9), cancel, remove, clear, totals that reconcile (data-model.md `ViewerSource.id` never reused); test in `tests/contact-engine/viewer-session.test.ts`
- [X] T010 Write `vcard-viewer/protocol.ts`, `handler.ts` and `worker.ts` from contracts/worker-protocol.md, with no network API; test the handler directly in `tests/contact-engine/viewer-worker.test.ts`, stale ids dropped
- [X] T011 Add route key `vcardViewer` with the R11 slugs to `config.php`, its `lastmod`, and its place in the `Tools` section of `llms`
- [X] T012 Create the eight page files and `source/_partials/vcard-viewer/page.blade.php` with the hero (H1, lede, the converters' `aria-hidden` illustration slot), following `source/_partials/csv-to-vcard/page.blade.php`
- [X] T013 Add `vcardViewer` (hero, workspace and state copy from the design file, diagnostics messages per code, one and other forms) and `meta.vcardViewer` (title, description, breadcrumb, ogImage) to `lang/en.php`

## Phase 3: User Story 1, see who is in a file (P1, MVP)

- [X] T014 [US1] Write `contact-engine/viewer/overview.ts` (R5): the product spec §3.4 sections from Contact and the card's lines, populated only, repeated values with original labels, partial and invalid dates as written; test in `tests/contact-engine/viewer-overview.test.ts` with `icloud-groups`
- [X] T015 [US1] Write `vcard-viewer/controller.ts` (`Alpine.data('vcardViewer')`, page states from data-model.md, request ids, Intl plurals and numbers, one polite live region) and its lazy hook `data-vcard-viewer` in `source/_assets/js/app.js`
- [X] T016 [US1] Draw `source/_partials/vcard-viewer/viewer.blade.php`, `drop.blade.php`, `files.blade.php` (summary, expandable file list, Add files, Clear all), `list.blade.php` (rows as buttons, `aria-current`, data-model.md `ListRow.name` fallbacks), `detail.blade.php` and `overview.blade.php`, text-only bindings, `js-only` and `data-md-skip`
- [X] T017 [P] [US1] Add `source/assets/tools/viewer-icloud.vcf` and `viewer-old-phone.vcf` (R12) and "Try with sample contacts"
- [X] T018 [P] [US1] Write `tests/e2e/viewer-open.spec.ts` for quickstart scenarios 1, 2 and 13

## Phase 4: User Story 2, find one person (P1)

- [X] T019 [US2] Write `contact-engine/viewer/query.ts` (R6, R7: index built once, terms, collation, ties, missing last, filters per data-model.md `ViewerQuery.sort`, `ViewerQuery.direction`, `ViewerQuery.filters`, `ViewerQuery.limit`, selection kept or moved); test in `tests/contact-engine/viewer-query.test.ts`, accents, phone punctuation and non-Latin text included
- [X] T020 [US2] Draw search, sort with direction, the filter panel (groups, counts, explanation line), the count, "Clear search and filters", "Show 100 more", "No contact matches" and "No contact selected" in `list.blade.php` and `filters.blade.php`, with a 150 ms debounce in the controller
- [X] T021 [P] [US2] Write `tests/e2e/viewer-search.spec.ts` for quickstart scenarios 5, 6 and 11

## Phase 5: User Story 3, inspect the original properties (P1)

- [X] T022 [US3] Draw `properties.blade.php` (group, name, parameters, Custom badge, line, Binary data with size and bounded preview, "Show all" past 280 characters) and `raw.blade.php` ("Original decoded text", wrap toggle, 6,000 character preview, "Show everything"), tabs with arrow keys, Home and End (R13)
- [X] T023 [P] [US3] Write `tests/e2e/viewer-inspect.spec.ts` for quickstart scenarios 3 and 4

## Phase 6: User Stories 4 and 5, copy, extract, diagnose (P2)

- [X] T024 [US4] Add Copy (one value), Copy details (plain text, repeats kept, no binary), Copy raw text (full, via `raw`) and their success and failure toasts to the controller and partials
- [X] T025 [US4] Add Download vCard: `file.slice` with data-model.md `ViewerRecord.byteRange`, disabled with its reason when null, sanitised name (R10), through `shared/download.ts`
- [X] T026 [US5] Write `contact-engine/viewer/photo.ts` (R8: signatures, header dimensions, data-model.md `PhotoInfo.kind`); test in `tests/contact-engine/viewer-photo.test.ts`; request photos for drawn rows and the selection, revoke object URLs on change, removal and clear
- [X] T027 [US5] Draw the diagnostics block of `detail.blade.php` (severity in text and icon, line, property, message) and the recovery state in `states.blade.php`
- [X] T028 [P] [US4] [US5] Write `tests/e2e/viewer-extract.spec.ts` for quickstart scenarios 7, 8 and 9

## Phase 7: User Stories 6 and 7, several files, phones, no JavaScript (P3)

- [X] T029 [US6] Add the Source file filter, Remove file, the limit notices, progress and cancel, and the one-pane layout under `lg` with "Back to contacts" restoring search, scroll and focus
- [X] T030 [P] [US6] Write `tests/e2e/viewer-files.spec.ts` for quickstart scenarios 10, 12 and 14
- [X] T031 [US7] Draw `how.blade.php`, `cta.blade.php` (FR-014), `tools.blade.php` and the FAQ (shared `_partials/faq`, the design's eight questions) with the `<noscript>` notice and their copy in `lang/en.php`
- [X] T032 [US7] Add the `WebApplication` node for `vcardViewer` in `source/_partials/seo.blade.php`
- [X] T033 [P] [US7] Link the tool from `resources-menu.blade.php` and `site-footer.blade.php`, and from both converters' pages
- [X] T034 [P] [US7] Write `tests/e2e/viewer-static.spec.ts` for quickstart scenario 15

## Phase 8: Polish

- [X] T035 Translate every new key into fr, de, es, pt, nl, zh and ru with the `translate` skill
- [X] T036 Draw the social cards with `npm run og -- vcardViewer`, look at them, commit them
- [X] T037 Amend `.claude/CLAUDE.md` ("Where things go", the free tools section) and `source/_assets/js/tools/README.md`
- [X] T038 Add the `changes.php` entry with the `site-changes` skill
- [ ] T039 Run `npm test`, `npm run typecheck`, `npm run build`, `npm run test:e2e` and every quickstart scenario in both themes, at 320 px, in German and Chinese; record the 5,000 and 50,000 record timings for the pull request; confirm the converters' golden files are unchanged

## Dependencies

Setup → Foundational (T002 before T005, T006, T008; T005 and T006 before T008; T008 before T009 before T010; T011 before T012) → US1 → US2 → US3 → US4 and US5 → US6 and US7 → Polish. T025 needs T006. [P] tasks touch distinct files: T003 and T004; T017 and T018; T030, T033 and T034.

## Strategy

MVP is Phases 1 to 3: a file opens, its contacts are listed and each reads in the Overview. US2 makes large address books usable and US3 adds the inspector; together they are the first shippable release. US4 and US5 add extraction and diagnostics before launch, since the product spec's acceptance criteria name both.

## Implementation notes

- The browser tests landed in four files rather than six: `viewer-open.spec.ts` (T018), `viewer-list.spec.ts` (T021), `viewer-record.spec.ts` (T023, T028) and `viewer-static.spec.ts` (T030, T034, with the narrow layout).
- T039: the automated runs pass (unit, typecheck, production build, every browser test in three browsers). The manual pass through the quickstart in both themes, at 320 px, in German and Chinese is still to do.

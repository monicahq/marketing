# Tasks: Free vCard merger

Input: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/](contracts/), [quickstart.md](quickstart.md). Tests are required by SC-001 to SC-003. Engine paths below are relative to `source/_assets/js/tools/`.

## Phase 1: Setup

- [X] T001 Run `npm test` and `npm run typecheck` on the untouched branch and keep the result as the baseline the other tools' golden files are compared with

## Phase 2: Foundational (blocks every story)

- [X] T002 Add `encoding-mixed` and `property-lost` to `DiagnosticCode` in `contact-engine/types.ts`, additions only (data-model.md, diagnostic codes)
- [X] T003 [P] Write `contact-engine/merger/types.ts` with data-model.md `MergeSettings.mode`, `MergeSettings.version`, `MergeSettings.revision`, every `MergePlan` field and every `MergeOutput` field
- [X] T004 [P] Write the fictional fixtures in `tests/fixtures/merger/`: a.vcf (2 cards), b.vcf (3 cards, one sharing a's name and UID), bom-no-final-break (UTF-8 BOM, last card without a line break), latin1 (windows-1252 accents), mixed-versions (2.1 quoted-printable, 3.0 with an `itemN` group and `X-` property, 4.0 with `KIND`, `GENDER`, `ANNIVERSARY`, `BDAY:--0312`), photos (embedded 2.1 base64, 3.0 `ENCODING=b`, 4.0 `data:` URI, a URI photo), broken (unterminated card, card without VERSION), hostile (markup and script in FN, NOTE and the filename), no-records.txt
- [X] T005 [P] Extend `scripts/fixtures/synthetic.mjs` with `--merger` to write three files totalling 5,000 and 50,000 records into `tests/fixtures/merger/generated/` (gitignored)
- [X] T006 Write `contact-engine/merger/plan.ts`: `planMerge(session, order, settings)` over a `ViewerSession` (R1), inclusion rule R2, order R3, blocks R5, filling data-model.md `MergePlan.readable`, `MergePlan.leftOut`, `MergePlan.withWarnings`, `MergePlan.versions`, `MergePlan.encodings`, `MergePlan.blocked`, `MergePlan.readableFiles`; test the reconciliation rule and every block in `tests/contact-engine/merger-plan.test.ts`
- [X] T007 Write `vcard-merger/protocol.ts`, `handler.ts` and `worker.ts` from contracts/worker-protocol.md (`add`, `cancel`, `remove`, `clear`, `order`, `plan`, `build`, refusals, stale ids dropped), no network API; test the handler in `tests/contact-engine/merger-worker.test.ts`
- [X] T008 Add route key `vcardMerger` with the R11 slugs to `config.php`, its `lastmod`, and its place in the `Tools` section of `llms`
- [X] T009 Create the eight page files and `source/_partials/vcard-merger/page.blade.php` with the hero (H1, lede, the three reassurance lines, the other tools' `aria-hidden` illustration slot), following `source/_partials/vcard-viewer/page.blade.php`
- [X] T010 Add `vcardMerger` (hero, workspace, state, loss reason and diagnostics copy from the design file, Russian counts as label and number) and `meta.vcardMerger` (title, description, breadcrumb, ogImage) to `lang/en.php`

## Phase 3: User Story 1, combine files into one (P1, MVP)

- [X] T011 [US1] Write the preserve build in `contact-engine/merger/build.ts` (R4): data-model.md `MergeOutput.parts` from each included record's `byteRange`, a separator only after a record not ending in a line break, one BOM for UTF-16, `MergeOutput.encoding`, `MergeOutput.count` equal to `MergePlan.readable`; test in `tests/contact-engine/merger-build.test.ts` that joining the parts over the fixtures' bytes equals each source record exactly, with no interior BOM
- [X] T012 [US1] Write `vcard-merger/controller.ts` (`Alpine.data('vcardMerger')`, data-model.md page state `phase`, `files`, `done`, request ids, Intl plurals and numbers, one polite live region), building the download as `new Blob(parts)` from `File.slice()` through `shared/download.ts`, and the lazy hook `data-vcard-merger` in `source/_assets/js/app.js`
- [X] T013 [US1] Draw `source/_partials/vcard-merger/merger.blade.php`, `drop.blade.php` (dropzone, Browse files, limits line), `files.blade.php` and `file-row.blade.php` (position, name truncated with full accessible name, meta, badges, Details), `summary.blade.php` (four counts, the duplicates line), `build.blade.php` (the merge button with its count and disabled reason) and `done.blade.php` (Download again, Start over, then the invitation), text-only bindings, `js-only` and `data-md-skip`
- [X] T014 [US1] Add the one readable file state ("Add at least one more file to combine") from data-model.md `MergePlan.blocked` `too-few-files`
- [X] T015 [P] [US1] Add `source/assets/tools/merger-iphone-2019.vcf`, `merger-google-contacts.vcf` and `merger-work-outlook.vcf` (R12) and "Try it with three example files"
- [X] T016 [P] [US1] Write `tests/e2e/merger-combine.spec.ts` for quickstart scenarios 1, 2, 4, 5 and 13

## Phase 4: User Story 2, order of the files (P1)

- [X] T017 [US2] Add Move up, Move down, Remove and desktop drag reordering to `file-row.blade.php` and the controller (`order` message, focus kept on the moved row or moved to a neighbour after removal, each announced), Clear all with its inline confirmation, and "Possible repeat" (R10) on data-model.md page state `files`
- [X] T018 [P] [US2] Write `tests/e2e/merger-order.spec.ts` for quickstart scenario 3, removal focus and the repeated file

## Phase 5: User Story 3, records left out (P1)

- [X] T019 [US3] Draw the Details disclosure (position, encoding, versions, records, each left out ordinal and reason, no contact content), the "Could not be read" row and the skip notice with its checkbox, bound to data-model.md page state `ackSkip` and `MergeSettings.revision` (R9)
- [X] T020 [P] [US3] Write `tests/e2e/merger-issues.spec.ts` for quickstart scenario 9 and the stale tick after a move

## Phase 6: User Stories 4 and 5, convert and incompatible encodings (P2)

- [X] T021 [US4] Write `contact-engine/vcard/transcode.ts` (R6, R7): one card's lines into 3.0 or 4.0, parameters, binaries, escapes, folding through `vcard/fold.ts`, groups and `X-` kept, data-model.md `MergePlan.losses` and `MergePlan.lossContacts` from the closed table; test in `tests/contact-engine/transcode.test.ts` per target, reading every output back with ical.js
- [X] T022 [US4] Add the convert build to `contact-engine/merger/build.ts` (data-model.md `MergeOutput.bytes` UTF-8 with CRLF, transferred) and losses to `plan.ts`; extend `merger-build.test.ts` with the round trip of `mixed-versions` and `photos`
- [X] T023 [US4] Draw `output.blade.php`: two native radio cards, the target chips with 2.1 disabled and its reason (R8), the versions line in preserve, the loss list (a table from `sm`, stacked under it) and its checkbox bound to page state `ackLoss`, and "Keep original versions instead"
- [X] T024 [US5] Draw the `encoding-mixed` and `range-unreliable` notices naming the encodings from data-model.md `MergePlan.encodings`, with "Convert to one version"
- [X] T025 [P] [US4] [US5] Write `tests/e2e/merger-convert.spec.ts` for quickstart scenarios 6, 7 and 8

## Phase 7: User Story 6, preview (P2)

- [X] T026 [US6] Answer `preview` in the handler with `viewer/query.ts` `runQuery` (R13), and draw `preview.blade.php` (disclosure, search with its help line, 20 rows then "Show 50 more", the two counts, "No contact in the preview matches" with "Clear search"), page state `query` and `shown` never sent with a build
- [X] T027 [P] [US6] Write `tests/e2e/merger-preview.spec.ts` for quickstart scenario 10

## Phase 8: User Stories 7, 8 and 9, file name, long work, no JavaScript (P3)

- [X] T028 [US7] Draw `filename.blade.php` and validate data-model.md page state `fname` per product spec §3.7 in the controller, renaming without a rebuild
- [X] T029 [US8] Add reading and building progress (real share or indeterminate bar, reduced motion respected), Cancel for both, the `out-of-memory` and `build-failed` panel with "Try again" and "Back to settings", and the limit refusals in `states.blade.php`
- [X] T030 [P] [US7] [US8] Write `tests/e2e/merger-files.spec.ts` for quickstart scenarios 11, 12 and 14, and `tests/contact-engine/merger-performance.test.ts` for scenario 15
- [X] T031 [US9] Draw `how.blade.php`, the files versus people explainer, `versions.blade.php`, `privacy.blade.php`, `tools.blade.php`, `cta.blade.php` (FR-015) and the FAQ (shared `_partials/faq`, the design's seven questions) with the `<noscript>` notice
- [X] T032 [US9] Add the `WebApplication` node for `vcardMerger` in `source/_partials/seo.blade.php`
- [X] T033 [P] [US9] Link the tool from `resources-menu.blade.php`, `site-footer.blade.php` and the three other tools' related tools blocks
- [X] T034 [P] [US9] Write `tests/e2e/merger-static.spec.ts` for quickstart scenario 16 and the 320 px layout

## Phase 9: Polish

- [X] T035 Translate every new key into fr, de, es, pt, nl, zh and ru with the `translate` skill
- [X] T036 Draw the social cards with `npm run og -- vcardMerger`, look at them, commit them
- [X] T037 Amend `.claude/CLAUDE.md` ("Where things go", the free tools section) and `source/_assets/js/tools/README.md`
- [X] T038 Add the `changes.php` entry with the `site-changes` skill
- [ ] T039 Run `npm test`, `npm run typecheck`, `npm run build`, `npm run test:e2e` and every quickstart scenario in both themes, at 320 px, in German and Chinese; record the 5,000 and 50,000 record timings for the pull request; confirm the other tools' golden files are unchanged

## Dependencies

Setup → Foundational (T002 and T003 before T006; T006 before T007; T008 before T009) → US1 → US2 and US3 → US4 and US5 → US6 → US7, US8 and US9 → Polish. T022 needs T021. [P] tasks touch distinct files: T003, T004 and T005; T015 and T016; T030, T033 and T034.

## Strategy

MVP is Phases 1 to 3: two files combine into one exact download in preserve mode. US2 and US3 complete the first shippable release, since order and the left out acknowledgment are acceptance criteria. US4 and US5 add conversion before launch; US6 to US9 finish the page.

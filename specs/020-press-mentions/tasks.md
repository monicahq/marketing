# Tasks: Press and mentions

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [quickstart.md](quickstart.md), [design/](design/). The plan asks for Vitest and Playwright tests on the search; the catalogue is checked by the build.

## Phase 1: Setup

- [X] T001 Cut the branch `2027-01-01-press-mentions` off an up to date `main`
- [X] T002 [P] Draw the 44 census countries, by uppercase ISO code, in source/_partials/flag.blade.php
- [X] T003 [P] Amend principle IV for untranslated mention descriptions only, name `source/_press/` as a place for copy, and move the version to 1.1.0, in .specify/memory/constitution.md

## Phase 2: Foundational (blocks every story)

- [X] T004 Write the reader in scripts/press/catalogue.php: load the files of data-model.md, keep the public mentions ("Who is public"), sort by category, date, then title, count the figures, and work out `rel` from data-model.md `Mention.relation` and `Source.uncertain`
- [X] T005 Add the eight failing rules and the duplicate warning of data-model.md to scripts/press/catalogue.php, every error listed at once with its entry, covering data-model.md `Source.country_source`, `Source.logo_attribution`, `Mention.country_source`, `Mention.alternate_urls`, `Mention.status` and `Mention.verification_status`
- [X] T006 Expose the catalogue to templates in config.php, read once per build
- [X] T007 Read ten census publications at their address and enter them, verified, covering every category the sample allows, a reprint, a team talk, a competitor, a paywall and an unknown date, in source/_press/sources.json and source/_press/publications/
- [X] T008 Break each rule once on a scratch copy and check that the message names the entry (quickstart, "Each rule"), against source/_press/

## Phase 3: User Story 1, see who has written about Monica (P1) MVP

**Goal**: the whole catalogue on one page, in eight languages. **Independent test**: quickstart 1, 2, 10, 11 and 12.

- [X] T009 [US1] Add the route `press` with its eight slugs, its `lastmod` and its place in `llms` under Company, in config.php
- [X] T010 [US1] Write the English copy: `press` (introduction, figures, ten categories, labels, filters, empty state, country and language names), `meta.press` with its `ogImage`, and the footer label, in lang/en.php
- [X] T011 [US1] Draw the introduction with its two links, the figures (hidden ones left out), the categories and the row (flag beside the country, `lang` on the title and on an English description, labels, secondary links, `rel`), from design/press-page.blade.php, in source/_partials/press/
- [X] T012 [US1] Create the eight page files in source/{en,fr,de,es,pt,nl,zh,ru}/ under their translated slug
- [X] T013 [P] [US1] Make the page a `CollectionPage` in source/_partials/seo.blade.php and give it its search targets in every language in scripts/seo/topics.php
- [X] T014 [P] [US1] Link "Press & mentions" in the Company section of source/_partials/site-footer.blade.php
- [X] T015 [US1] Translate the copy of T010 (translate skill) in lang/{fr,de,es,pt,nl,zh,ru}.php
- [X] T016 [US1] Draw the cards with `npm run og -- press` and look at English, French, German and Chinese, in source/og/press-*.jpg

## Phase 4: User Story 2, trust Monica from the homepage (P1)

**Goal**: four to six names, the real count, one link. **Independent test**: quickstart 13 and 14.

- [X] T017 [US2] Draw the section (names as text, count rounded down to the ten, link, nothing when the list is empty) in source/_partials/home/press.blade.php, with its copy in lang/en.php
- [X] T018 [US2] Include it between the privacy and pricing sections in the eight source/<locale>/index.blade.php
- [X] T019 [US2] Add the entrance effect, CSS only, under `motion-safe`, in source/_partials/home/press.blade.php and source/_assets/css/theme.css
- [X] T020 [US2] Translate its copy (translate skill) in lang/{fr,de,es,pt,nl,zh,ru}.php

## Phase 5: User Story 3, find the mentions that matter to me (P2)

**Goal**: search and five filters, shareable by address. **Independent test**: quickstart 3, 5, 6, 7, 8 and 9.

- [X] T021 [P] [US3] Write `matches` (every filter and the folded search) and the reading and writing of the address, unknown values ignored, in source/_assets/js/tools/press/query.ts, tested in tests/press/query.test.ts, included by vitest.config.ts
- [X] T022 [US3] Draw the search and filters (`js-only`, live count, clear action, empty state), from design/press-page.blade.php, in source/_partials/press/filters.blade.php
- [X] T023 [US3] Hide rows and empty categories, update the counts and the address, in source/_assets/js/tools/press/controller.ts, imported by one line of source/_assets/js/app.js
- [X] T024 [P] [US3] Write tests/e2e/press.spec.ts for quickstart 2 to 9

## Phase 6: User Story 4, start with the best pieces (P2)

**Goal**: the team's selection at the top of the page. **Independent test**: the order is that of the file; archiving a selected mention stops the build.

- [X] T025 [US4] Draw the cards from design/press-page.blade.php in source/_partials/press/selection.blade.php
- [X] T026 [US4] Propose six mentions for the page and four to six for the homepage, for the owner to confirm, in source/_press/selections.json (after T035)

## Phase 7: User Story 5, write about Monica (P2)

**Goal**: a press kit on the same page. **Independent test**: every file downloads and opens; the contact link opens the support page.

- [X] T027 [US5] Draw the kit (both descriptions, history and founders, files, conditions of use, contact) in source/_partials/press/kit.blade.php, with its copy in lang/en.php for the owner to approve
- [X] T028 [US5] Translate its copy (translate skill) in lang/{fr,de,es,pt,nl,zh,ru}.php

## Phase 8: User Story 6, suggest a publication (P3)

**Goal**: a prefilled public form. **Independent test**: the form opens with its fields and refuses an empty address (only once merged into `main`).

- [X] T029 [P] [US6] Write the form (address required; source, title and language optional) in .github/ISSUE_TEMPLATE/press-mention.yml
- [X] T030 [US6] Draw the invitation in source/_partials/press/contribute.blade.php, its address in `links` in config.php and its copy in the eight lang/ files

## Phase 9: User Story 7, keep the catalogue true (P3)

**Goal**: a written weekly procedure. **Independent test**: following it alone, a mention is added without touching a template.

- [X] T031 [US7] Write the weekly procedure of §11.2, the editorial rules of §7 and how to add, correct and archive an entry, in .claude/skills/press-mentions/SKILL.md
- [X] T032 [P] [US7] Record the catalogue, the country flags, the logos, the globe and the entrance effect in .claude/CLAUDE.md and .claude/rules/imagery.md

## Phase 10: First census batch and launch

- [X] T033 Write the 411 lines (number, address, empty outcome) in specs/020-press-mentions/import.csv
- [X] T034 Map census sections to categories and apply the reading rules of research.md to entries 001 to 050, filling specs/020-press-mentions/import.csv
- [X] T035 Enter those publications, unverified ones as drafts, in source/_press/
- [X] T036 Log the page and the homepage section (site-changes skill), and move `home`, `press` and `changes` in `lastmod`, in changes.php and config.php
- [X] T037 Measure 1,000 generated entries (quickstart, SC-004), not committed, on build_production/
- [X] T038 Run `npm test`, `npm run typecheck`, `npm run build`, `npm run test:e2e` and `npm run seo:report`, then every quickstart step, by hand ones included, on build_production/
- [X] T039 Commit, push and open the pull request, without an AI trailer, asking the owner to confirm T026 and the copy of T027 before the merge

## Phase 11: The rest of the census, one pull request each

- [X] T040 Read, enter and account for entries 051 to 100 in source/_press/ and specs/020-press-mentions/import.csv
- [X] T041 The same for entries 101 to 150 in source/_press/ and specs/020-press-mentions/import.csv
- [X] T042 The same for entries 151 to 200 in source/_press/ and specs/020-press-mentions/import.csv
- [X] T043 The same for entries 201 to 250 in source/_press/ and specs/020-press-mentions/import.csv
- [X] T044 The same for entries 251 to 300 in source/_press/ and specs/020-press-mentions/import.csv
- [X] T045 The same for entries 301 to 350 in source/_press/ and specs/020-press-mentions/import.csv
- [X] T046 The same for entries 351 to 411, reprints becoming secondary links, in source/_press/ and specs/020-press-mentions/import.csv
- [X] T047 Check that import.csv has 411 outcomes (quickstart 15) in specs/020-press-mentions/import.csv

## Dependencies

- T004 to T008 block every story. T003 comes before the merge, not before the code.
- US1 blocks US3, US4, US5 and US6, which add to its page. US2 needs only Phase 2 and the route of T009. US7 needs Phase 2.
- US3, US4, US5 and US6 are independent of each other, but share lang/: run their translations one after the other.
- T033 to T035 can start once Phase 2 is done. T026 needs T035. T036 to T039 close the first pull request.
- T040 to T046 come before the launch, in any order, never two at once: they write the same files.

**Parallel**: T002 with T003; T013 with T014; T021 and T024 with T022; T029 and T032 with anything.

**MVP**: Phases 1 to 3. It is complete to review on a preview, and not launched before Phase 10.

---
description: "Tasks for bringing the footer's links up to date"
---

# Tasks: Bring the footer's links up to date

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md). No test tasks: the build and [quickstart.md](quickstart.md) are the checks. Every edit to the footer is in `source/_partials/site-footer.blade.php`, so story tasks touching it run in sequence.

## Phase 1: Setup

- [X] T001 Confirm the branch is `2026-12-09-footer-links`, cut from an up to date `main`, and that `npm run build` passes before any change

## Phase 2: Foundational

- [X] T002 Nest `$columns` into columns of sections and loop columns then sections in the markup, with today's four columns as four single sections and an identical rendered footer (research R1), in `source/_partials/site-footer.blade.php`
- [X] T003 [P] Add `footer.apiFeature` ("API and MCP overview") after `footer.api` in `lang/en.php` (research R2)
- [X] T004 Translate the key into `lang/{fr,de,es,pt,nl,zh,ru}.php` with the `translate` skill

## Phase 3: User Story 1, features from the footer (P1, MVP)

**Goal**: People, Possessions and Knowledge above Developers. **Independent test**: spec US1 scenarios.

- [X] T005 [US1] Add a Features section (`nav.features`, links from `$page->t('nav.menu')['groups']` titles to `route('people')`, `route('possessions')`, `route('knowledge')`) above Developers in the same column, in `source/_partials/site-footer.blade.php`

## Phase 4: User Story 2, the guides (P2)

**Goal**: Guides between Blog and Handbook. **Independent test**: spec US2 scenario.

- [X] T006 [US2] Add Guides (`nav.resourcesMenu.guides.title`, `route('guides')`) between Blog and Handbook in Company, in `source/_partials/site-footer.blade.php`

## Phase 5: User Story 3, open-source entry points (P2)

**Goal**: Developers reads Docs, MCP, API, API and MCP overview, Self-hosting, Report a bug (research R3). **Independent test**: spec US3 scenario.

- [X] T007 [US3] Add `footer.apiFeature` to `route('api')`, the docs menu's Self-hosting and Report a bug titles (`nav.docsMenu`) to `$page->links['selfHostingGuide']` and `$page->links['issues']`, in that order after API, in `source/_partials/site-footer.blade.php`

## Phase 6: User Story 4, sign in and home (P3)

**Goal**: a sign-in link and a home link. **Independent test**: spec US4 scenarios.

- [X] T008 [US4] Add `nav.signIn` to `route('signIn')` last in Product, in `source/_partials/site-footer.blade.php` (research R3)
- [X] T009 [US4] Wrap the footer's mark and wordmark in a link to `route('home')`, no underline, `alt=""` kept (research R4), in `source/_partials/site-footer.blade.php`

## Phase 7: Polish

- [X] T010 [P] Remove the self-hosting guide from the `#` placeholders in "Known gaps" in `.claude/CLAUDE.md`, since `selfHostingGuide` now points at the docs
- [X] T011 [P] Add one entry with `'pages' => ['all']` at the top of `changes.php` and move `changes` in `lastmod` in `config.php` to 2026-12-09, with the `site-changes` skill
- [X] T012 Run `npm run build` and check the footer in `build_production/` per [quickstart.md](quickstart.md) steps 1, 2 and 4
- [ ] T013 Check the footer per [quickstart.md](quickstart.md) step 3 (themes, 375/768/1440px, keyboard, German and Chinese) with `npm run serve`; report to the owner how the taller Developers column reads at 1440px (plan Risks)

## Dependencies

- T001, then T002. T003 in parallel with T002; T004 after T003.
- T005 to T009 after T002, one at a time (same file); T007 also after T004.
- T010 and T011 any time after T001. T012 after everything else; T013 after T012.

## Parallel example

T003 with T002, then T010 and T011 alongside the story tasks.

## Implementation strategy

MVP is T001, T002 and T005: the Features section alone already answers the main gap. The other stories add one or two links each and ship in the same pull request.

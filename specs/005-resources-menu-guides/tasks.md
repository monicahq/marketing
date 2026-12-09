# Tasks: Resources menu redesigned around the guides

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: none written; the production build and [quickstart.md](quickstart.md) are the checks.

## Phase 1: Setup

- [x] T001 Confirm each guide's `slug` matches its file name in `source/_guides_en/`, which quickstart's count relies on

## Phase 2: Foundational (copy, blocks every story)

- [x] T002 In `lang/en.php`, remove `nav.resourcesMenu.blog` and add `nav.resourcesMenu.comparisons.label` "Compare Monica" (R10)
- [x] T003 [P] Mirror T002 in `lang/fr.php`, `lang/de.php`, `lang/es.php`, `lang/pt.php`, `lang/nl.php`, `lang/zh.php`, `lang/ru.php`, through the `translate` skill

## Phase 3: User Story 1, Blog in the header (P1) 🎯 MVP

- [x] T004 [US1] In `source/_partials/site-header.blade.php`, render a Blog link (`nav.blog`, `route('blog')`, current on `blog` and `post`) right after `@include('_partials.resources-menu')`, and update the `$navItems` comment (R1, R2)
- [x] T005 [US1] In `source/_partials/resources-menu.blade.php`, delete the blog card, `$latestPosts` and `$blogTile`, and drop `blog` and `post` from `$resourcesCurrent` (R2)

**Checkpoint**: build passes; Blog is a header link and gone from the panel.

## Phase 4: User Story 2, Guides by topic (P1)

- [x] T006 [US2] In `source/_partials/resources-menu.blade.php`, replace `$topicGuides` with each topic's guides via `$guides->where('topic', $topic)` (R3)
- [x] T007 [US2] Render the guides column as the design: neutral heading tile, line, hairline, "Explore our guides", a two column grid of topic blocks, "Browse all guides" at the foot (R6, R7)
- [x] T008 [US2] In each topic block, link the name to `route('guides')` + `#<topic>` when it has guides, plain text otherwise, then a `<ul>` of guide links via `guidePath()` (R4, R5)
- [x] T009 [US2] Drop `$guidesTile` and `$topicTones` from the menu, using the neutral glyph colour instead (R7)

**Checkpoint**: every guide appears once per locale under its topic.

## Phase 5: User Story 3, Comparisons (P2)

- [x] T010 [US3] Rebuild the comparisons column on `bg-surface-subtle` with a left hairline: neutral tile, heading as text, line, "Compare Monica" label, rows with `chevron-right`, no "See all" link (R8, R9)

## Phase 6: User Story 4, Menu behaviour (P2)

- [x] T011 [US4] Keep the `<details data-menu data-menu-hover>` shell, the `ease-pop` panel and the 2/3 and 1/3 split wrapping under `lg`, and check German at 375px (spec US4)

## Phase 7: Polish

- [x] T012 [P] Update the resources menu wording in `CLAUDE.md` (hover rule and Known gaps): the menu holds guides and comparisons, the blog is a header link
- [x] T013 [P] Update `.claude/skills/blog-post/SKILL.md` so it no longer checks the Resources menu for new posts
- [x] T014 Add an entry to `changes.php` with the `site-changes` skill
- [x] T015 Run `npm run build` and every check in [quickstart.md](quickstart.md)

## Dependencies

- T002 → T003 → T004..T011 (a missing key fails the build)
- T004 and T005 before T006..T011 (same partial for T005..T011, so in order)
- T012, T013 in parallel with Phases 3 to 6; T014, T015 last

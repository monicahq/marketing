# Tasks: Blog post, Monica is now open to everyone

**Input**: [plan.md](plan.md), [spec.md](spec.md), [data-model.md](data-model.md), [quickstart.md](quickstart.md)
**Tests**: none requested. Validation is `npm run build` plus the checks in quickstart.md.

## Phase 1: Setup

- [x] T001 Cut branch `2026-12-14-open-to-everyone` from an up to date `main` (not from `2026-12-14-register-links`), bringing the `specs/` and `.specify/feature.json` files along

## Phase 2: Foundational

None. Nothing is registered; the collections pick the post up.

## Phase 3: User Story 1 - Readers find and read the announcement (P1) MVP

**Goal**: the post is live and first on every blog index, in eight languages.
**Independent test**: quickstart steps 1 and 2.

- [x] T002 [US1] Write `source/_posts_en/2026-12-14-open-to-everyone.md` with front matter per data-model.md (`Blog post.title`, `slug`, `date`, `author`, `description`) and the owner's text as body, minus its H1. The link goes to `/en/`
- [x] T003 [P] [US1] Translate to `source/_posts_fr/2026-12-14-open-to-everyone.md` (use the `translate` skill), link `/fr/`
- [x] T004 [P] [US1] Translate to `source/_posts_de/2026-12-14-open-to-everyone.md`, link `/de/`
- [x] T005 [P] [US1] Translate to `source/_posts_es/2026-12-14-open-to-everyone.md`, link `/es/`
- [x] T006 [P] [US1] Translate to `source/_posts_pt/2026-12-14-open-to-everyone.md`, link `/pt/`
- [x] T007 [P] [US1] Translate to `source/_posts_nl/2026-12-14-open-to-everyone.md`, link `/nl/`
- [x] T008 [P] [US1] Translate to `source/_posts_zh/2026-12-14-open-to-everyone.md` (你, full-width punctuation, spaces around Latin words), link `/zh/`
- [x] T009 [P] [US1] Translate to `source/_posts_ru/2026-12-14-open-to-everyone.md` (lowercase «вы», «ёлочки», ё, Monica never declined), link `/ru/`
- [x] T010 [US1] Run `npm run build`; confirm it passes and the post is first on each locale's blog index (quickstart step 2)

## Phase 4: User Story 2 - Feeds, sitemap, language model listing (P2)

**Independent test**: quickstart steps 3, 4 and 6.

- [x] T011 [US2] Draw cards with `npm run og -- blog-open-to-everyone` into `source/og/`, look at all eight JPEGs, and shorten a title with `card: {title: ...}` in that locale's front matter if one is refused or overflows
- [x] T012 [US2] Re-run `npm run build` and `npm run seo:report`; confirm eight `.md` copies in `build_production/`, the post first in every feed, and its entries in `sitemap.xml` and `llms.txt`

## Phase 5: User Story 3 - Change log (P3)

- [x] T013 [US3] Add an entry to `changes.php` (`site-changes` skill) with the real UTC time, summary `Published the post announcing that Monica is open to everyone.` and `'pages' => ['blog']`, at the top of the list

## Phase 6: Polish

- [x] T014 Final `npm run build`, view the post in the English and one other language in light and dark mode, and confirm quickstart steps 1 to 6
- [ ] T015 Commit with conventional messages (`feat(blog): ...`, no AI attribution), push the branch and open a pull request without mentioning Claude

## Dependencies

T001 first. T002 before T003 to T009 (they translate from it). T010 after T009. T011 after T010. T012 after T011. T013 any time after T002. T014 and T015 last.

## Parallel example

T003 to T009 are seven independent files and can be written together.

## Strategy

MVP is Phase 3, the post itself. Cards, feeds checks and the change log follow in one pull request.

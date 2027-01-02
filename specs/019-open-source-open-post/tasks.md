# Tasks: Blog post, Open source should be more open in the age of AI

**Input**: [plan.md](plan.md), [spec.md](spec.md), [quickstart.md](quickstart.md). No tests requested beyond the build's own checks.

## Phase 1: Setup

- [X] T001 Cut the branch `2027-01-01-open-source-more-open` off an up to date `main`

## Phase 2: Foundational

None. The text is supplied and final, and no helper, template or dependency changes.

## Phase 3: User Story 1, a reader reads the article in their language (P1) MVP

**Goal**: the post exists in all eight languages. **Independent test**: quickstart steps 1, 2, 4, 5, 6 and 8.

- [X] T002 [US1] Write the English post: front matter `title`, `slug: open-source-should-be-more-open`, `date: 2027-01-01`, `author: 'Regis Freyd'`, `description`; the supplied text in order, the six projects as a linked list, the links of the plan's table, in source/_posts_en/2027-01-01-open-source-should-be-more-open.md
- [X] T003 [P] [US1] Translate the post (translate skill) into French, German, Spanish, Portuguese, Dutch, Chinese and Russian, slug, date and author unchanged, links kept, "Monica" linking to `/<locale>/`, in source/_posts_{fr,de,es,pt,nl,zh,ru}/2027-01-01-open-source-should-be-more-open.md
- [X] T004 [US1] Draw the cards with `npm run og -- blog-open-source-should-be-more-open`, add `card.title` where the title does not fit, and look at English, French, German and Russian, in source/og/blog-open-source-should-be-more-open-*.jpg

## Phase 4: User Story 2, feeds and crawlers (P2)

**Goal**: the post is in the feeds, sitemap, `/llms.txt` and Markdown copies. **Independent test**: quickstart step 3.

- [X] T005 [US2] Check the post is the first item of each `blog/feed.xml`, has its `.md` copy, and appears in sitemap and `/llms.txt`, in build_production/

## Phase 5: User Story 3, the change log (P3)

**Independent test**: quickstart step 7.

- [X] T006 [US3] Add one entry (site-changes skill), time in UTC, `'pages' => ['blog']`, and move `changes` in `lastmod` to 2027-01-01, in changes.php and config.php

## Phase 6: Polish

- [X] T007 Run `npm run build` and `npm run seo:report`, then quickstart steps 1 to 8, in build_production/
- [X] T008 Commit and open the pull request with a Conventional Commits title, without an AI trailer

## Dependencies

- T002 before T003. T003 before T004. T004 and T006 before T007. T007 before T008.
- US2 and US3 depend on US1 having built.

## Parallel examples

- T003 translates the seven languages in parallel; T006 can be written while T003 runs.

## Strategy

MVP is US1 (the eight posts with cards). US2 and US3 are checks and one log line; T007 is the gate.

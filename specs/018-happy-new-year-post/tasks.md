# Tasks: Blog post, Happy New Year from the Monica team

**Input**: [plan.md](plan.md), [spec.md](spec.md), [quickstart.md](quickstart.md). No tests requested beyond the build's own checks.

## Phase 1: Setup

- [X] T001 Cut the branch `2026-12-30-happy-new-year` off an up to date `main`

## Phase 2: Foundational

None. The text is supplied and final, and no helper, template or dependency changes.

## Phase 3: User Story 1, a reader reads the message in their language (P1) MVP

**Goal**: the post exists in all eight languages. **Independent test**: quickstart steps 1, 2, 4, 5 and 7.

- [X] T002 [US1] Write the English post: front matter `title`, `slug: happy-new-year`, `date: 2026-12-30`, `author: 'Regis Freyd'`, `description`; the supplied paragraphs in order, no `!`, signed "Alexis and Régis", in source/_posts_en/2026-12-30-happy-new-year.md
- [X] T003 [P] [US1] Translate the post (translate skill) into French, German, Spanish, Portuguese, Dutch, Chinese and Russian, slug, date and author unchanged, in source/_posts_{fr,de,es,pt,nl,zh,ru}/2026-12-30-happy-new-year.md
- [X] T004 [US1] Draw the cards with `npm run og -- blog-happy-new-year`, add `card.description` where a description does not fit (French), and look at English, French, German and Chinese, in source/og/blog-happy-new-year-*.jpg

## Phase 4: User Story 2, feeds and crawlers (P2)

**Goal**: the post is in the feeds, sitemap, `/llms.txt` and Markdown copies. **Independent test**: quickstart step 3.

- [X] T005 [US2] Check the post is the first item of each `blog/feed.xml`, has its `.md` copy, and appears in sitemap and `/llms.txt`, in build_production/

## Phase 5: User Story 3, the change log (P3)

**Independent test**: quickstart step 6.

- [X] T006 [US3] Add one entry (site-changes skill), time in UTC, `'pages' => ['blog']`, and move `changes` in `lastmod` to 2026-12-30, in changes.php and config.php

## Phase 6: Polish

- [X] T007 Run `npm run build` and `npm run seo:report`, then quickstart steps 1 to 7, in build_production/
- [X] T008 Commit, push and open the pull request with a title that follows Conventional Commits, without an AI trailer
- [ ] T009 Merge the pull request once CI is green

## Dependencies

- T002 before T003. T003 before T004. T004 and T006 before T007. T007 before T008, T008 before T009.
- US2 and US3 depend on US1 having built.

## Parallel examples

- T003 translates the seven languages in parallel; T006 can be written while T003 runs.

## Strategy

MVP is US1 (the eight posts with cards). US2 and US3 are checks and one log line; T007 is the gate.

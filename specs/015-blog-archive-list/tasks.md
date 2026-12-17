# Tasks: Blog archive list

**Input**: [spec.md](spec.md), [plan.md](plan.md), [quickstart.md](quickstart.md). No tests were requested; the build checks and the quickstart validate.

Format: `- [ ] ID [P] [Story] Description with file path`. `[P]` means a different file with no dependency on an unfinished task.

## Phase 1: Setup

- [X] T001 Create the branch `2026-12-17-blog-archive-list` from an up to date `main`

## Phase 2: Foundational (blocks every story)

- [X] T002 Add `blogArchive($posts)` to `config.php`: groups of `key`, `label` or `older`, `posts`, for the build month and the five before it, newest first, empty months left out
- [X] T003 [P] Add `blog.months`, `blog.monthsShort`, `blog.monthHeading`, `blog.shortDate` and `blog.shortDateYear` to `lang/en.php`
- [X] T004 Translate the five keys into `lang/fr.php`, `de.php`, `es.php`, `pt.php`, `nl.php`, `zh.php` and `ru.php` with the `translate` skill (Chinese `2026年12月`, Russian nominative headings)

## Phase 3: User Story 1, see every post at a glance (P1) MVP

**Goal**: one page per language listing every post, newest first, no pagination.
**Independent test**: row count on `/en/blog/` equals the number of files in `source/_posts_en/`.

- [X] T005 [US1] Remove the `pagination` block from the eight `source/<locale>/blog.blade.php` (including `source/fr/blog.blade.php`)
- [X] T006 [US1] Rewrite `source/_partials/blog/index.blade.php`: keep heading, lede, garden picture and RSS button, read `${'posts_' . $page->lang()}`, drop the paginator, "showing" line and page notice
- [X] T007 [US1] Create `source/_partials/blog/archive-group.blade.php`: a `<section>` with an `h2` and a `<ul>`, one `<li data-archive-row>` per post holding a single link to `postPath()`
- [X] T008 [US1] Delete `source/_partials/blog/post-card.blade.php` and `latest-posts.blade.php` if nothing else includes them (grep first), and move `try-monica` and `open-source` below the list in `index.blade.php`
- [X] T009 [US1] Remove `$number`, `pagination` and the paginated title from `source/_partials/seo.blade.php`, `source/_partials/breadcrumb.blade.php` and the `blogPath`, `markdownPath`, `canonicalPath`, `breadcrumbTrail`, `ogImage` and `alternates` helpers in `config.php`
- [X] T010 [US1] Remove `perPage`, `prefix` and `postsPerPage` from `config.php`, and the loop over numbered pages in `source/sitemap.blade.xml` (one blog entry, `lastmod` the newest post)
- [X] T011 [US1] Remove `scripts/seo/check.php`'s numbered page pattern and add its check that each locale's index has as many `data-archive-row` as the collection has posts

## Phase 4: User Story 2, orient by month (P1)

**Goal**: month headings for the last six months, then one "Older posts" group.
**Independent test**: read the `h2` order on `/en/blog/`; an empty month has none, and "Older posts" is absent when no post is old.

- [X] T012 [US2] Loop `blogArchive()` in `source/_partials/blog/index.blade.php` and include `archive-group` once per group
- [X] T013 [US2] In `archive-group.blade.php`, title a month with `blog.monthHeading` from `blog.months` and the older group with `blog.olderPosts`; style the `h2` as 11 to 12px metadata with the `uppercase` utility

## Phase 5: User Story 3, read the row (P2)

**Goal**: short date, full title, reading time at the right, in the page's language.
**Independent test**: a long title wraps on a 375px screen, nothing scrolls sideways, German, Russian and Chinese fit.

- [X] T014 [US3] In `archive-group.blade.php`, draw each row as a grid of date (`blog.shortDate`, `blog.shortDateYear` in the older group, `<time datetime>`), title (`min-w-0`, wraps) and `blog.readingTime` right aligned
- [X] T015 [US3] Style rows with tokens only: `border-border-subtle` between rows, hover changes title colour and row background, visible focus; reading time under the title below 640px

## Phase 6: User Story 4, old pagination links keep working (P2)

**Goal**: every old numbered URL lands on its language's blog index.
**Independent test**: `grep 'blog/page' build_production/_redirects` shows eight rules.

- [X] T016 [US4] In `bootstrap.php`'s `_redirects` listener, write `/<locale>/blog/page/* /<locale>/blog/ 301` per locale, built from `routes['blog']`
- [X] T017 [US4] In `source/_partials/seo.blade.php`, give the blog's `CollectionPage` an `ItemList` of every post (FR-010)

## Phase 7: Polish

- [X] T018 [P] Remove `blog.showing`, `pageOf`, `newerPosts`, `meta.paginated`, `meta.paginatedDescription` and `meta.breadcrumb.page` from all eight `lang/` files, after confirming nothing reads them
- [X] T019 Run `npm run build`, fix every failure, then walk through [quickstart.md](quickstart.md) in a browser at phone width, in dark mode and by keyboard
- [X] T020 Run `npm run og -- blog` only if the blog card copy changed (it should not), then `npm run seo:report`
- [X] T021 Add one UTC entry to `changes.php` with the `site-changes` skill, and set the blog index's `lastmod` if the map needs it
- [ ] T022 Commit with a conventional message, no AI attribution, and open the pull request

## Dependencies

- T001, then T002 and T003, then T004. T003 and T004 can proceed while T002 is written.
- US1 needs T002 and T003. T005 to T008 come before T009 to T011.
- US2 and US3 both edit `archive-group.blade.php` and `index.blade.php`, so run them after US1, US2 first.
- US4 depends only on T005 and can run beside US2 and US3.
- Polish comes last. T018 needs T006 done.

## Implementation strategy

MVP is Phase 3: a flat full list proves the page and the removal of pagination, and the build check guards it. Then add the month groups, then the row layout, then the redirects, which must ship in the same pull request as T005 because the numbered pages vanish with it.

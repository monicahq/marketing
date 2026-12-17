# Tasks: Blog post, our CI hit Docker Hub's pull limit

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [quickstart.md](quickstart.md). No tests requested beyond the build's own checks.

## Phase 1: Setup

- [X] T001 Add `scrivo/highlight.php` with `composer require scrivo/highlight.php`, and check it loads on PHP 8.5 without deprecation notices, in composer.json and composer.lock

## Phase 2: Foundational (the facts)

- [X] T002 [P] Collect a failing job's log excerpt showing the `429` from monicahq/monica runs (`gh run list --workflow tests.yml --status failure`, `gh run view --log-failed`) before 2026-12-16 21:41 UTC, into specs/016-docker-hub-mirror-post/research.md R4 (quote, run URL), or note "none found"
- [X] T003 [P] Read docs.docker.com "Docker Hub usage and limits", Google Cloud "Pull cached Docker Hub images" and any source on hosted runner exemptions; record each confirmed fact with its URL in specs/016-docker-hub-mirror-post/research.md R4, dropping what has no source

## Phase 3: User Story 1, a developer reads how we fixed the CI (P1) MVP

**Goal**: the post exists in English with every claim sourced. **Independent test**: read /en/blog/docker-hub-rate-limit/ against the PR and R4.

- [X] T004 [US1] Write the English post following the plan's outline, front matter `title`, `slug: docker-hub-rate-limit`, `date: 2026-12-18`, `author: 'Alexis Saettler'`, `description`, with fenced `diff`, `yaml` and `bash` blocks and a link to https://github.com/monicahq/monica/pull/8305, in source/_posts_en/2026-12-18-docker-hub-rate-limit.md
- [X] T005 [US1] Check every sentence of the English post against the PR diff and R4, and that it never suggests the hosted or self hosted product was affected, in source/_posts_en/2026-12-18-docker-hub-rate-limit.md
- [X] T006 [P] [US1] Translate the post (translate skill) into French, German, Spanish, Portuguese, Dutch, Chinese and Russian, with code, tags, commands and image names unchanged, in source/_posts_{fr,de,es,pt,nl,zh,ru}/2026-12-18-docker-hub-rate-limit.md

## Phase 4: User Story 2, the code is easy to read (P2)

**Goal**: post code blocks are highlighted from tokens. **Independent test**: quickstart steps 3 and 4.

- [X] T007 [US2] Add the `$highlightCode` closure (research R2: decode, highlight in explicit mode, add `hljs`, leave unknown or missing languages untouched) and apply it in `$postSettings['bodyHtml']` for every post, feature or not, in config.php
- [X] T008 [P] [US2] Style `.mn-prose .hljs-*` per research R3 with `var()` on tokens, diff addition and deletion lines on their tints, and rewrite the comment that ruled highlighting out, in source/_assets/css/prose.css
- [X] T009 [US2] Measure contrast of every R3 colour against the code block background in light and dark mode (token values from source/_assets/css/design-system/tokens/colors.css) and replace any below 4.5:1 with `--ink-soft`, in source/_assets/css/prose.css
- [X] T010 [US2] Check the older posts with code (laradb and the others listing `php`, `json`, `bash`, `markdown`) still render, and `text` and `csv` blocks are unchanged, in build_production/en/blog/

## Phase 5: User Story 3, feeds, crawlers and the change log (P3)

**Independent test**: blog-post skill step 6 and quickstart step 5.

- [X] T011 [US3] Draw the cards with `npm run og -- blog-docker-hub-rate-limit`, shorten a title for the card with `card:` where it does not fit, and look at all eight, in source/og/blog-docker-hub-rate-limit-*.jpg
- [X] T012 [P] [US3] Add one entry (site-changes skill) for the post and for highlighting in posts, time in UTC, `'pages' => ['blog']`, in changes.php

## Phase 6: Polish

- [X] T013 [P] Add one line under "The blog" saying post code blocks are highlighted at build time by `scrivo/highlight.php` through `$highlightCode`, coloured in prose.css, in .claude/CLAUDE.md
- [X] T014 Run `npm run build`, the blog-post skill's index order loop (post first in all eight locales) and quickstart steps 3 to 5, in build_production/

## Dependencies

- T001 before T007. T002 and T003 before T004. T004 then T005 then T006.
- T007 before T009 and T010; T008 before T009.
- T006 before T011. T011, T012, T013 before T014.
- US2 is independent of US1 except T010, which reads any post with code.

## Parallel examples

- T002 with T003; T001 alongside both.
- Once T005 is done: T006 alongside T007 and T008.
- T012 with T013 at the end.

## Strategy

MVP is US1 (the post, plain blocks). US2 makes its code read well and lifts every older post with it. US3 closes the release; T014 is the gate.

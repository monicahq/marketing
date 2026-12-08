---
description: "Tasks for the Keep in touch feature post"
---

# Tasks: Blog post announcing Keep in touch

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md). Follow `.claude/skills/feature-post/SKILL.md` throughout. No test tasks: the build and [quickstart.md](quickstart.md) are the checks.

## Phase 1: Setup

- [X] T001 Ask the owner for the go ahead to fast forward `~/code/monica` to `origin/main` and run its migrations (research R1); if refused, use the help centre images in `~/code/monica/public/images/docs/en/life-events.keep-in-touch/`
- [X] T002 Update `~/code/monica` to `origin/main`, run `php artisan migrate`, back up `.env` to the scratchpad, add `MONICA_SCREENSHOT_LINK_ENABLED=true` and `DEBUGBAR_ENABLED=false`, run `php artisan config:clear`
- [X] T003 Through the Monica MCP tools or the interface of the local demo vault, give Phoebe Buffay (overdue), Joey Tribbiani and Chandler Bing a rhythm and snooze Ross Geller, so every state in research R5 can be captured

## Phase 2: Foundational

- [X] T004 Create `source/_posts_en/2026-12-08-keep-in-touch.md` with the front matter of research R3 (title, description, icon `calendar-repeat`, pullRequest 8162, docs, screenshot placeholder) and the R5 headings

## Phase 3: User Story 1, what Keep in touch is for and why (P1, MVP)

**Goal**: the opening says what was missing and what Monica now does. **Independent test**: spec US1 acceptance scenarios on the text above the first heading.

- [X] T005 [US1] Write the situation before and the why (R5 items 1 and 2) with Phoebe, in `source/_posts_en/2026-12-08-keep-in-touch.md`
- [X] T006 [P] [US1] Capture the main screenshot (Phoebe's Keep in touch band, reading It's been a while) with `iris --scale 2`, convert with `magick -quality 82` to `source/assets/images/blog/2026-12-08-keep-in-touch-preview.webp`, and set `screenshot.src`, `alt`, `caption` in the front matter

## Phase 4: User Story 2, tutorial to turn it on (P1)

**Goal**: a reader turns Keep in touch on by following the steps. **Independent test**: spec US2 scenarios; SC-002.

- [X] T007 [P] [US2] Capture the step screenshots (vault dashboard, Phoebe's page with the Keep in touch button, the dialog on How often?) to `source/assets/images/blog/2026-12-08-keep-in-touch-{dashboard,contact,dialog}.webp`
- [X] T008 [US2] Write `## How to keep in touch with someone` as numbered steps starting on the vault dashboard, each image indented in its step with alt text and a caption, in `source/_posts_en/2026-12-08-keep-in-touch.md`

## Phase 5: User Story 3, the rest of the feature (P2)

**Goal**: snooze, the dashboard view, the email, turning it off. **Independent test**: spec US3 scenarios.

- [X] T009 [P] [US3] Capture the snooze menu, the dashboard Keep in touch view on Needs attention, and Settings › Keep in touch to `source/assets/images/blog/2026-12-08-keep-in-touch-{snooze,view,email}.webp`
- [X] T010 [US3] Write the snooze, dashboard view, email and turn off sections, plus one line on the API and MCP (R5 items 4 to 7), in `source/_posts_en/2026-12-08-keep-in-touch.md`
- [X] T011 [US3] Restore the original `.env` in `~/code/monica` and run `php artisan config:clear`

## Phase 6: Polish and cross-cutting

- [X] T012 Reread the English post against the help centre guide for labels, and for dashes, emoji and exclamation marks, in `source/_posts_en/2026-12-08-keep-in-touch.md`
- [X] T013 [P] Translate the post into fr, es, pt, nl with the `translate` skill (one background agent), bold labels from research R2, in `source/_posts_{fr,es,pt,nl}/2026-12-08-keep-in-touch.md`
- [X] T014 [P] Translate the post into de, zh, ru with the `translate` skill (a second background agent), bold labels from research R2, in `source/_posts_{de,zh,ru}/2026-12-08-keep-in-touch.md`
- [X] T015 Draw the cards with `npm run og -- blog-keep-in-touch`, look at all eight in `source/og/blog-keep-in-touch-*.jpg`, add `card: {title: …}` where a title does not fit
- [X] T016 Add the entry to `changes.php` and move `changes` in `lastmod` in `config.php`, with the `site-changes` skill
- [X] T017 Run `npm run build` and every step of [quickstart.md](quickstart.md)
- [X] T018 Commit as `feat(blog): announce keep in touch`, with no AI attribution

## Dependencies

- T001 → T002 → T003 → all captures (T006, T007, T009) → T011.
- T004 → T005 → T008 → T010 (one English file, written in order).
- T012 needs T005 to T010. T013 and T014 need T012. T015 needs T013 and T014. T017 needs T015 and T016.
- Parallel: the three capture tasks with the writing tasks; T013 with T014; T016 at any time.

## Implementation strategy

MVP is US1 plus the main screenshot (T001 to T006), checked in English with `npm run build`. Then US2, US3, and only then the translations, so every locale is written from the finished English text.

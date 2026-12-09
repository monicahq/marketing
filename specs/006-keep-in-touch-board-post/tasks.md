---
description: "Tasks for the Keep in touch board feature post"
---

# Tasks: Blog post announcing the Keep in touch board

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md). Follow `.claude/skills/feature-post/SKILL.md` throughout. No test tasks: the build and [quickstart.md](quickstart.md) are the checks.

## Phase 1: Setup

- [X] T001 Back up `~/code/monica/.env` to the scratchpad, add `MONICA_SCREENSHOT_LINK_ENABLED=true` and `DEBUGBAR_ENABLED=false`, run `php artisan config:clear`; touch nothing else in that checkout (research R1)
- [X] T002 Open the board of the demo vault (`/vaults/1/keep-in-touch`) through a screenshot link; if fewer than three rhythm columns hold someone, or nobody is in Not decided yet, set rhythms through the Monica MCP tools or the local interface, and note which

## Phase 2: Foundational

- [X] T003 Create `source/_posts_en/2026-12-09-keep-in-touch-board.md` with the front matter of research R3 (icon `grip`, pullRequest 8171, docs, `related: [keep-in-touch]`, screenshot placeholder) and the R5 headings

## Phase 3: User Story 1, what the board adds (P1, MVP)

**Goal**: the opening says what was missing and what the board does, and links to the first post. **Independent test**: spec US1 scenarios on the text above the first heading.

- [X] T004 [US1] Write the situation before and what changes (R5 items 1 and 2), with the link to `/en/blog/keep-in-touch/`, in `source/_posts_en/2026-12-09-keep-in-touch-board.md`
- [X] T005 [P] [US1] Capture the main screenshot (the whole board, Not decided yet first, several rhythm columns filled) with `iris --scale 2`, convert with `magick -quality 82` to `source/assets/images/blog/2026-12-09-keep-in-touch-board-preview.webp`, and set `screenshot.src`, `alt`, `caption`

## Phase 4: User Story 2, tutorial on the board (P1)

**Goal**: a reader gives a person a rhythm from the board. **Independent test**: spec US2 scenarios; SC-002.

- [X] T006 [P] [US2] Capture the vault sidebar with Keep in touch above People, the Move to menu open on Monica Geller's card, and the board after the move with the confirmation line and Undo, to `source/assets/images/blog/2026-12-09-keep-in-touch-board-{sidebar,move,moved}.webp`
- [X] T007 [US2] Write `## How to sort everybody by rhythm` (R5 item 3) as numbered steps from the vault dashboard, dragging and the Move to menu in one step, each image indented in its step with alt text and caption, in `source/_posts_en/2026-12-09-keep-in-touch-board.md`

## Phase 5: User Story 3, the rules of the board (P2)

**Goal**: what each column and each move does. **Independent test**: spec US3 scenarios against the guide's "Sort everybody by rhythm".

- [X] T008 [US3] Write `## What a move does` and the API and MCP line (R5 items 4 and 5) in `source/_posts_en/2026-12-09-keep-in-touch-board.md`
- [X] T009 [US3] Restore the original `~/code/monica/.env` and run `php artisan config:clear`

## Phase 6: User Story 4, link the two posts (P2)

**Goal**: each post reaches the other in one click, in every locale. **Independent test**: quickstart steps 3, 4 and 10.

- [X] T010 [P] [US4] Add `related: [keep-in-touch-board]` to the front matter of `source/_posts_{en,fr,de,es,pt,nl,zh,ru}/2026-12-08-keep-in-touch.md`, changing nothing else (no `updated`)

## Phase 7: Polish and cross-cutting

- [X] T011 Reread the English post against the help centre guide for labels (Move to, never Move alone), and for dashes, emoji and exclamation marks
- [X] T012 [P] Translate the post into fr, es, pt, nl with the `translate` skill (one background agent), bold labels from the app's `lang/*.json` (research R2), the opening link pointing at the same locale, in `source/_posts_{fr,es,pt,nl}/2026-12-09-keep-in-touch-board.md`
- [X] T013 [P] Translate the post into de, zh, ru the same way (a second background agent), in `source/_posts_{de,zh,ru}/2026-12-09-keep-in-touch-board.md`
- [X] T014 Draw the cards with `npm run og -- blog-keep-in-touch-board`, look at all eight in `source/og/blog-keep-in-touch-board-*.jpg`, add `card: {title: …}` where a title does not fit
- [X] T015 Add the entry to `changes.php` and move `changes` in `lastmod` in `config.php`, with the `site-changes` skill; check the post tops the index with the `blog-post` skill
- [X] T016 Run `npm run build` and every step of [quickstart.md](quickstart.md)
- [X] T017 Commit as `feat(blog): announce the keep in touch board`, with no AI attribution

## Dependencies

- T001 → T002 → all captures (T005, T006) → T009.
- T003 → T004 → T007 → T008 (one English file, written in order).
- T011 needs T004 to T008. T012 and T013 need T011. T014 needs T012 and T013. T016 needs T010, T014 and T015.
- Parallel: captures with writing; T010 at any time; T012 with T013; T015 at any time.

## Implementation strategy

MVP is US1 plus the main screenshot (T001 to T005), checked in English with `npm run build`. Then US2, US3 and US4, and only then the translations, so every locale is written from the finished English text.

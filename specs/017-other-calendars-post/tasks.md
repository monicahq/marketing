# Tasks: Feature post, dates in another calendar

## Phase 1: Assets
- [x] T001 Crop and convert the 3 PR screenshots to `source/assets/images/blog/2026-12-17-birthdays-in-other-calendars-{preview,header,rtl}.webp`

## Phase 2: English post (US1, US2)
- [x] T002 Write `source/_posts_en/2026-12-17-birthdays-in-other-calendars.md` per the plan outline
- [x] T003 Add `birthdays-in-other-calendars` to `related` of the smart lists post in every locale

## Phase 3: Translations (US1)
- [x] T004 [P] Translate to fr, de, es, pt (subagent)
- [x] T005 [P] Translate to nl, zh, ru (subagent)

## Phase 4: Reach and log (US3)
- [x] T006 `npm run og -- blog-birthdays-in-other-calendars`, look at the 8 cards
- [x] T007 Entry in `changes.php`, `lastmod.changes` in `config.php`
- [x] T008 `npm run build`, post first on every index, review a translation sample

## Phase 5: Ship
- [x] T009 Commit `feat(blog): announce dates in other calendars`, push, open the PR

Dependencies: T001 → T002 → T003, T004, T005 → T006 → T007 → T008 → T009

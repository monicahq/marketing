# Tasks: second guide

All paths from the repository root. [P] = can run alongside the previous task.

## Phase 1: Setup

- [x] T001 Tie breaker in `$guideSettings` sort, `config.php` (R1)
- [x] T002 Screenshots in `source/assets/images/guides/how-to-remember-birthdays-and-anniversaries/` (R3)

## Phase 2: US1 and US2, the English guide (P1)

- [x] T003 `source/_guides_en/how-to-remember-birthdays-and-anniversaries.md` from the draft: front matter per data-model, comments and H1 dropped, section 7 per research R2 with the three screenshots, links to the personal CRM page and the first guide
- [x] T004 `npm run build`, open the English page

## Phase 3: US1, translations (P1)

- [x] T005 [P] fr, de, es, pt, nl, zh, ru files in `source/_guides_<locale>/`, same slug, date, images; links to each locale's personal CRM slug and guides prefix; app labels as the first guide translated them

## Phase 4: US3, discovery and polish (P2)

- [x] T006 `npm run og -- guide-how-to-remember-birthdays-and-anniversaries`, look at the cards
- [x] T007 `changes.php` entry and `changes` in `lastmod`
- [x] T008 `npm run build` and every check in quickstart.md

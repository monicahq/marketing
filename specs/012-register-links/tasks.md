# Tasks: Send sign up buttons to the registration form

**Input**: `specs/012-register-links/` (spec.md, plan.md, research.md, data-model.md, quickstart.md)

**Tests**: none requested. Verification is the production build and the greps in quickstart.md.

## Phase 1: Setup

- [x] T001 Create branch `2026-12-14-register-links` from an up-to-date `main`

## Phase 2: Foundational

None: every button already reads one shared link.

## Phase 3: User Story 1, a reader reaches the registration form (P1)

**Goal**: every sign up and get started button opens `https://my.monicahq.com/register`, and the comparison pages no longer say signup leads to a waitlist.

**Independent test**: quickstart.md steps 1 to 4.

- [x] T002 [US1] Change `links.getStarted` (data-model.md, `links.getStarted`) to `https://my.monicahq.com/register` in config.php
- [x] T003 [P] [US1] Remove the waitlist sentence (research.md table, with its leading space) from the three comparison price rows (data-model.md, comparison price rows) in lang/en.php
- [x] T004 [P] [US1] Same as T003 in lang/fr.php
- [x] T005 [P] [US1] Same as T003 in lang/de.php
- [x] T006 [P] [US1] Same as T003 in lang/es.php
- [x] T007 [P] [US1] Same as T003 in lang/pt.php
- [x] T008 [P] [US1] Same as T003 in lang/nl.php
- [x] T009 [P] [US1] Same as T003 in lang/zh.php (no leading space)
- [x] T010 [P] [US1] Same as T003 in lang/ru.php
- [x] T011 [US1] Move `lastmod` for `compareDex`, `compareFolk` and `compareMesh` to 2026-12-14 in config.php

## Phase 4: User Story 2, the change is recorded (P2)

**Goal**: `/changes` lists the change.

**Independent test**: quickstart.md step 5.

- [x] T012 [US2] Add one entry at the top of changes.php, `at` from `date -u '+%Y-%m-%d %H:%M'`, pages `all`, `compareDex`, `compareFolk`, `compareMesh`
- [x] T013 [US2] Move `lastmod` for `changes` to 2026-12-14 in config.php

## Phase 5: Polish

- [x] T014 Run `npm run build` and the quickstart.md greps against build_production/
- [x] T015 Commit with a conventional commit message, no AI attribution

## Dependencies

T001 first. T002 to T011 are independent of each other except T011 and T002 sharing config.php (do them in sequence). US2 does not depend on US1's code, but its summary describes it, so write it last. T014 after everything; T015 after T014.

## Parallel example (US1)

T003 to T010 touch eight different files and can run together.

## Implementation strategy

MVP is T002 alone: it fixes every button. The rest keeps the comparison pages accurate and the change log complete, and all of it ships in one pull request.

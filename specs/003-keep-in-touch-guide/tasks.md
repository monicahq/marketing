# Tasks: First guide, "How to keep in touch with friends as an adult"

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md) (R1 to R15), [data-model.md](data-model.md), [quickstart.md](quickstart.md). No test tasks: the build's checks and the quickstart are the tests.

## Phase 1: Setup

- [X] T001 Read the draft `/home/djaiss/Downloads/how-to-keep-in-touch-with-friends.md` in full and copy it to the scratchpad as the working source; never edit the original
- [X] T002 [P] Fetch `~/code/monica` (`git -C ~/code/monica fetch`) and note the `origin/main` commit to name in the pull request (R14)

## Phase 2: Foundational (guides plumbing, blocks every story)

- [X] T003 Add the `guides` route with the prefixes of R3, add it to `pageless`, and add `guideTopics` with the keys of data-model.md `GuideTopic` in config.php
- [X] T004 Add `$guideSettings` (extends `_layouts.guide`, `page` `guide`, `sort` `-date`, `output_markdown` without contents, `wordCount`, `readingMinutes`, `markdown`, `lastmodDate` from data-model.md `Guide.updated` falling back to `Guide.date`) and one `guides_<locale>` collection per `$locales` written under `guidePath()` in config.php (R1)
- [X] T005 Add `bodyHtml()` to `$guideSettings` reusing `$imageAttributes` and `$screenshotFigures` and giving every `h2` an id, plus a `contents()` helper returning those ids and titles, in config.php (R6, R7)
- [X] T006 Validate data-model.md `Guide.title`, `Guide.slug`, `Guide.description`, `Guide.topic`, `Guide.author`, `Guide.date` in `$guideSettings`, failing the build on a missing field or an unknown topic, in config.php
- [X] T007 Add `guidePath($slug, $locale)` and teach `canonicalPath()`, `markdownPath()`, `breadcrumbTrail()` (Home, then the guide, R4), `ogImage()` (`guide-<slug>-<locale>.jpg`, card from front matter and data-model.md `Guide.card`, R15) and the hreflang locale lookup (from the `guides` route) about `page === 'guide'` in config.php
- [X] T008 Create a stub `source/_guides_en/how-to-keep-in-touch-with-friends.md` and its seven siblings in `source/_guides_<locale>/` with final front matter (data-model.md `Guide.*`, author the owner, date the planned merge day) and a one-line body, so the build can run
- [X] T009 Add `guide.*` UI strings (contents label, reading time, published and updated labels, `tryMonica` title, body, button, `card.eyebrow`) and `meta.guide.title` to lang/en.php
- [X] T010 [P] Add the same keys, translated, to lang/fr.php, lang/de.php, lang/es.php, lang/pt.php, lang/nl.php, lang/zh.php, lang/ru.php (`translate` skill; Russian counts phrased as label and number)

## Phase 3: User Story 1, read the guide (P1), MVP

**Goal**: the full guide readable in eight locales. **Independent test**: quickstart rows 1 to 3 and the reading checks.

- [X] T011 [US1] Create source/_layouts/guide.blade.php: headline, description, byline via `_partials/blog/byline`, reading time, contents, `bodyHtml()` in `.mn-prose`, then `_partials/blog/try-monica` with `guide.tryMonica.*` (R10, R11)
- [X] T012 [P] [US1] Create source/_partials/guide/contents.blade.php: native `<details>` on narrow screens, sticky list beside the body on wide ones, from `contents()` (R7)
- [X] T013 [P] [US1] Add a `.mn-prose table` rule (hairline borders, caption weight header, horizontal scroll on a phone, focusable for keyboard scroll) to source/_assets/css/prose.css (R8)
- [X] T014 [US1] Update source/_partials/seo.blade.php so `guide` is an article: title from `meta.guide.title`, `og:type` article, an `Article` JSON-LD node at `<canonical>#article` with author and dates
- [X] T015 [US1] Write the English body of source/_guides_en/how-to-keep-in-touch-with-friends.md from the draft: every section in order, no HTML comment, tips and sample messages as blockquotes, section 6 as a table, mistakes as bold lead ins, checklist as a list, FAQ as `##` plus `###` (R5, R8, R9); section 7 left as drafted until US2
- [X] T016 [US1] Link "personal CRM" in section 6 to the personal CRM page with a root relative URL (`/en/personal-crm/`), and leave the related guides unlinked, in source/_guides_en/how-to-keep-in-touch-with-friends.md
- [X] T017 [P] [US1] Translate the body into source/_guides_fr/, _guides_de/, _guides_es/, _guides_pt/, _guides_nl/, _guides_zh/, _guides_ru/ `how-to-keep-in-touch-with-friends.md` (`translate` skill), each personal CRM link pointing at that locale's slug
- [X] T018 [US1] Run `npm run build` and quickstart rows 1 to 3 (eight pages, eight Markdown copies, no comment marker); fix what fails

## Phase 4: User Story 2, follow section 7 in Monica (P1)

**Goal**: a verified walkthrough with real screenshots. **Independent test**: quickstart's last row.

- [X] T019 [US2] In ~/code/monica at `origin/main`, check every step of section 7 (contacts, notes, reminders, Keep in touch and its help centre article `relationships-and-life-events/keep-in-touch`) and list each step that differs from the draft
- [X] T020 [US2] Take one screenshot per step from the local instance with the demo vault, light mode, cropped, as WebP into source/assets/images/guides/how-to-keep-in-touch-with-friends/ (`feature-post` skill, step 3)
- [X] T021 [US2] Rewrite section 7 of source/_guides_en/how-to-keep-in-touch-with-friends.md to the verified steps and labels, with each screenshot as `![alt](src "caption")`; record every wording change for the pull request
- [X] T022 [P] [US2] Carry the section 7 changes, alt texts and captions into the seven other `source/_guides_<locale>/how-to-keep-in-touch-with-friends.md`
- [X] T023 [US2] Include `_partials/blog/lightbox` in source/_layouts/guide.blade.php if the screenshots are figures it can open, and check they open full screen

## Phase 5: User Story 3, find the guide (P2)

**Goal**: reachable from the header and by crawlers. **Independent test**: quickstart rows 4 to 6.

- [X] T024 [US3] In source/_partials/resources-menu.blade.php link the Guides heading to the newest guide of the locale and each topic to the newest guide with that `topic`, leave the rest as text, and add `guide` to `$resourcesCurrent` (R12)
- [X] T025 [P] [US3] List every guide in every locale with hreflang and `lastmodDate()` in source/sitemap.blade.xml
- [X] T026 [P] [US3] Add a Guides section listing `guides_en` by Markdown file to source/llms.blade.txt and its key to `llms` in config.php (`llms-txt` skill)
- [X] T027 [P] [US3] Teach scripts/og/cards.php to read `source/_guides_<locale>/*.md` and scripts/seo/check.php to treat `guide` like `handbookArticle`
- [X] T028 [US3] Run `npm run og -- guide-how-to-keep-in-touch-with-friends`, look at the eight JPEGs in source/og/, fix any card the script refuses

## Phase 6: Polish

- [X] T029 Run every quickstart.md check: build, light and dark, phone at 200%, keyboard only, German and Chinese
- [X] T030 [P] Add a "Guides" row to "Where things go" and a short Guides section in .claude/CLAUDE.md, written without dashes as punctuation
- [X] T031 [P] Log the change in changes.php (`site-changes` skill)
- [X] T032 Commit on `2026-12-08-keep-in-touch-guide` in Conventional Commits without AI attribution, the pull request naming the tested Monica commit, every section 7 wording change, and FR-013's amendment

## Dependencies

T001, T002 → T003 to T010 → US1 (T011 to T018) → US2 (T019 to T023, needs T015) and US3 (T024 to T028, needs T011) in either order → T029 to T032. Parallel: T010 beside T011; T012, T013 beside T011; T017 once T016 is done; T025, T026, T027 together; T030, T031 together. MVP: phases 1 to 3, the guide readable with section 7 still unverified, never published as such.

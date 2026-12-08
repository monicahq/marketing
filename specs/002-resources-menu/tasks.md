---

description: "Tasks for the Resources menu in the header"
---

# Tasks: Resources menu in the header

**Input**: Design documents from `specs/002-resources-menu/`

**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/resources-menu.md, quickstart.md

**Tests**: None requested. Verification is `npm run build` (missing keys, unknown glyphs and dead links fail it) plus the checks in quickstart.md.

**Organization**: Tasks are grouped by user story so each can be built and checked on its own.

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: Which user story the task belongs to (US1, US2, US3)

## Path Conventions

Static Jigsaw site: templates in `source/_partials/`, copy in `lang/<locale>.php`, change log in `changes.php`, `lastmod` in `config.php`.

---

## Phase 1: Setup

**Purpose**: Confirm the starting point.

- [X] T001 Confirm the branch is `2026-12-08-resources-menu`, cut from an up-to-date `main`, and that `npm run build` passes before any change (baseline for the dead-link and `href="#"` counts in quickstart.md)

---

## Phase 2: Foundational (blocking prerequisites)

**Purpose**: The copy block and the empty menu shell every story fills in.

**⚠️ CRITICAL**: No user story can start until this phase is complete.

- [X] T002 Add the `nav.resourcesMenu` block to `lang/en.php`, right after `nav.docsMenu`, with exactly the keys and English strings of `data-model.md` § 1 (`resourcesMenu.label`, `resourcesMenu.guides.*`, `resourcesMenu.blog.*`, `resourcesMenu.comparisons.*`), keeping `resourcesMenu.guides.topics` in the order given there and every `icon` a name that exists in `source/_partials/icon.blade.php` (data-model.md `resourcesMenu.guides.topics`, `resourcesMenu.*.icon`)
- [X] T003 Translate the block into `lang/fr.php`, `lang/de.php`, `lang/es.php`, `lang/pt.php`, `lang/nl.php`, `lang/zh.php` and `lang/ru.php` with the `translate` skill, key for key with `lang/en.php`, same `icon` values and same topic order (data-model.md `resourcesMenu.guides.topics`); sentence case, Chinese full-width punctuation with spaces around Latin words, Russian «вы» and no `:count`
- [X] T004 Create `source/_partials/resources-menu.blade.php` with a docblock modelled on `docs-menu.blade.php`'s (what the menu holds, why it is a native `<details>`, why destinations live in the partial), a `@php` block reading `$resourcesMenu = $page->t('nav.resourcesMenu')`, the literal tone class strings of data-model.md "Defined in the partial", and the `<details data-menu data-menu-hover class="group/resources">` shell: `<summary>` with `{{ $navLink }}`, the `group-open/resources:` classes, the label and the rotating `chevron-down`, then the panel wrapper and panel `div` copied from `docs-menu.blade.php` (absolute wrapper, `rounded-lg border border-border bg-canvas shadow-pop`, `flex-wrap`, `max-h-[calc(100dvh-140px)] overflow-y-auto`, `ease-pop` with `starting:` and `motion-reduce:transition-none`), per research.md § 1 and § 7
- [X] T005 In `source/_partials/site-header.blade.php`, remove the Blog entry from `$navItems` (keep `nav.blog` in `lang/`, the footer uses it), include `_partials.resources-menu` right after the `@foreach ($navItems …)` loop and before `_partials.docs-menu`, and update the comment above `$navItems` to say the blog now lives in the Resources menu

**Checkpoint**: `npm run build` passes and every page shows a Resources button that opens an empty panel.

---

## Phase 3: User Story 1, Reach the blog and its latest posts (Priority: P1) 🎯 MVP

**Goal**: The Blog card links to the blog and lists the three newest posts of the page's language.

**Independent Test**: In any locale, open Resources, follow the Blog heading to the blog index, then each of the three posts to its page; they match the first three posts on that locale's blog index.

- [X] T006 [US1] In `source/_partials/resources-menu.blade.php`, add the `<aside class="flex min-w-0 flex-[1_1_340px] flex-col gap-4 border-border bg-surface-subtle p-6 max-lg:border-t lg:border-l">` and the Blog card inside it: a `bg-canvas border border-border rounded-lg shadow-panel` card whose top is an `<a href="{{ $page->route('blog') }}">` holding the tile (`resourcesMenu.blog.icon`, `bg-identity-6/12 text-identity-6`, `size-8 rounded-md`), the title, a muted `arrow-right` and the body, with `hover:bg-hover` as the docs menu's heading links (contract: aside, first card)
- [X] T007 [US1] Under that link in the same card, add the hairline, the uppercase label `resourcesMenu.blog.latest` (`text-caption font-semibold tracking-[0.08em] text-text-muted uppercase`) and the three newest posts from `${'posts_' . $page->lang()}->sortByDesc('date')->take(3)` (data-model.md § 2), each an `<a href="{{ $page->postPath($item->slug) }}">` with its title (`text-pretty`, wraps) and `<time datetime="{{ $item->isoDate() }}" class="font-mono text-mono text-text-muted">`, per research.md § 2 and § 3, in `source/_partials/resources-menu.blade.php`
- [X] T008 [US1] In the `@php` block of `source/_partials/resources-menu.blade.php`, compute `$resourcesCurrent` as `in_array($page->page, ['blog', 'post', 'compareDex', 'compareFolk', 'compareMesh'], true)` and print `aria-current="page"` on the `<summary>` when true (research.md § 8, FR-014)
- [X] T009 [US1] Run `npm run build` and check per quickstart.md "Check the output": Resources present, no top-level Blog link, the three post links in `build_production/en/index.html`, `build_production/de/index.html` and `build_production/zh/index.html` match each locale's blog index, and `aria-current` is on the summary in `build_production/en/blog/index.html`

**Checkpoint**: The blog is reachable from every page through Resources; the MVP is shippable.

---

## Phase 4: User Story 2, See what resources Monica is building toward (Priority: P2)

**Goal**: Guides and its topics, and the Comparisons card with its three pages, appear as designed; Guides is not clickable.

**Independent Test**: Open Resources; Guides, its five topics and "Browse all guides" show and none is a link or focusable; the three comparison links open their pages; the dead-link check stays clean.

- [X] T010 [US2] In `source/_partials/resources-menu.blade.php`, before the aside, add the Guides column `<section class="flex min-w-0 flex-[3_1_600px] flex-col px-8 pt-8 pb-7">` with no `<a>` anywhere inside: the heading row as a `<div>` (tile `resourcesMenu.guides.icon` in `bg-identity-5/12 text-identity-5`, title, muted `arrow-right`), the body, a `h-px bg-border-subtle` rule, the uppercase label `resourcesMenu.guides.explore`, a `<ul class="grid gap-x-6 gap-y-1 sm:grid-cols-2">` of five plain `<li>` (glyph in its topic tone + title, `min-h-11`, no hover classes) and a closing `<span>` with `resourcesMenu.guides.all` and `arrow-right`, per research.md § 4 and § 6 (data-model.md `resourcesMenu.guides.topics`: topic `i` takes tone `i`)
- [X] T011 [US2] In the aside of `source/_partials/resources-menu.blade.php`, below the Blog card, add the Comparisons card (`bg-canvas border border-border rounded-lg shadow-panel`): a non-link heading row (tile `resourcesMenu.comparisons.icon` in `bg-identity-3/12 text-identity-3`, title, no arrow), the body, a hairline, then three `<a>` to `$page->route('compareDex')`, `compareFolk` and `compareMesh`, labelled `$page->t('meta.breadcrumb.compareDex')` and so on (data-model.md § 3, research.md § 5), styled as the post links
- [X] T012 [US2] Run `npm run build` and confirm the dead-link check reports nothing new and `grep -c 'href="#"' build_production/en/index.html` equals the T001 baseline; confirm no `<a>` sits inside the Guides section in the built HTML

**Checkpoint**: The panel matches the design's structure; only real destinations are links.

---

## Phase 5: User Story 3, Use the menu like the other header menus (Priority: P2)

**Goal**: Resources behaves and looks like Features and Docs, in every theme, width and with or without JavaScript.

**Independent Test**: Exercise Resources with mouse, keyboard and touch, in both themes, at phone width and without JavaScript, side by side with the Docs menu.

- [X] T013 [US3] Walk through quickstart.md "Check by hand" in `npm run serve` (pointer rest, Escape, outside click, Tab order reaching only the Blog heading, posts and comparisons, dark mode, phone width with the aside dropping under Guides and topics stacking, JavaScript disabled) and fix any gap in `source/_partials/resources-menu.blade.php`
- [X] T014 [US3] Check German and Russian pages at a narrow width for long titles and labels wrapping inside their cards rather than widening the panel, adjusting `text-pretty` or `min-w-0` in `source/_partials/resources-menu.blade.php` if needed

**Checkpoint**: All three stories work independently.

---

## Phase 6: Polish & cross-cutting concerns

- [X] T015 [P] Add an entry to `changes.php` (UTC time, `'pages' => ['all']`, e.g. "Added a Resources menu to the header, with the blog and its latest posts, the comparisons, and the guides to come.") and move `changes` in `lastmod` in `config.php` to 2026-12-08, per the `site-changes` skill
- [X] T016 [P] Update `.claude/CLAUDE.md`: name the Resources menu wherever it lists "the features and docs menus" (hover and `ease-pop` exception, native `<details>` rule), and add a "Where things go" row for `source/_partials/resources-menu.blade.php`
- [X] T017 Run `npm run build` once more (must exit 0, dead links and SEO checks clean) and `npm run seo:report` if it reports a difference; commit with a conventional message (`feat(header): …`), without AI attribution

---

## Dependencies & execution order

### Phase dependencies

- **Setup (Phase 1)**: none.
- **Foundational (Phase 2)**: after Setup; blocks every story. T003 needs T002; T004 needs T002; T005 needs T004.
- **US1 (Phase 3)**: after Phase 2. T007 needs T006; T009 last.
- **US2 (Phase 4)**: after Phase 2; T011 needs the aside from T006 (same file), so in practice after US1's T006.
- **US3 (Phase 5)**: after US1 and US2, since it checks the finished panel.
- **Polish (Phase 6)**: after the stories.

### Parallel opportunities

- T003 (seven `lang/` files) can run alongside T004 and T005 once T002 is done.
- T015 and T016 touch different files and can run together.
- Most story tasks edit the same partial, so they run in sequence.

### Parallel example: Phase 2

```text
After T002:
  Task: "T003 Translate nav.resourcesMenu into the seven other lang/ files"
  Task: "T004 Create source/_partials/resources-menu.blade.php shell"
```

### Parallel example: Polish

```text
  Task: "T015 changes.php entry and lastmod"
  Task: "T016 .claude/CLAUDE.md updates"
```

---

## Implementation strategy

### MVP first (User Story 1 only)

1. Phases 1 and 2.
2. Phase 3: the Blog card and its latest posts, with Blog leaving the top level.
3. Stop and validate: the blog is reachable from every page. This alone could ship.

### Incremental delivery

1. Add US2 (Guides and Comparisons) to reach the design's full shape.
2. Run US3's checks across themes, widths and without JavaScript.
3. Polish: change log, CLAUDE.md, final build, commit.

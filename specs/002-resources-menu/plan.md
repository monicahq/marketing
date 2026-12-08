# Implementation Plan: Resources menu in the header

**Branch**: `2026-12-08-resources-menu` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/002-resources-menu/spec.md`

## Summary

Add a third header menu, Resources, between Pricing and Docs, and drop the header's plain Blog link. The menu is a new partial, `source/_partials/resources-menu.blade.php`, built exactly like `docs-menu.blade.php`: a native `<details data-menu data-menu-hover>`, the same pop, the same panel classes, copy from a new `nav.resourcesMenu` block in every `lang/` file and destinations listed in the partial. The left column draws Guides and its five topics as plain text (no links yet). The right column holds a Blog card, whose heading links to the blog and which lists the three newest posts of the page's language from the `posts_<locale>` collection, and a Comparisons card listing the three existing comparison pages. Nothing new is built server-side, no route is added, and no JavaScript changes, because `app.js` already handles any `<details data-menu-hover>`.

## Technical Context

**Language/Version**: PHP 8.x (build time only), Blade templates, Tailwind 4

**Primary Dependencies**: Jigsaw (static site generator), Vite, the vendored Monica v3 design system; no new dependency

**Storage**: Files. Copy in `lang/<locale>.php`, posts in `source/_posts_<locale>/`

**Testing**: `npm run build` (fails on a missing translation key, a dead link or a SEO check), plus a manual check in `npm run serve`

**Target Platform**: Static HTML on Cloudflare Pages, every modern browser, with and without JavaScript

**Project Type**: Static marketing site, eight locales

**Performance Goals**: No added request: the menu is markup in every page; no image, no script

**Constraints**: Design system rules (tokens only, no new shadow or colour, sentence case, product glyphs only), every string in eight languages, works without JavaScript, follows dark mode through `dark:` and tokens

**Scale/Scope**: One new partial, one edit to `site-header.blade.php`, one new copy block in eight `lang/` files, one entry in `changes.php`

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

| Principle | Status | How this plan meets it |
| :--- | :--- | :--- |
| I. Static by default | Pass | Pure markup rendered at build time; the latest posts are read from the collection when Jigsaw builds each page. |
| II. Simplicity over abstraction | Pass | One partial modelled line for line on `docs-menu.blade.php`; Blade `@include`, no component, no `@apply`, no new CSS class, no dependency. |
| III. Jigsaw conventions | Pass | Posts come from the existing `posts_<locale>` collection, URLs from `route()` and `postPath()`, never concatenation. |
| IV. Every language ships together | Pass | `nav.resourcesMenu` added to all eight `lang/` files in the same change; the build fails otherwise. |
| Design system authority | Pass | Identity tints at 12% (the design's hexes are exactly identity 5, 6, 3, 7, 2, 1), `shadow-pop` on the panel and `shadow-panel` on cards, as the docs menu already does. Every glyph already exists in `icon.blade.php`. |
| Log every change | Pass | One `changes.php` entry with `'pages' => ['all']`, and `changes` moved in `lastmod`. |
| No dead links | Pass | Guides render as text, not `#` links, so the checker sees nothing new. |

No violation, so Complexity Tracking stays empty.

**Post-design re-check**: still passes. The design artefacts below add no route, no script and no CSS.

## Project Structure

### Documentation (this feature)

```text
specs/002-resources-menu/
├── plan.md              # This file
├── research.md          # Phase 0: decisions
├── data-model.md        # Phase 1: the copy block and the data the partial reads
├── quickstart.md        # Phase 1: how to check it works
├── contracts/
│   └── resources-menu.md  # Phase 1: the markup and copy contract of the menu
└── tasks.md             # Phase 2 (/speckit-tasks)
```

### Source Code (repository root)

```text
source/_partials/
├── site-header.blade.php     # edit: drop Blog from $navItems, include the new menu after Pricing
├── resources-menu.blade.php  # new: the Resources menu
└── docs-menu.blade.php       # unchanged, the model to copy
lang/
├── en.php fr.php de.php es.php pt.php nl.php zh.php ru.php   # new nav.resourcesMenu block
changes.php                   # new entry
config.php                    # lastmod: changes
```

**Structure Decision**: the menu gets its own partial beside `docs-menu.blade.php`, for the reason that one exists: `site-header.blade.php` is already long, and each header menu reads best as one file.

## Complexity Tracking

No violations.

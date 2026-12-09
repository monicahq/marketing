# Implementation Plan: Resources menu redesigned around the guides

**Branch**: `2026-12-09-resources-menu-guides` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/005-resources-menu-guides/spec.md`

## Summary

Blog goes back to a plain header link after Resources. The Resources panel is rebuilt to the Claude Design file `Resources Header.dc.html`: guides on two thirds, each of the five topics followed by its guides from the locale's collection, and the comparisons on the card ground on the last third. Decisions are in [research.md](research.md); the checks in [quickstart.md](quickstart.md).

## Technical Context

**Language/Version**: PHP 8 (Jigsaw build), Blade templates, Tailwind 4

**Primary Dependencies**: Jigsaw, Tailwind 4, the vendored Monica design system v3; no new dependency

**Storage**: N/A (guides are Markdown collections `guides_<locale>`)

**Testing**: `npm run build` (missing key, dead link, SEO and locale checks), manual look in both themes

**Target Platform**: Static site on Cloudflare Pages

**Project Type**: Static marketing site

**Performance Goals**: No new script, image or request; the panel stays HTML and CSS

**Constraints**: Eight locales ship together; design tokens only; works without JavaScript

**Scale/Scope**: 3 templates, 8 `lang/` files, `CLAUDE.md`, one skill, `changes.php`

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I. Static by default | Pass: build-time Blade only |
| II. Simplicity | Pass: one partial rewritten, no new abstraction |
| III. Jigsaw conventions | Pass: reads the existing `guides_<locale>` collections |
| IV. Every language ships together | Pass: new label and removed block in all 8 `lang/` files |
| V. Accessible | Pass: native `<details>`, real links, lists as `<ul>` |
| VI. Design system | Pass: neutral tiles from `--card`, `--hairline`; `shadow-pop` only on the panel |
| VII. Real product | N/A |
| VIII. URLs checked | Pass: links via `route()`, `guidePath()`; topic anchors exist on the index; no `#` placeholder |
| IX. Change logged | Pass: one entry in `changes.php` |
| X. Fast | Pass: no asset added |
| XI. Short record | Pass: no data model or contract, this plan carries them |

Re-checked after design: no change.

## Project Structure

### Documentation (this feature)

```text
specs/005-resources-menu-guides/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
├── checklists/requirements.md
└── tasks.md
```

`data-model.md` and `contracts/` are omitted: the only data is the existing guide front matter (`topic`, `title`, `slug`, `date`), and the site exposes no interface beyond its pages.

### Source Code (repository root)

```text
source/_partials/
├── site-header.blade.php     # Blog back in $navItems, after the resources menu
└── resources-menu.blade.php  # rewritten panel
lang/{en,fr,de,es,pt,nl,zh,ru}.php
                              # nav.resourcesMenu: drop `blog`, add `comparisons.label`
changes.php                   # log entry
CLAUDE.md                     # resources menu no longer holds the blog
.claude/skills/blog-post/SKILL.md
                              # stop checking the Resources menu for new posts
```

**Structure Decision**: Existing Jigsaw layout; nothing new is created outside `specs/`.

## Complexity Tracking

None.

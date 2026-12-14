# Implementation Plan: Send sign up buttons to the registration form

**Branch**: `2026-12-14-register-links` | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

**Input**: Feature specification from `specs/012-register-links/spec.md`

## Summary

Every sign up and get started button reads one link, `getStarted` in `links` in `config.php`, which points at the preview (waitlist) page since 2026-12-11. Pointing it back at `https://my.monicahq.com/register` changes all of them at once. The comparison pages for Dex, Folk and Mesh lose the trailing sentence saying the public signup led to a waitlist, in all eight `lang/` files (24 sentences). One `changes.php` entry and three `lastmod` moves finish it.

## Technical Context

**Language/Version**: PHP 8 (Jigsaw build), Blade templates, PHP arrays for copy

**Primary Dependencies**: Jigsaw, Vite, Tailwind 4 (all existing, nothing added)

**Storage**: N/A (static files)

**Testing**: `npm run build` (dead link check, SEO check, locale key check), plus a grep of `build_production/`

**Target Platform**: Static site on Cloudflare Pages

**Project Type**: Static marketing website, eight locales

**Performance Goals**: N/A, no change to page weight

**Constraints**: every locale ships together; no hard-coded URL in a template

**Scale/Scope**: 1 line in `config.php`, 24 sentences across 8 `lang/` files, 1 `changes.php` entry, 4 `lastmod` dates

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I. Static by default | Pass. A link destination only. |
| II. Simplicity | Pass. One shared link edited, no new code. |
| III. Jigsaw conventions | Pass. The link stays in `links` in `config.php`. |
| IV. Every language ships together | Pass. The sentence is removed from all eight locales in the same change. |
| V. Accessible | Pass. Button labels and markup unchanged. |
| VI. Design system | Pass. No styling touched. |
| VII. Real product | Pass. |
| VIII. Every URL correct and checked | Pass. External host, counted by the link checker; production build must stay green. |
| IX. Every visible change logged | Pass. One `changes.php` entry, `changes` lastmod moved. |
| X. Fast | Pass. |
| XI. Short written record | Pass. |

No violations. Re-checked after design: unchanged.

## Project Structure

### Documentation (this feature)

```text
specs/012-register-links/
├── spec.md
├── plan.md          # this file
├── research.md
├── data-model.md
├── quickstart.md
├── checklists/requirements.md
└── tasks.md         # /speckit-tasks
```

No `contracts/`: the site exposes no interface beyond its pages, and the only external contract (the registration URL) is stated in the spec.

### Source Code (repository root)

```text
config.php                 # links.getStarted, lastmod (compareDex, compareFolk, compareMesh, changes)
changes.php                # one new entry
lang/{en,fr,de,es,pt,nl,zh,ru}.php   # compareDex, compareFolk, compareMesh price rows
```

**Structure Decision**: existing files only. No template is touched, because every button already reads `links.getStarted`.

## Complexity Tracking

None.

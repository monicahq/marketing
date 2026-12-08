# Implementation Plan: Second guide, "How to remember birthdays and anniversaries"

**Branch**: `2026-12-08-keep-in-touch-guide` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Publish the owner's draft as the second guide, in eight languages, on the guides plumbing the first
guide built ([003 plan](../003-keep-in-touch-guide/plan.md)). The only code change is a tie breaker in
the guides' sort. The work is content: section 7 verified against the Monica code and illustrated with
real screenshots, seven translations, eight cards. Decisions are in [research.md](research.md); the
front matter is the first guide's ([003 data model](../003-keep-in-touch-guide/data-model.md)) with
this guide's values in [data-model.md](data-model.md); the checks are in [quickstart.md](quickstart.md).

## Technical Context

**Language/Version**: Markdown (MarkdownExtra) content, PHP 8 config (Jigsaw)
**Primary Dependencies**: existing only; none added
**Storage**: `source/_guides_<locale>/`, `source/assets/images/guides/how-to-remember-birthdays-and-anniversaries/`, `source/og/`
**Testing**: `npm run build` (dead link and SEO checks), `npm run og`, the checks in quickstart
**Target Platform**: static site on Cloudflare Pages
**Project Type**: static marketing site
**Performance Goals**: screenshots lazy, WebP, with `width` and `height` (handled by the guide layout)
**Constraints**: no new template, component, token or script
**Scale/Scope**: 1 guide × 8 locales (~3,900 words each), up to 5 screenshots, 8 cards

## Constitution Check

| Principle | How the plan satisfies it |
| --- | --- |
| I Static | Content and one config line |
| II Simplicity | No new code beyond the sort key |
| III Jigsaw | Collection sort setting as Jigsaw documents it; links root-relative per locale |
| IV Languages | Eight files, same slug and date; no new `lang/` key needed |
| V Accessibility | Real headings, scrollable tables, alt text and captions |
| VI Design system | Existing prose styles; no illustration (FR-010) |
| VII Real product | Section 7 verified in code (R2) and screenshots from the demo vault (R3) |
| VIII URLs | Inherited wiring; the build checks the two new internal links |
| IX Logged | `changes.php` entry |
| X Fast | No script |
| XI Short | Contracts omitted (no external interface) |

Gate: passes. Re-checked after design: unchanged.

## Project Structure

```text
config.php                         # $guideSettings 'sort' => ['-date', 'filename'] (R1)
source/_guides_<locale>/how-to-remember-birthdays-and-anniversaries.md   # ×8
source/assets/images/guides/how-to-remember-birthdays-and-anniversaries/*.webp
source/og/guide-how-to-remember-birthdays-and-anniversaries-<locale>.jpg ×8
changes.php
```

## Order of work

1. Sort tie breaker; English content file from the draft, comments dropped, section 7 rewritten from R2.
2. Screenshots from the local instance (`feature-post` skill, step 3); look at each.
3. Seven translations (`translate` skill), reusing the first guide's app label wording.
4. Cards, `npm run build`, quickstart checks, `changes.php`.

## Complexity Tracking

None.

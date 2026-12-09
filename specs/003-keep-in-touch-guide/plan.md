# Implementation Plan: First guide, "How to keep in touch with friends as an adult"

**Branch**: `2026-12-08-keep-in-touch-guide` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Add guides to the site as a Markdown collection per locale, modelled on the handbook, with no index
page, and publish the owner's draft as the first one in eight languages, its section 7 verified against
the current application and illustrated with real screenshots. The Resources menu links to it. Every
decision and its rejected alternative is in [research.md](research.md); the front matter is in
[data-model.md](data-model.md); the checks are in [quickstart.md](quickstart.md).

## Technical Context

**Language/Version**: PHP 8 (Jigsaw build), Blade, Markdown (MarkdownExtra), Tailwind CSS 4
**Primary Dependencies**: existing only (Jigsaw, Vite, Tailwind, league/html-to-markdown); none added
**Storage**: files: `source/_guides_<locale>/`, `source/assets/images/guides/`, `source/og/`
**Testing**: `npm run build` (dead link and SEO checks), `npm run og`, the manual checks in quickstart
**Target Platform**: static site on Cloudflare Pages
**Project Type**: static marketing site
**Performance Goals**: no image is the LCP; screenshots lazy, WebP, with `width` and `height`
**Constraints**: no JavaScript added; no new token, shadow or colour; spec at the 120 line cap
**Scale/Scope**: 1 guide × 8 locales (~4,200 words each), about 5 screenshots, 8 cards

## Constitution Check

| Principle | How the plan satisfies it |
| --- | --- |
| I Static | Build time only; no Worker, no redirect |
| II Simplicity | Copies the handbook's collection pattern; one layout, partials reused from the blog |
| III Jigsaw | Collections, front matter, `config.php` helpers; URLs through `localePath()` and a `guidePath()` helper |
| IV Languages | Eight content files with the same slug and date; new UI strings in every `lang/` file; translated prefix (R3) |
| V Accessibility | Native `<details>` contents, real headings, table scrollable by keyboard, alt text and captions on every screenshot |
| VI Design system | Prose styles plus one table rule; no illustration until the owner supplies it (FR-009) |
| VII Real product | Real screenshots from the demo vault; section 7 verified against `origin/main` (R13, R14) |
| VIII URLs | SEO partial, Article JSON-LD, sitemap, hreflang, card, `/llms.txt`, Markdown copy all wired (FR-012) |
| IX Logged | `changes.php` entry through `site-changes` |
| X Fast | No script; lazy images |
| XI Short | All artifacts within caps; contracts omitted (no external interface) |

Gate: passes, no violation to justify. Re-checked after design: unchanged.

## Project Structure

```text
config.php                         # $guideSettings, guides_<locale> collections, `guides` route + pageless,
                                   # guideTopics, guidePath(), canonicalPath(), breadcrumbTrail(),
                                   # markdownPath(), ogImage(), hreflang locales, llms section
source/_guides_<locale>/how-to-keep-in-touch-with-friends.md   # ×8
source/_layouts/guide.blade.php    # header, byline, contents, body, try-monica panel
source/_partials/guide/contents.blade.php
source/_partials/resources-menu.blade.php   # heading + topics link to guides (R12); current section
source/_partials/seo.blade.php     # `guide` is an article: title pattern, og:type, Article node
source/_assets/css/prose.css       # .mn-prose table
source/sitemap.blade.xml, source/llms.blade.txt
scripts/og/cards.php, scripts/seo/check.php   # know the `guide` page
lang/<locale>.php ×8               # guide.*, meta.guide.*, card eyebrow
source/assets/images/guides/how-to-keep-in-touch-with-friends/*.webp
source/og/guide-how-to-keep-in-touch-with-friends-<locale>.jpg ×8
changes.php, .claude/CLAUDE.md     # change log; "Where things go" row and a Guides section
```

**Structure Decision**: guides follow the handbook's layout of collection, layout and partials,
because that is the closest existing thing, and CLAUDE.md gains one row and one short section saying so.

## Order of work

1. Plumbing with a stub English guide: collection, route, helpers, layout, SEO, sitemap, llms, menu, build green.
2. Verify section 7 in `~/code/monica` and take the screenshots (`feature-post` skill, steps 1 to 3).
3. English content file from the draft, comments dropped, section 7 adjusted; list every wording change for the PR.
4. Seven translations (`translate` skill), then UI strings in `lang/`.
5. Cards, `npm run build`, quickstart checks, `changes.php`, CLAUDE.md.

## Complexity Tracking

None.

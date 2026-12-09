# Implementation Plan: Bring the footer's links up to date

**Branch**: `2026-12-09-footer-links` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary

Nest the footer's columns into sections so a Features section (People, Possessions, Knowledge) can sit
above Developers, add Guides to Company, the self-hosting guide, the issue tracker and the API and MCP
page to Developers, a sign-in link to Product, and make the footer's Monica mark a link home. Labels
reuse the header's copy, plus one new key, `footer.apiFeature` ([research.md](research.md) R1 to R4).

## Technical Context

**Language/Version**: Blade templates and PHP copy arrays, built by Jigsaw
**Primary Dependencies**: none new
**Storage**: N/A
**Testing**: `npm run build` (build, dead link and SEO checks), then a visual check of the built footer
**Target Platform**: static site on Cloudflare Pages
**Project Type**: static marketing site, template change
**Performance Goals**: no change; no script, image or font added
**Constraints**: eight locales together; four columns kept; German labels wrap cleanly; WCAG 2.2 AA
**Scale/Scope**: 1 partial, 1 key in 8 `lang/` files, 1 line in `changes.php`, 1 `lastmod` date

## Constitution Check

| Principle | How this change satisfies it |
| --- | --- |
| I Static | markup only |
| II Simplicity, III Jigsaw | the existing `$columns` array nested one level; no partial, helper or component added |
| IV Every language | one key added to all eight `lang/` files; other labels reuse existing keys; every route exists in every locale (R5) |
| V Accessible | real links in reading order, headings as today, the home link named by its visible text, focus ring from the base layer |
| VI Design system | existing footer classes only; no new token, shadow or colour |
| VII Real product | no product claim; labels name existing pages |
| VIII URLs | `route()` and `links` only, never concatenated; the dead link check covers every new href |
| IX Logged | one `changes.php` entry with `pages => ['all']`, `changes` lastmod moved |
| X Fast | nothing loaded |
| XI Short | spec, plan and research under their caps; data model and contracts omitted (R1 and spec Key Entities carry them) |

Gate: passes. Post design re-check: passes, no violation to justify.

## Project Structure

### Documentation (this feature)

```text
specs/007-footer-links/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
├── checklists/requirements.md
└── tasks.md
```

### Source Code (repository root)

```text
source/_partials/site-footer.blade.php   (columns into sections, new links, home link)
lang/{en,fr,de,es,pt,nl,zh,ru}.php        (footer.apiFeature)
changes.php
config.php                                (lastmod of changes only)
.claude/CLAUDE.md                         (self-hosting guide no longer a `#` placeholder, in Known gaps)
```

**Structure Decision**: the footer partial as it is, one level deeper; nothing else moves.

## Risks

- The Developers column becomes the tallest (9 links and 2 headings) and may unbalance the row on a
  wide screen: check at 1440px and, if it reads badly, the owner decides; no layout change is assumed.
- "API and MCP overview" is new copy: the owner may prefer other words (R2).
- `nav.signIn` reads "Log in" while the sign-in page's breadcrumb says "Sign in": the footer follows the
  header button, the one readers already click.

## Complexity Tracking

None.

# Implementation Plan: Blog post announcing the Keep in touch board

**Branch**: `2026-12-09-keep-in-touch-board-post` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary

Write a feature post about the Keep in touch board (monicahq/monica#8171) in eight locales, as a sequel
to `keep-in-touch`, following the `feature-post` skill: screenshots from the local instance
([research.md](research.md) R1), the English post (R5), translations by the `translate` skill, `related`
both ways (R4), social cards, the `changes.php` entry and the checks in [quickstart.md](quickstart.md).

## Technical Context

**Language/Version**: Markdown posts with YAML front matter, built by Jigsaw (PHP)
**Primary Dependencies**: none new; `iris` and ImageMagick for screenshots, Chrome for `npm run og`
**Storage**: files in the repository (posts, WebP images, JPEG cards)
**Testing**: `npm run build` (build, dead link and SEO checks), then a visual check in the built-in browser
**Target Platform**: static site on Cloudflare Pages
**Project Type**: static marketing site, content change
**Performance Goals**: images lazy loaded by `bodyHtml()`, WebP at quality 82
**Constraints**: eight locales together; app labels per locale (R2); no dashes, emoji or exclamation marks; the local Monica checkout is a working copy (R1)
**Scale/Scope**: 8 new Markdown files, 8 edited front matters, about 4 images, 8 social cards, 1 line in `changes.php`

## Constitution Check

| Principle | How this change satisfies it |
| --- | --- |
| I Static | content only, nothing runs server side |
| II Simplicity, III Jigsaw | an ordinary post in the existing collection; `related` is an existing front matter field |
| IV Every language | the post in all eight `_posts_<locale>/` with one slug; `related` added in all eight files of the first post; no `lang/` keys |
| V Accessible | alt text describing each screenshot's state, in every locale; the post states the keyboard route (the card's menu) next to dragging |
| VI Design system | no new UI; screenshots sit in the existing figure and lightbox |
| VII Real product | screenshots of the real application with the demo vault; copy matches the guide; API and MCP described as the reader's own tools |
| VIII URLs | build passes; the opening link and `related` are checked by the dead link check; cards for every locale |
| IX Logged | one `changes.php` entry, `changes` lastmod moved |
| X Fast | no script or font added |
| XI Short | spec 117 lines, plan and research under their caps; data model and contracts omitted (the spec's Key Entities and research R3 carry them) |

Gate: passes. Post design re-check: passes, no violation to justify.

## Project Structure

### Documentation (this feature)

```text
specs/006-keep-in-touch-board-post/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
├── checklists/requirements.md
└── tasks.md
```

### Source Code (repository root)

```text
source/_posts_{en,fr,de,es,pt,nl,zh,ru}/2026-12-09-keep-in-touch-board.md   (new)
source/_posts_{en,fr,de,es,pt,nl,zh,ru}/2026-12-08-keep-in-touch.md         (related only)
source/assets/images/blog/2026-12-09-keep-in-touch-board-*.webp
source/og/blog-keep-in-touch-board-{en,fr,de,es,pt,nl,zh,ru}.jpg
changes.php
config.php          (lastmod of changes only)
```

**Structure Decision**: the blog collection as it is; nothing outside the paths above changes.

## Risks

- The demo vault may have nobody in some columns or nobody undecided: set rhythms through the Monica MCP tools or the interface of the local instance before capturing, and say which were set.
- A drag cannot be captured: show the card's **Move to** menu open instead (spec edge case).
- The German title may not fit the card: shorten with `card: {title: …}` in that locale only.

## Complexity Tracking

None.

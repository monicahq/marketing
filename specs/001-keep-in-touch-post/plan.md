# Implementation Plan: Blog post announcing Keep in touch

**Branch**: `2026-12-08-keep-in-touch-post` | **Date**: 2026-12-08 | **Spec**: [spec.md](spec.md)

## Summary

Write a feature post about Keep in touch (monicahq/monica#8162) in eight locales, following the
`feature-post` skill: research is done ([research.md](research.md)), then screenshots from the local
instance, the English post, translations by the `translate` skill, social cards, the `changes.php`
entry and the checks in [quickstart.md](quickstart.md).

## Technical Context

**Language/Version**: Markdown posts with YAML front matter, built by Jigsaw (PHP)
**Primary Dependencies**: none new; `iris` and ImageMagick for screenshots, Chrome for `npm run og`
**Storage**: files in the repository (posts, WebP images, JPEG cards)
**Testing**: `npm run build` (build, dead link and SEO checks), then a visual check in the built-in browser
**Target Platform**: static site on Cloudflare Pages
**Project Type**: static marketing site, content change
**Performance Goals**: images lazy loaded by `bodyHtml()`, WebP at quality 82
**Constraints**: eight locales together; app labels per locale (R2); no dashes, emoji or exclamation marks
**Scale/Scope**: 8 Markdown files, about 8 images, 8 social cards, 1 line in `changes.php`

## Constitution Check

| Principle | How this change satisfies it |
| --- | --- |
| I Static | content only, nothing runs server side |
| II Simplicity, III Jigsaw | an ordinary post in the existing collection; no template or helper changes |
| IV Every language | the post in all eight `_posts_<locale>/` with one slug; no `lang/` keys added |
| V Accessible | alt text describing each screenshot's state, in every locale |
| VI Design system | no new UI; screenshots sit in the existing figure and lightbox |
| VII Real product | screenshots of the real application with the demo vault; copy matches the guide; no assistant inside Monica |
| VIII URLs | build passes; cards drawn for every locale; posts list themselves in `/llms.txt` |
| IX Logged | one `changes.php` entry, `changes` lastmod moved |
| X Fast | no script or font added |
| XI Short | spec 110, plan and research under their caps; data model and contracts omitted (spec's Key Entities and R3 carry them) |

Gate: passes. Post design re-check: passes, no violation to justify.

## Project Structure

### Documentation (this feature)

```text
specs/001-keep-in-touch-post/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
├── checklists/requirements.md
└── tasks.md
```

### Source Code (repository root)

```text
source/_posts_{en,fr,de,es,pt,nl,zh,ru}/2026-12-08-keep-in-touch.md
source/assets/images/blog/2026-12-08-keep-in-touch-*.webp
source/og/blog-keep-in-touch-{en,fr,de,es,pt,nl,zh,ru}.jpg
changes.php
config.php          (lastmod of changes only)
```

**Structure Decision**: the blog collection as it is; nothing outside the paths above changes.

## Risks

- The local instance lacks the feature (R1): updating it needs the owner's go ahead; fallback is the help centre images.
- A German title may not fit the card: shorten with `card: {title: …}` in that locale only.

## Complexity Tracking

None.

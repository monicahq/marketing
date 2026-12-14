# Implementation Plan: Blog post, Monica is now open to everyone

**Branch**: `2026-12-14-open-to-everyone` (off an up to date `main`) | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

## Summary

Add one news post, slug `open-to-everyone`, dated 2026-12-14, as a Markdown file in each of the eight `source/_posts_<locale>/` directories. Nothing is registered: the index, feeds, sitemap, `/llms.txt` and Markdown copies read the collections. Then draw eight social cards, add a `changes.php` entry and verify the build. Procedure comes from the `blog-post` and `translate` skills.

## Technical Context

**Stack**: Jigsaw (PHP), Blade, Markdown collections, Tailwind 4. Static output, nothing server side.
**Testing**: `npm run build` (fails on a missing locale, dead link or sitemap mismatch), `npm run seo:report`, a grep that the post is first on each locale's blog index.
**Social cards**: `npm run og -- blog-open-to-everyone` (headless Chrome, already used for other posts).
**New dependencies**: none.

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I. Static by default | Pass, only Markdown files |
| II. Simplicity | Pass, no helpers or partials |
| III. Jigsaw conventions | Pass, a collection item with front matter |
| IV. Every language ships together | Pass, eight files in one change, same slug and date |
| V. Accessible | Pass, descriptive link text, no images in the body |
| VI. Design system | Pass, no design change. The exclamation mark in the title is a copy exception the owner decides (spec assumption) |
| VII. Real product | Pass, no screenshot |

No violations to justify.

## Project Structure

```text
source/_posts_{en,fr,de,es,pt,nl,zh,ru}/2026-12-14-open-to-everyone.md   new, 8 files
source/og/blog-open-to-everyone-{locale}.jpg                              new, 8 cards
changes.php                                                               one entry
specs/013-open-to-everyone-post/                                          this spec
```

No `lang/` change: a post's card and strings come from its own front matter. No `category` or `outdated` key (FR-008).

## Design decisions

- Front matter per locale: `title`, `slug: open-to-everyone`, `date: 2026-12-14`, `author: 'Regis Freyd'`, translated `title` and `description`. See [data-model.md](data-model.md).
- The "Create your account" link goes to that locale's homepage through `/<locale>/`, as supplied. Root relative, never an absolute URL on our own domain.
- Translation follows each locale's rules (你 and full-width punctuation for zh, lowercase «вы» and «ёлочки» for ru, Monica never declined, Monica feminine in ru).
- Post title with `!` kept per the owner's text.

## Risks

- Index card or social card overflow with long German and French titles. The card script refuses a bad fit, and `card: {title: ...}` shortens it if needed.
- Branch: the checkout is on `2026-12-14-register-links` with unpushed work, so the new branch is cut from `main`, not from it.

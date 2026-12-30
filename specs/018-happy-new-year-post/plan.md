# Implementation Plan: Blog post, Happy New Year from the Monica team

**Branch**: `2026-12-30-happy-new-year` (off an up to date `main`) | **Date**: 2026-12-30 | **Spec**: [spec.md](spec.md)

## Summary

Add one team message, slug `happy-new-year`, dated 2026-12-30, as a Markdown file in each of the eight `source/_posts_<locale>/` directories. Nothing is registered: the index, feeds, sitemap, `/llms.txt` and Markdown copies read the collections. Then draw eight social cards, add a `changes.php` entry and verify the build. Procedure comes from the `blog-post` and `translate` skills. No unknown remains, so there is no research file.

## Technical Context

**Stack**: Jigsaw (PHP), Blade, Markdown collections. Static output, nothing server side.
**Testing**: `npm run build` (fails on a missing locale, dead link or sitemap mismatch), `npm run seo:report`, a grep that the post is first on each locale's blog index. Steps in [quickstart.md](quickstart.md).
**Social cards**: `npm run og -- blog-happy-new-year`. A description too long for the card goes in `card.description` of that locale (French needed it).
**New dependencies**: none.

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I Static by default | Pass, only Markdown files |
| II Simplicity | Pass, no helper or partial |
| III Jigsaw conventions | Pass, a collection item with front matter |
| IV Every language ships together | Pass, eight files in one change, same slug and date |
| V Accessible | Pass, no image or link in the body |
| VI Design system | Pass, no design change; the title drops the `!` of the supplied text |
| VII Real product | Pass. The AI agents named are our development tools, not a feature, so the "no AI in the product" invariant holds |
| VIII URLs checked | Pass, the post gets its card and appears in sitemap and `/llms.txt` |
| IX Changes logged | Pass, one `changes.php` entry and `lastmod.changes` moved |
| XI Short record | Pass. No data model or contracts: the front matter is below |

Post design re-check: unchanged. No violation to justify.

## Design decisions

| Field | Same in all locales | Value |
| :--- | :--- | :--- |
| `title` | no | translated "Happy New Year from the Monica team" |
| `slug` | yes | `happy-new-year` |
| `date` | yes | 2026-12-30 |
| `author` | yes | `Regis Freyd` |
| `description` | no | one translated sentence pair for the index and search |
| body | no | the owner's text minus its title line, signed "Alexis and Régis" |

No `category`, `outdated`, `screenshot` or `updated` key (FR-007).

- The closing "See you in January!" ends with a full stop, and no locale carries an exclamation mark, emoji or dash (FR-008).
- Translations follow each locale's rules: 你 and full-width punctuation for zh, «вы» and «ёлочки» for ru with Monica undeclined and feminine, "vosotros" for es, "vocês" for pt, "jullie" for nl, as the earlier announcements do.
- "Last August" means August 2026, so zh says 今年 8 月.

## Project Structure

```text
source/_posts_{en,fr,de,es,pt,nl,zh,ru}/2026-12-30-happy-new-year.md   new, 8 files
source/og/blog-happy-new-year-{locale}.jpg                             new, 8 cards
changes.php, config.php                                                one entry, lastmod.changes
specs/018-happy-new-year-post/                                         this spec
```

No `lang/` change: a post's strings come from its own front matter.

## Risks

- Long German or French text overflowing the social card. The card script drops a description that does not fit, and `card: {description: ...}` or `card: {title: ...}` shortens it.

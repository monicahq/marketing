# Implementation Plan: Blog post, Open source should be more open in the age of AI

**Branch**: `2027-01-01-open-source-more-open` (off an up to date `main`) | **Date**: 2027-01-01 | **Spec**: [spec.md](spec.md)

## Summary

Add one opinion piece, slug `open-source-should-be-more-open`, dated 2027-01-01, as a Markdown file in each of the eight `source/_posts_<locale>/` directories. Nothing is registered: the index, feeds, sitemap, `/llms.txt` and Markdown copies read the collections. Then draw eight social cards, add a `changes.php` entry and verify the build. Procedure comes from the `blog-post` and `translate` skills. No unknown remains, so there is no research file, data model or contract.

## Technical Context

**Stack**: Jigsaw (PHP), Blade, Markdown collections. Static output, nothing server side.
**Testing**: `npm run build` (fails on a missing locale, dead link or sitemap mismatch), `npm run seo:report`, a grep that the post is first on each locale's blog index. Steps in [quickstart.md](quickstart.md).
**Social cards**: `npm run og -- blog-open-source-should-be-more-open`. The title is 48 characters in English and longer in French, German and Russian; set `card: {title: ...}` in a locale where the script refuses it.
**New dependencies**: none.

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I Static by default | Pass, only Markdown files |
| II Simplicity | Pass, no helper or partial |
| III Jigsaw conventions | Pass, a collection item with front matter |
| IV Every language ships together | Pass, eight files in one change, same slug and date |
| V Accessible | Pass, no image. Link text names its target ("tldraw", "Godot"), never "here" |
| VI Design system | Pass, no design change; no `!`, emoji or dash |
| VII Real product | Pass. The post talks about AI coding agents and contributors, not a product capability, so "no AI in the product" holds |
| VIII URLs checked | Pass. External hosts are counted, not fetched; the Monica link is the internal `/<locale>/`; the post gets its card, sitemap entry and `/llms.txt` line |
| IX Changes logged | Pass, one `changes.php` entry and `lastmod.changes` moved |
| XI Short record | Pass. Spec, plan, quickstart and tasks only |

Post design re-check: unchanged. No violation to justify.

## Design decisions

| Field | Same in all locales | Value |
| :--- | :--- | :--- |
| `title` | no | translated "Open source should be more open in the age of AI" |
| `slug` | yes | `open-source-should-be-more-open` |
| `date` | yes | 2027-01-01 |
| `author` | yes | `Regis Freyd` |
| `description` | no | one or two translated sentences, no `!`, emoji or dash |
| body | no | the owner's text minus its title, with the links below |

No `category`, `outdated`, `screenshot` or `updated` key (FR-008).

| Link text | Target |
| :--- | :--- |
| tldraw | `https://github.com/tldraw/tldraw/issues/7695` |
| Ladybird | `https://github.com/LadybirdBrowser/ladybird/blob/master/CONTRIBUTING.md` |
| Ghostty | `https://github.com/ghostty-org/ghostty/blob/main/CONTRIBUTING.md` |
| OpenAI's Codex | `https://github.com/openai/codex/blob/main/docs/contributing.md` |
| Godot | `https://godotengine.org/article/contribution-policy-2026/` |
| curl | `https://daniel.haxx.se/blog/2026/01/26/the-end-of-the-curl-bug-bounty/` |
| our own repository | `https://github.com/monicahq/monica/pulls` |
| Monica | `/<locale>/` (the supplied `https://www.monicahq.com/` is the same site) |

- The owner's quotes around names mark links and are dropped. The six projects stay a Markdown list; "tldraw" and "curl" keep their lower case at the start of an item.
- Translations follow each locale's rules: 你 and full width punctuation for zh, «вы» and «ёлочки» for ru with Monica undeclined and feminine, "vosotros" for es, "vocês" for pt, "jullie" for nl, as earlier posts do. The author speaks as "I" and for the team as "we" (Alexis and Regis).
- "Bug bounty", "vouch system" and "software factory" take the term developers use in that language; the English stays in parentheses only where none is established.
- Hyphens inside compounds ("AI-generated") are not punctuation and stay where the language compounds that way.
- The post keeps the years and months as supplied: "January 2026", "June 2026", and "January" for the next month.

## Project Structure

```text
source/_posts_{en,fr,de,es,pt,nl,zh,ru}/2027-01-01-open-source-should-be-more-open.md   new, 8 files
source/og/blog-open-source-should-be-more-open-{locale}.jpg                              new, 8 cards
changes.php, config.php                                                                  one entry, lastmod.changes
specs/019-open-source-open-post/                                                         this spec
```

No `lang/` change: a post's strings come from its own front matter.

## Risks

- The long title overflowing the social card in French, German or Russian. The card script refuses a bad card; `card: {title: ...}` shortens it for that locale.
- A link target that changes after publication. The build does not fetch external hosts, so it will not notice; the owner picked the addresses.
- A translation that softens the argument. The piece takes a side ("closing external pull requests goes against the philosophy of open source"), and each locale keeps that force.

# Implementation Plan: Blog archive list

**Branch**: `2026-12-17-blog-archive-list` | **Date**: 2026-12-17 | **Spec**: [spec.md](spec.md)

## Summary

Stop paginating the blog index. Each locale's `blog.blade.php` drops its `pagination` front matter, so Jigsaw builds one page, and `_partials/blog/index.blade.php` draws every post of the locale as a row under month headings. A new `blogArchive` helper in `config.php` cuts the collection into groups. The numbered pages leave the build, the sitemap, the head and the helpers, and a wildcard redirect covers the old URLs.

## Technical Context

**Language/Version**: PHP 8.x (Jigsaw), Blade, Tailwind 4 tokens. No new dependency.
**Testing**: `npm run build` (which runs the SEO and dead link checks) and a row count check added to `scripts/seo/check.php`. Vitest and Playwright are untouched: they cover the free tools only.
**Target Platform**: static files on Cloudflare Pages.
**Constraints**: eight locales ship together, no hard coded string, no new CSS class, no gradient, no hover shadow.
**Scale/Scope**: 43 posts per locale today, 344 files in all. The list holds them all, so rows must stay light (one link, one date, one duration).

## Constitution Check

| Principle | Verdict |
| --- | --- |
| I Static by default | Pass. The redirect is a `_redirects` line from the existing listener. |
| II Simplicity | Pass. One helper, one partial, plain Blade. Dead pagination code is deleted, not wrapped. |
| III Jigsaw conventions | Pass. A collection read directly, no paginator. URLs from `blogPath()` and `postPath()`. |
| IV Every language together | Pass. Month names and date patterns in all eight `lang/` files, same change. |
| V Accessible | Pass. Month headings are `h2`, rows are one link each, native focus ring. |
| VI Design system | Pass. Existing tokens only, no new shadow. |
| VIII URLs checked | Pass. The numbered pages leave the build, so nothing links to them. |
| IX Changes logged | Task T-last adds the `changes.php` entry. |
| X Fast | Pass. The index loses ten post bodies and their images. |
| XI Short record | Pass. Plan and quickstart only, see below. |

Post design re-check: unchanged, no violation.

## Decisions

| Question | Choice |
| --- | --- |
| How the paginator goes away | Delete `pagination:` from the eight `source/<locale>/blog.blade.php`. `perPage` and `prefix` come out of `$postSettings`. |
| Where the grouping lives | `blogArchive($posts)` in `config.php`, returning groups of `key`, `label`, `posts`. Pure, no I/O. |
| The window | Month of `date('Y-m')` at build, back five months. Anything older joins the `older` group. |
| Row date | `blog.shortDate` (":month :day") in the window, `blog.shortDateYear` for the older group. Month from `blog.monthsShort`. |
| Heading | `blog.monthHeading` (":month :year") from `blog.months`. The older group reuses `blog.olderPosts`, which exists in all eight files. |
| Reading time | The existing `blog.readingTime` and `readingMinutes()`. |
| Old URLs | One `_redirects` rule per locale, `/<locale>/blog/page/* /<locale>/blog/ 301`, through the existing listener. |
| Sidebar | The `latest-posts` block is deleted, the list now starts with the latest posts. The two other blocks stay below the list. Owner may overrule. |

## Layout

Each group is a `<section>` with an `h2` (the 11 to 12px uppercase metadata style, through the `uppercase` utility) and a `<ul>`. A row is one `<li>` holding one `<a>`, a three part grid: date (fixed narrow column, `font-mono text-mono text-text-muted`), title (`min-w-0`, wraps), reading time (right aligned, `text-text-muted`). Rows are separated by `border-border-subtle`. Hover changes the title colour and the row background only. Under 640px the reading time drops under the title so a long title keeps its width. Widths are not pinned to English labels.

## Files

```text
config.php                                   blogArchive helper; drop perPage/prefix, postsPerPage, $number plumbing,
                                             blogPath's page argument, the breadcrumb's page crumb
bootstrap.php                                _redirects rule for /<locale>/blog/page/*
source/<locale>/blog.blade.php (x8)          drop the pagination block
source/_partials/blog/index.blade.php        the list; no paginator, no "showing" line
source/_partials/blog/archive-group.blade.php  one month or older group (new)
source/_partials/blog/latest-posts.blade.php deleted
source/_partials/blog/post-card.blade.php    deleted if nothing else includes it
source/_partials/seo.blade.php, breadcrumb.blade.php  no pagination variable, no paginated title
source/sitemap.blade.xml                     one blog entry, lastmod is the newest post
scripts/seo/check.php                        row count equals the collection size, per locale
lang/<locale>.php (x8)                       add months, monthsShort, monthHeading, shortDate, shortDateYear;
                                             remove showing, pageOf, newerPosts, meta.paginated*, breadcrumb.page
changes.php                                  one entry, UTC
```

Structured data: the blog's `CollectionPage` gains an `ItemList` of every post, built in `seo.blade.php` from the same collection. The head's `ogImage` and the Markdown copy need no code: `scripts/markdown/pages.php` converts the built `<main>`, so rows become a list of links as long as each month heading is an `h2`.

## Risks

- **Stale window**: a month turns between deploys. Accepted in the spec's assumptions.
- **Month names**: translated by hand in eight files. The `translate` skill covers it, and Russian needs nominative headings, which `monthsShort` as abbreviations keeps unambiguous.
- **Search Console**: the 301s replace the numbered pages gradually. Nothing to do on our side.
- **`$number` plumbing** touches six helpers. Each call site passes `1` today for every page but the numbered ones, so removal is mechanical and the build proves it.

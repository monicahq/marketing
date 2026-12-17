---
paths:
  - "source/_posts_*/**"
  - "source/_handbook_*/**"
  - "source/_guides_*/**"
  - "source/_layouts/post.blade.php"
  - "source/_layouts/handbook*.blade.php"
  - "source/_layouts/guide.blade.php"
  - "source/_partials/blog/**"
  - "source/_partials/handbook/**"
  - "source/_partials/guide/**"
  - "source/*/blog.blade.php"
  - "source/*/blog/**"
  - "source/_assets/css/prose.css"
---

# Blog, handbook and guides

## The blog

`/en/blog/` plus a page per post. Markdown, one file per post per language.

- **One collection per locale** (`source/_posts_<locale>/`, `posts_<locale>`), built in `config.php` by looping `$locales` over one shared `$postSettings`. `locale` is a collection setting, so `t()`, `<html lang>`, the canonical and hreflang work unchanged.
- A template needing the archive names it from the locale: `$posts = ${'posts_' . $page->lang()}` (`post.blade.php`, `blog/index`, `blog/feed`). The sitemap uses `$posts_en` on purpose, so a missing translation becomes a dead link failure.
- **The slug, the date and the author are identical in every language**; only `title`, `description` and the body are translated. URLs go through `canonicalPath()` (`blogPath()`, `postPath()`), shared by canonical, hreflang, sitemap and the link checker.
- **The index is one list**, no pagination: `blogArchive()` groups the build month and the five before by month, then "Older posts" with years. Copy in `blog.months`, `blog.monthsShort`, `blog.monthHeading`, `blog.shortDate`, `blog.shortDateYear`. Old `/<locale>/blog/page/N/` URLs 301 to the index (`_redirects` in `bootstrap.php`). `scripts/seo/check.php` fails an index listing fewer rows than posts.
- **Dates are timestamps** (YAML reads `2018-10-12` as one): display with `$post->isoDate()`. `readingMinutes()` and `authorInitials()` are collection helpers.
- **`updated`** is optional, per locale, feeds `lastmodDate()` and falls back to `date`. Set it only for a change a reader would notice.
- **Images go through `bodyHtml()`, never `getContent()`**: it adds `width`, `height` (from `getimagesize()`), `loading="lazy"` and `decoding="async"`. Alt text is per locale and describes the screen and its state, never `![image]`.
- `.mn-prose` in `prose.css` styles the rendered Markdown, the one place styling by element. Nothing else belongs there.
- **Fenced code is coloured at build time** by `scrivo/highlight.php` (`$highlightCode`), with tokens that change under `.dark` (never identity colours). Unknown languages stay plain. The handbook and guides keep plain blocks.
- **The feed** is RSS 2.0 at `/<locale>/blog/feed.xml`, 20 newest posts in full. `feedContent()` makes every URL absolute; `rfcDate()` for RFC 2822; `lastBuildDate` is the newest post's date. Autodiscovery is in `_layouts/base.blade.php`, on every page.
- **Markdown copies**: every post is published as `.md` beside its page (`output_markdown` in `$postSettings`), linked from its head. Every other page gets one from the built HTML (`scripts/markdown/pages.php`, `afterBuild`): it converts the innermost `<main>`, skips nav, `<aside>`, controls and icons, turns `role="img"` into its label. Template attributes: `data-md-skip`, `data-md-code`, `data-md-item`. `.md` is served as `text/plain` by `cloudflare/_headers`. `$page->markdownPath()` feeds the head alternate and the footer's "View as Markdown". A listener moves `v0.2.md` back to `v0.2.0.md`.
- **`outdated: true`** shows `blog/outdated-notice.blade.php` (copy `blog.outdated`). Set it in every locale; leave `date` and `updated` alone.
- **`category: feature`** (the only category) adds a badge, the `screenshot` above the body, numbered steps, links (`docs`, `pullRequest`, issues) and `related` posts. `isFeature()` fails the build on what is missing. Every image becomes a figure (`$screenshotFigures`) that `app.js` opens in a `<dialog>` lightbox. Labels in `blog.feature`. See the `feature-post` and `blog-post` skills.

## The handbook

`/en/handbook/` plus a page per article. Like the blog, except:

- **Its own locale list**: `$handbookSlugs` in `config.php` names the locales and their slugs (`/fr/manuel/`); the route, the collections, the sitemap, hreflang and the picker read it. The header and footer link through `$page->routeLocale('handbook')`, with `hreflang` and `data-turbo="false"` when it crosses languages.
- Every article is also `.md`; "View as Markdown", "Open in Claude", "Open in ChatGPT" and "Copy for LLM" (`markdown()` in `$handbookSettings`, through Alpine) use it.
- Front matter: `title`, `slug`, `section` (key of `handbookSections`, titled by `handbook.sections.*`), `order`, `description`, `updated` (required, the `lastmod`). The comparison book and random fact are picked from the slug. A new or retitled article needs `npm run og -- handbook-<slug>`.

## The guides

`/en/guides/` plus a page per guide. Like the blog, except:

- **The index is the `guides` route**, slugs in `$guideSlugs` (`/de/ratgeber/`), one page file per locale including `_partials/guide/index.blade.php`, grouped by topic in the Resources menu's order. Copy in `guide.index` and `meta.guides`. Breadcrumb: Home, Guides, guide.
- One Markdown file per locale in `source/_guides_<locale>/`; `topic` is a key of `guideTopics`, checked by `checkFrontMatter()`. Cards: `guide-<slug>-<locale>.jpg`.
- The Resources menu lists every guide under its topic, newest first; a topic with none stays plain text.
- **The page is the Guide Article design from plain Markdown**: `_layouts/guide.blade.php` draws the header and three columns from `wide` (1180px). `guideSections()` cuts the body at h2 and recognises shapes: the h2 naming Monica is the "In Monica" band (its h3 are numbered steps); a section whose h3 all end in `?` is the FAQ (`<details>`); the list just before it is the checklist; the section after it is the closing; a blockquote opening on bold words is a tip, any other a message; three or more paragraphs opening on bold words are numbered points. Styles: `.mn-prose-guide`. `app.js` adds progress, current section and checklist count; the page reads whole without it.
- Only those shapes in a body. Product steps are checked against the application with demo vault screenshots, and never leave an editorial comment in a content file: Jigsaw publishes it.

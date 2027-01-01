---
paths:
  - "source/_partials/seo.blade.php"
  - "source/sitemap.blade.xml"
  - "source/og/**"
  - "scripts/og/**"
  - "scripts/seo/**"
  - "scripts/links/**"
---

# SEO, JSON-LD and social cards

`seo.blade.php` owns the whole head: title, description, canonical, robots, hreflang, Open Graph, Twitter card, JSON-LD. Never hand-write a meta tag in a page. Editorial choices: [the SEO reference](../../docs/seo/README.md); `npm run seo:report` exports the sheets to `docs/seo/`.

- Crawler-facing URLs are absolute, from `baseUrl` in `config.production.php`.
- hreflang covers every locale **including the current one**; reciprocity is what makes the cluster credible. `og:locale` is `language_TERRITORY` (`ogLocales`), so it differs from hreflang on purpose.
- The sitemap walks `routes` and `locales` with `xhtml:link` annotations. It is `.blade.xml` so Jigsaw writes `sitemap.xml`; its XML declaration is echoed because a literal `<?xml` is a PHP open tag.
- **`lastmod` is hand-kept, never the build date.** A page reads the `lastmod` map in `config.php` (`lastmodFor()` throws on a missing key), a post `$post->lastmodDate()`, the blog index its newest post. Move a date only for a change a reader would notice.
- `source/index.blade.php` and `404.blade.php` set an explicit `permalink` and `noindex`, and are not in the sitemap.
- Marketing pages declare `ogTitle` and `ogDescription` in `lang/`; articles use their own title and summary.

## JSON-LD

One `@graph` per page, nodes referencing each other by `@id`. Site-wide nodes keep a fixed `@id` everywhere; the rest hang off the canonical.

| Node | Where | `@id` |
| :--- | :--- | :--- |
| `Organization` | every page | `/#organization` |
| `WebSite` | every page | `/#website` |
| `WebPage` | every page (`CollectionPage` for the blog, handbook and guides indexes and the press page, `AboutPage` for team and about) | `<canonical>#webpage` |
| `BreadcrumbList` | more than one crumb (never the homepage) | `<canonical>#breadcrumb` |
| `SoftwareApplication` | homepage, pricing and the product feature pages | `/#software` |
| `BlogPosting` | posts, alongside their `WebPage` | `<canonical>#post` |
| `Article` | handbook articles and guides | `<canonical>#article` |

- The trail comes from `breadcrumbTrail()`, labels from `meta.breadcrumb.*` (kept apart from `nav`: a crumb is read out in a search result).
- `SoftwareApplication` has four offers whose prices come from `plans` in `config.php` as bare numbers. **A price change** is `config.php` plus, in every `lang/` file, `pricing.prices`, `meta.pricing.description` and the discount answer in the pricing FAQ. Never an `aggregateRating`.
- `scripts/links/check.php` resolves values under `JSON_LD_URL_KEYS`; `@id` is deliberately not one.

## Social cards

`source/og/<key>-<locale>.jpg`, 1200x630, JPEG at 88; `handbook-<slug>`, `blog-<slug>` and `guide-<slug>` for articles. Later pages of the blog index share its card; `features` has none.

- **A page's copy is `meta.<key>.ogImage` in `lang/`**: `eyebrow`, `title` (required), `accent`, `description`, `alt`, `background` (in `scripts/og/backgrounds/`, default `filing-cabinet.png`). The English block gives a page its card; a locale missing it fails the build.
- **An article's or post's card comes from its front matter**; a `card` map overrides fields (`card`, not `ogImage`, which would shadow the helper). A description too long is left out and reported.
- **The URL carries a hash of the file** (`?v=879d5b6b`, from `$page->ogImage()`), so a redrawn card arrives under a new URL. Rendering is deterministic.
- **`npm run og`** (`-- pricing`, `-- --locale=fr`): `scripts/og/cards.php` reads the blocks, `pages.mjs` screenshots `page.html` with headless Chrome over DevTools (Node, because PHP runs in a container that cannot see Chrome; set `CHROME` if needed). JPEGs are committed. Run it when copy, template or a background changes.
- **It refuses a bad card**: an asset that did not load, or copy that does not fit. It shrinks the headline (52 to 44px), the description (21 to 17px), the headline again (to 36px), then drops a handbook description. Safe area: headline to x=516, description to x=476, above y=505. A new background shape may need its own.
- A background carries the Monica mark top left and leaves the left half empty; its own labels stay English.
- Fonts: Noto Serif (`scripts/og/fonts/`) and `source/_assets/fonts/Inter-Variable.woff2`. Chinese falls back to Noto Serif CJK SC and keeps its accent upright. Serif, orange and drawing are for the cards only.
- Look at the images: an exit code says nothing about whether a card reads well.

## Dead link checker

`scripts/links/check.php` checks the build output, offline: every `href`, `src`, form action, social tag and JSON-LD URL (own domain included) resolves to a file; fragments name an existing id; canonicals self-reference, hreflang is reciprocal, sitemap and build agree both ways (`noindex` decides sitemap membership); relative URLs are errors. External hosts are counted, not fetched. `#` placeholders are listed with their `config.php` keys and never fail.

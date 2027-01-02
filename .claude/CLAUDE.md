# Monica marketing site: working notes for Claude

Marketing site for **Monica**, the personal CRM. Static [Jigsaw](https://jigsaw.tighten.com) + Tailwind 4 site on the Monica design system, in eight languages (en, fr, de, es, pt, nl, zh, ru). The owner is not a Jigsaw expert: explain Jigsaw-specific choices briefly, and prefer boring, idiomatic Jigsaw.

Details that only matter for some files live in `.claude/rules/` and load when those files are touched: `content.md` (blog, handbook, guides), `seo.md` (head, JSON-LD, social cards, link checker), `imagery.md` (photos, third-party marks, pandas), `root-redirect.md` (Cloudflare), `tools.md` (free tools).

## Working rules

- **Log every change a reader could notice** in `changes.php` (the `/changes` page), time in UTC. The `site-changes` skill says how; it is part of finishing.
- **Git**: a new branch per task off an up to date `main`, named `YYYY-MM-DD-{name}`. Conventional commits. Never mention Claude Code in PRs, comments or issues, and **no AI attribution anywhere** (no `Co-Authored-By`, no `Claude-Session`, no "generated with"), without exception.
- Never test with Claude in Chrome.
- **Writing style**: never a dash (— or -) as punctuation in documentation or READMEs; use periods, commas or parentheses.
- **No new dependencies without asking**, Composer or npm. Anything that seems to need a Worker needs asking first.
- **Marketing copy is the owner's call**: draft it when asked, never rewrite headlines, pricing or claims as a side effect.

## Development

Jigsaw renders Blade to static HTML; PHP never runs in production.

```
npm run dev      # rebuild on change, compile CSS (leave running)
npm run serve    # serve build_local at localhost:8000
npm run build    # production build into build_production/
npm run links    # check build_production/ for dead links
npm test         # Vitest: the converter's engine against golden files
npm run typecheck
npm run test:e2e # Playwright, three browsers, against build_production/ (build first)
```

- **Vite runs before Jigsaw**: templates call `vite('source/_assets/css/main.css')`, which reads the manifest, so a bare `vendor/bin/jigsaw build` fails. `npm run build` runs both itself because the plugin's build step swallows failures (`vite.config.js` removes it on `build`).
- Before claiming a change works, run `npm run build` and check `build_production/`. A missing translation key is a build-time exception.
- **Dead links**: `scripts/links/check.php` runs after every build (`afterBuild` in `bootstrap.php`), against the output. It fails a production build and only warns locally.
- **CI** (`.github/workflows/ci.yml`) runs the build and the three test suites on every PR, publishes each PR to `https://<branch>.marketing-1a2.pages.dev` and `main` as the live site, both uploads of `build_production/`. It writes the preview address into the PR description between `<!-- preview:start -->` and `<!-- preview:end -->`: do not edit that block. Cloudflare's own Git builds are off (no PHP in their image; they published empty sites): never switch them back on.

## Languages

Jigsaw has no locale routing; it lives in `config.php` and the file tree.

- **One directory per locale**, the filename is the slug (`source/fr/tarifs.blade.php`). A page file is front matter (`locale`, `page`) plus an `@extends`; copy, canonical and hreflang follow.
- **Every URL is locale-prefixed**, English included, with translated slugs (`/fr/tarifs/`).
- `/` is answered by Cloudflare redirect rules from `Accept-Language`, never by a page; locally and on previews it falls through to the English stub (`rules/root-redirect.md`).

### Copy

All text is in `lang/<locale>.php`. **Never hard-code a user-visible string**; a new string goes in every `lang/` file. Read it with `$page->t('hero.title')` (dot path, strings or arrays), placeholders `:colon` style: `$page->t('nav.stars', [':count' => $page->starCount])`. `lang/en.php` is the canonical shape; a key missing elsewhere throws during the build. One exception, by the owner's decision: a description in the press catalogue is English until translated, marked `lang="en"` on the page. **Never read a whole `lang/` file** (about 150k tokens each): `scripts/lang/localize.php` lists what a locale is missing and merges translations back (the `translate` skill).

### URLs

| Helper | Returns | Use for |
| :--- | :--- | :--- |
| `$page->localePath('home', 'fr')` | `/fr/` | building block |
| `$page->route('home', 'fr')` | `/fr/` | `href` in markup |
| `$page->absolute('/fr/')` | `https://…/fr/` | canonical, hreflang, og:url, sitemap |

Never build a URL by concatenation, and never wrap `route()` in `absolute()` (it doubled the domain once).

### Adding a page

1. Its key and one slug per locale in `routes` in `config.php`.
2. One Blade file per locale, named after that locale's slug.
3. Its copy in every `lang/` file.
4. Its key in the `lastmod` map (the sitemap throws without it).
5. An `ogImage` block under `meta.<key>` in every `lang/` file, then `npm run og -- <key>`.
6. Its key in a section of `llms` in `config.php` (the `llms-txt` skill; the build throws without it).

### Adding a locale

1. `$locales`, `localeNames`, `ogLocales` in `config.php`, and `languageTags` when the code is not the right tag.
2. A slug on every entry in `routes`.
3. One page file per route under `source/<locale>/`, plus `blog.blade.php` and `blog/feed.blade.xml`.
4. `lang/<locale>.php` translated from `lang/en.php` (this also adds it to the root redirect).
5. `source/_posts_<locale>/` with every post (the sitemap lists every post in every locale).
6. Its flag in `source/_partials/flag.blade.php`.
7. Its cards: `npm run og -- --locale=<locale>`.

German runs about 30% longer than English, French and Portuguese 20%, Chinese much shorter: never pin widths to English labels.

- **Chinese**: URL prefix `zh`, language tag `zh-Hans` (via `languageTags`; `$page->languageTag()` feeds `<html lang>`, hreflang, `inLanguage` and the feed: never print `$page->locale` where a tag is meant). Slugs are the English ones. `readingMinutes()` counts characters at 300 a minute. Copy uses 你, full-width punctuation, and a space between Chinese and Latin words or numbers.
- **Russian**: slugs translated then transliterated (`/ru/tseny/`), tag `ru`. `t()` cannot choose plural forms, so every `:count` string is a label and a number (`Полей: :count`). `readingMinutes()` counts Cyrillic words. Copy uses «вы», «ёлочки», ё; Monica stays in Latin script, undeclined, feminine (`Monica напомнит`).

## The design system is the authority

`source/_assets/css/design-system/` is vendored verbatim from the v3 design system (`monica-design-system-775829c6-137c-4315-9e1b-8644d7459794`, as the homepage design project `61528750-b7ae-43b2-bc45-aefec20d3e15` imports it). **Never edit it**: change the design project and re-sync. `theme.css` (ours) points Tailwind's names at its variables (`--color-text: var(--ink)`), which is what makes dark mode work; a name declared in both must have identical values.

Non-negotiable:

- **Four shadows**: `shadow-panel` (under a card's hairline), `shadow-nav-active` (selected row in a segmented control or sidebar), `shadow-pop` (what genuinely floats: menus, tooltips, popovers, the chat card, the cookie notice, the lightbox, guide screenshots, and the drawn windows lifting off tinted panels on the feature pages) and `shadow-showcase` (the homepage product picture only). Tailwind's stock shadows stay removed. Never coloured, never on hover.
- **No gradients, background imagery or photography.** Flat colour. The exceptions (author and team photos, four demo vault avatars, a few third-party marks, the pandas, the one illustration family) are listed in `rules/imagery.md`; nothing else gets one.
- **Two marketing grounds**: `bg-ground-sage` (homepage agents section) and `bg-ground-cream` (footer, behind the homepage headline), declared at the bottom of `theme.css`. No third. Tinted panels behind drawings are identity colours at 14% (`bg-identity-1/14`), not grounds.
- **Primary actions are near-black** (`--color-primary`). No accent colour: links, focus and selection are near black; `text-accent` resolves to the link colour.
- **Sentence case everywhere.** Uppercase only for 11 to 12px metadata labels, through the `uppercase` utility.
- **No emoji, no exclamation marks, no gamification.**
- **Hover is subtle and additive** (background, border or text colour), never movement, scale, glow or shadow, and never the only route to an action. Exceptions, by the owner's decision: the homepage award popovers pop open (`ease-pop`, off under `motion-reduce`, also on focus), and the features, resources and docs menus open on hover (`data-menu-hover` in `app.js`; click, tap and keyboard still work) with the same `ease-pop` through `starting:`. Nothing else gets that easing.
- **One entrance effect**, by the owner's decision: the homepage's press section rises into place as it scrolls into view (`animate-appear` in `theme.css`, CSS only, off under reduced motion). No other section gets it.
- **Radii**: 6 for a control, 8 for a surface, 4 for small marks. Fully round only for badges, chips and avatars; buttons are never pills.
- **One font, the system stack.** `Inter-Variable.woff2` exists only for the social cards.
- **Every `<img>` has `width` and `height`** (its file's pixels). `loading="lazy"` below the fold; `fetchpriority="high"` only on an LCP image (none today). The header mark is eager, the footer one lazy.
- **Marketing shows the real product.** No mockups, browser chrome, stock or fabricated screenshots. `_partials/home/product.blade.php` draws the product with the app's own classes and the demo vault's content: seven screens (one partial each in `_partials/home/product/`) switched by native radios and `group-has-[#id:checked]`, no JavaScript. Every person's name is a `<label for="mn-screen-profile">` opening Chandler Bing's page. Each screen is one `role="img"` with a label. Animals is drawn but not selectable; a new screen needs a partial, an entry in `$screens` and copy in every `lang/`. People are drawn with `_partials/avatar-initials.blade.php`, never a generated face.

Voice: the reader is *you*; Monica speaks of itself in the third person. Actions are verbs ("Add a relationship"). Relationship direction is a sentence ("Élise is Marc's partner"), never an arrow.

## Tailwind

Stock palette, type scale, radii, fonts and shadows are reset in `theme.css`: **every utility comes from a design token**. A missing class means finding the token and adding it to `@theme`, almost never an arbitrary value.

- Colour utilities keep the design system's spelling: `text-text-secondary`, `bg-surface-subtle`, `border-border-strong`.
- Spacing is 4px (`p-6` is 24px). Marketing rhythm: `py-section-sm lg:py-section`.
- `mn-*` classes are in the `components` layer, so utilities override them. Variants are single dash (`mn-btn-primary`, `mn-btn-secondary`, `mn-btn-ghost`, `mn-btn-small`). An `<a class="mn-btn">` carries `no-underline hover:no-underline`.
- **No `@apply`**: repeated markup becomes a Blade partial.
- **Dark mode** follows the system until the theme button (`_partials/theme-toggle.blade.php`, header and footer) is pressed. `_partials/color-scheme.blade.php` (in the base layout and the 404's own head) sets `.dark` on `<html>` before first paint and handles the click on the document (survives Turbo). `localStorage` key `theme` holds a choice only while it differs from the system. Colour and shadow tokens are `@theme inline`, so a nested `.dark` panel turns dark on its own; `dark:` only follows the class on `<html>`. A colour fixed in both themes is a fixed value in `theme.css`. A night image is two lazy `<img>` (`dark:hidden`, `hidden dark:block`), never a `<picture>` with a `prefers-color-scheme` source.
- A template directory outside `source/` needs an `@source` line at the bottom of `main.css`.
- Class names in `x-bind:class` are literal strings, never concatenated, or the scanner misses them.

## Templates and scripts

- Plain Blade with `@include`, never Blade components (Jigsaw would build `source/components/` into the output). Partials take data through the array: `@include('_partials.icon', ['name' => 'star', 'size' => 16])`. Underscore directories are never written to the build.
- `source/_partials/icon.blade.php` holds the product's glyphs; seven (`chevron-left`, `code`, `download`, `globe`, `panel`, `phone`, `rss`) are drawn on the same grid until the product has its own. An unknown name fails the build. Never a third-party icon library.
- **One script on every page**, `source/_assets/js/app.js`: instant.page, Turbo Drive and Alpine (pricing toggles, calculator and FAQ filters, copy buttons). It is everywhere because Turbo can only intercept a click from a page running it.
- **Turbo swaps `<body>` only.** Links crossing languages carry `data-turbo="false"` (else French copy under `lang="en"`), as must any link or form Turbo has no business handling. Turbo's prefetch serves Turbo visits, instant.page the HTTP cache for full loads: keep both. No `turbo:load` hook re-initialising Alpine (its MutationObserver already sees the swap); the free tools (`rules/tools.md`) and the press page's search, which uses no Alpine, are the exceptions.
- The FAQ, the header menus and the language menu are native `<details>`; `app.js` adds Escape and click-outside to `<details data-menu>`. Ask before reaching for Alpine.
- **Alpine state is server-rendered first** (`<span x-text="plans[period].price">$90</span>`), its copy from `lang/` through one `json_encode` into `x-data`. A control useless without JavaScript carries `js-only`, hidden by a `<noscript>` block in the base layout.
- **The support address is never in the HTML as text**: `_partials/support/email.blade.php` prints `supportEmail` reversed and base64-encoded, `app.js` builds the `mailto:`. Never write it in a template, a `lang/` file or the JSON-LD.
- **Every page has a Markdown copy** (`/fr/tarifs.md`), converted from its built `<main>` by `scripts/markdown/pages.php`: in a template, `data-md-skip` leaves an element out, `data-md-code` turns a drawn terminal into a code block, `data-md-item` turns drawn rows into a list, and `role="img"` becomes its label.
- **Star count**: `bootstrap.php` reads `monicahq/monica` from the GitHub API before the build into `$page->starCount`, **floored** to the thousand (`24k+`). On failure it keeps the fallback in `config.php` and warns. `GITHUB_TOKEN` only lifts the rate limit.

## Where things go

| What | Where |
| :--- | :--- |
| Page shell | `source/_layouts/base.blade.php`, head in `_partials/head.blade.php`, shared with `_layouts/standalone.blade.php` (no header, breadcrumb or footer: the sign-in page) |
| SEO, Open Graph, JSON-LD | `source/_partials/seo.blade.php` |
| Cookie notice | `_partials/cookie-notice.blade.php`; its one cookie (`cookie_notice`) in `cookie-notice-state.blade.php`, inline in the head |
| A page's sections | `source/_partials/<page>/`, one partial per section (homepage in `home/`, feature pages in their own directory, legal pages in `legal/document.blade.php`) |
| Shared drawing pieces | inventory and locations reuse `possessions/` (header, Details, stays); notes, lists and folders reuse `knowledge/` (`note`, `list`, `contents-folder`, `folders`); timeline and reminders reuses `people/life-event`; the FAQ is `_partials/faq` |
| Header menus | features in `site-header.blade.php`, `resources-menu.blade.php`, `docs-menu.blade.php` |
| Blog, handbook, guides | `rules/content.md` |
| Free tools | `rules/tools.md` |
| Press page and the homepage's press section | `_partials/press/`, `_partials/home/press.blade.php`; catalogue in `source/_press/`, read and checked by `scripts/press/catalogue.php` through `$page->press()` (`press-mentions` skill); search in `_assets/js/tools/press/` |
| Copy | `lang/<locale>.php` |
| Routes, helpers, links, locales, prices | `config.php`; production domain in `config.production.php` |
| Hooks (star count, `_redirects`, locale drift, Markdown copies, link check) | `bootstrap.php` |
| `/llms.txt` | `source/llms.blade.txt`, sections in `llms` in `config.php` (`llms-txt` skill) |
| Tokens to Tailwind | `source/_assets/css/theme.css`; entry `main.css`; design system in `design-system/` (do not edit) |
| JS entry | `source/_assets/js/app.js` |
| Images, cards, robots | `source/assets/`, `source/og/`, `source/robots.txt` |

## Pages without a page

- **`features`** is only the prefix feature pages nest under (`features/timeline` is `source/en/features/timeline.blade.php`); `pageless` keeps it out of the sitemap and `_redirects` sends each locale's index to the people page (301). **`tools`** works the same way (302 to the vCard to CSV converter).
- A feature page's breadcrumb is Home then the page, with a parent from `breadcrumbParents` in `config.php` when it goes deeper (details, relationships, timeline, reminders and timeline and reminders under people; inventory, locations, maintenance and loans under possessions; notes, lists and folders under knowledge).
- The privacy page (`privacyFeatures`, the product) and the privacy policy (`privacy`, legal) are separate pages.
- The sign-in page (`signIn`) sends readers to the new Monica (`signIn`, `my.monicahq.com`) or Monica classic (`signInClassic`, `app.monicahq.com`) while both run; it goes away once there is one version.
- The documentation, self-hosting guide, API and MCP references and the changelog live in the application; `links` in `config.php` points at them. A `#` there is a placeholder the link checker lists without failing.

Jigsaw docs: [collections](https://jigsaw.tighten.com/docs/collections/), [site variables](https://jigsaw.tighten.com/docs/site-variables/), [event listeners](https://jigsaw.tighten.com/docs/event-listeners/), [pretty URLs](https://jigsaw.tighten.com/docs/pretty-urls/), [assets](https://jigsaw.tighten.com/docs/compiling-assets/).

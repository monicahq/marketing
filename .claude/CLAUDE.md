# Monica marketing site: working notes for Claude

Marketing site for **Monica**, the personal CRM. Static [Jigsaw](https://jigsaw.tighten.com) + Tailwind 4 site, built on the Monica design system, shipping in eight languages (English, French, German, Spanish, Portuguese, Dutch, Simplified Chinese and Russian).
The owner is not a Jigsaw expert, so explain Jigsaw-specific choices briefly, and prefer boring, idiomatic Jigsaw over clever setups.

## Log every change to the site

Every change a reader of the site could notice needs an entry in `changes.php`, which feeds the `/changes` page, with its time in UTC. The `site-changes` skill says how, and is part of finishing the work.

## Guidelines for Git and GitHub

- You MUST create a new branch when doing a new task, unless stated otherwise, based off of main branch. Make sure main is always up-to-date.
- Branch names MUST be of the format YYYY-MM-DD-{name}.
- You MUST follow conventional commits for commit messages.
- You MUST NOT mention Claude Code in PR descriptions, PR comments, or issue comments.
- You MUST NOT add any AI attribution anywhere. No `Co-Authored-By` trailer, no `Claude-Session` line, no "generated with" footer. This applies to commit messages, PR descriptions, comments, and code comments, with no exceptions.

## Testing locally

- Do not test anything with claude in chrome.

## Writing style

Never use dashes (— or -) as punctuation in documentation or README files. Rephrase sentences using periods, commas, or parentheses instead.

## Development

Jigsaw renders Blade to static HTML. PHP builds the site; it never runs in production.

```
npm run dev      # rebuild on change, compile CSS (leave running)
npm run serve    # serve build_local at localhost:8000
npm run build    # production build into build_production/
npm run links    # check build_production/ for dead links
```

**Vite must run before Jigsaw.** Templates call `vite('source/_assets/css/main.css')`, which reads the manifest, so a bare `vendor/bin/jigsaw build` fails with "The Vite manifest does not exist". The npm scripts handle the ordering. `npm run dev` lets the Jigsaw Vite plugin spawn each rebuild. `npm run build` runs `vite build` and then `vendor/bin/jigsaw build production` itself, because the plugin's own build step swallows a failure and exits 0, which once let CI deploy a half-written site with a green tick; `vite.config.js` removes that step on `build`.

The free tools are TypeScript, tested apart from the build:

```
npm test            # Vitest: the converter's engine, byte for byte against golden files
npm run typecheck   # strict TypeScript over the tools and the tests
npm run test:e2e    # Playwright, three browsers, against build_production/ (build first)
```

CI runs all three on every pull request.

Before claiming a change works, run `npm run build` and check the output in `build_production/`. There is no type checker here, so a missing translation key surfaces as a build-time exception rather than a warning.

### Dead links

`scripts/links/check.php` runs after every build, from an `afterBuild` listener in `bootstrap.php`. It reads the build output rather than the templates, so it sees the URLs a reader actually gets.

It **fails a production build and only warns on a local one**. A page in progress legitimately links to things nobody has written yet, and a watch loop that refuses to rebuild is a watch loop nobody keeps running. Nothing reaches the web without `npm run build`, so that is where it is strict. `.github/workflows/ci.yml` runs a production build on every pull request, which is what turns a dead link into a red cross.

The same workflow publishes every pull request from this repository as a Cloudflare Pages preview, at `https://<branch>.marketing-1a2.pages.dev`, and a push to `main` as the live site. The workflow writes the preview's address, as Cloudflare reports it, at the top of the pull request's description on every push, between `<!-- preview:start -->` and `<!-- preview:end -->` markers, so do not edit that block by hand. Both are uploads of the `build_production/` that GitHub Actions built. Cloudflare's own Git builds are switched off in the dashboard (Settings, Build, Branch control), because a Pages build image has no PHP: they published empty deployments that answered 404 everywhere. Do not switch them back on.

What it checks, all of it against the files on disk and none of it over the network:

- Every `href`, `src`, `form` action, social tag and JSON-LD URL resolves to a file the build wrote. Absolute URLs on our own domain count, so a hand-built canonical is checked like any other link.
- Fragments (`#open-source`) name an id that exists on the page they land on.
- Canonicals are self-referential, hreflang clusters are reciprocal, and the sitemap and the build agree in both directions. `noindex` is what decides whether a page belongs in the sitemap, which is why the root redirect stub and `404.html` are exempt without being special-cased.
- Relative URLs are an error in themselves, because `route()` and `absolute()` never produce one.

Two things it deliberately does **not** do. External hosts are counted and left alone: they are the only URLs that need the network, and the only ones that fail for reasons unrelated to this repository. And `#` placeholders are reported with the `config.php` keys still missing a destination, but never fail anything, because they are a launch checklist rather than a regression.

## How the languages work

Jigsaw has **no locale routing**, so it is built by hand and lives in two places: `config.php` and the file tree.

- **One directory per locale.** `source/en/index.blade.php`, `source/fr/index.blade.php`, and so on. The filename is the slug, so a French pricing page is literally `source/fr/tarifs.blade.php`. Each page file is front matter plus an `@extends`, nothing more.
- **Every page declares `locale` and `page` in its front matter.** Everything else follows: the copy, the canonical URL, the hreflang cluster.
- **Every URL is locale-prefixed, English included** (`/en/`, `/fr/`), and slugs are translated per locale (`/fr/tarifs/`, never `/fr/pricing/`).

### The root

`/` has no page of its own, and it is the only URL here whose answer does not come from a file in the build.

Two Cloudflare redirect rules answer it: they read the `Accept-Language` header, which Cloudflare hands to an expression already parsed and sorted by weight as `http.request.accepted_languages`, and 302 to that reader's language, with `defaultLocale` for anyone whose preference we do not publish. They match **both hostnames the site answers on**, `www.monicahq.com` and the apex, and carry `http.host` into the target, so a reader who came to the apex is answered on the apex. Choosing a language is all they do: sending the apex to `www` is a separate decision about the whole domain, and the root is not where to make it. **[`cloudflare/redirect-rules.json`](../cloudflare/redirect-rules.json) is those rules**, and [`redirect-rules.md`](../cloudflare/redirect-rules.md) beside it explains every clause.

Four things follow, and all four are easy to trip over:

- **Nothing in this project runs server-side, and that is the point.** A Cloudflare Pages Function would read the same header in JavaScript, and was the first shape of this, but every hit on `/` would spend a Workers request and bots hit `/` hardest. A redirect the edge makes from zone configuration costs nothing. That is why there is no `functions/` directory and no `_routes.json`.
- **The deploy applies them**, through `scripts/cloudflare/apply-redirect-rules.sh`, which sends the JSON to the zone and then curls the live root to prove the edge answers with it. **Never edit these rules in the dashboard**: the next deploy would put the file's version back. It touches only its own two rules, does nothing when they already match, and needs two secrets, `CLOUDFLARE_RULES_API_TOKEN` (scoped to `Zone > Single Redirect > Edit`) and `CLOUDFLARE_ZONE_ID`. Missing either one fails the deploy.
- **The rules do not list the languages.** Their expressions carry a `{$languages}` marker and the apply script fills it from `lang/`, so a new locale reaches the root by having a copy file. That makes `lang/` load-bearing, so an `afterBuild` listener in `bootstrap.php` checks it against `$locales` in both directions: a stray `lang/it.php` would put Italian in the rules and send those readers to a page that does not exist.
- **Neither rule runs locally or on a preview.** `npm run serve` is a plain PHP file server and `*.pages.dev` is outside the zone, so `/` falls through to the static stub built from `source/index.blade.php`, which only knows how to reach English. That fall-through is deliberate: a mistyped expression leaves the root on a real page rather than nowhere. Checking the real behaviour means checking the live domain:

  ```sh
  curl -sI -H 'Accept-Language: fr-CA,fr;q=0.9' https://www.monicahq.com/ | grep -i location
  ```

### Copy

All text lives in `lang/<locale>.php`, plain PHP arrays. **Never hard-code a user-visible string in a template.** If you add a string, add it to every `lang/` file.

Read it with `$page->t('hero.title')`, which takes a dot path and returns strings or arrays. Placeholders are `:colon` style: `$page->t('nav.stars', [':count' => $page->starCount])`.

`lang/en.php` is the canonical shape. A key missing from another locale throws during the build, naming the key and the locale, which is the safety net that replaced TypeScript's compile-time check. Never read a whole `lang/` file (each is about 150k tokens): `scripts/lang/localize.php` lists what a locale is missing and merges translations back (the `translate` skill).

### URLs

Three helpers, and the distinction matters:

| Helper | Returns | Use for |
| :--- | :--- | :--- |
| `$page->localePath('home', 'fr')` | `/fr/` | building block |
| `$page->route('home', 'fr')` | `/fr/` | `href` in markup |
| `$page->absolute('/fr/')` | `https://…/fr/` | canonical, hreflang, og:url, sitemap |

**Never build a URL by string concatenation**, and never wrap `route()` in `absolute()`: `route()` is already root-relative, so doing both produced a doubled domain once already.

### Adding a page

1. Add its key and one slug per locale to `routes` in `config.php`.
2. Create one Blade file per locale, named after that locale's slug.
3. Add its copy to every `lang/` file.
4. Add its key to the `lastmod` map in `config.php`. The sitemap throws without it.
5. Give it a social card: an `ogImage` block under `meta.<key>` in every `lang/` file, then `npm run og -- <key>` (see "Social cards").
6. Add its key to a section of `llms` in `config.php`, so it is listed in `/llms.txt`. The build throws without it. The `llms-txt` skill covers this.

### Adding a locale

1. `$locales`, `localeNames` and `ogLocales` in `config.php`, and `languageTags` if the bare code is not the right language tag (as `zh` is not: it is `zh-Hans`).
2. A slug for it on every entry in `routes`.
3. One page file per route under `source/<locale>/`, plus `source/<locale>/blog.blade.php` and `source/<locale>/blog/feed.blade.xml`.
4. Copy `lang/en.php`, translate it. That file is also what puts the language in the root's redirect rules, so there is nothing to do for `/`.
5. A `source/_posts_<locale>/` holding every post. The sitemap lists every post in every locale, so a missing one fails the dead-link check.
6. Its flag in `source/_partials/flag.blade.php`.
7. Draw its social cards with `npm run og -- --locale=<locale>`, once its `lang/` file has every `ogImage` block.

German runs ~30% longer than English, French ~20%, and Portuguese ~20%. Chinese runs much shorter. Don't pin widths to English label lengths.

### Chinese

Simplified Chinese is the one locale whose code does not say enough on its own, and three things follow from it:

- **The URL prefix is `zh`, the language tag is `zh-Hans`.** A bare `zh` lets a browser draw the page with Traditional or Japanese glyph shapes. `languageTags` in `config.php` maps the one locale that needs it, and `$page->languageTag()` is what `<html lang>`, hreflang (in the head, the sitemap and the locale picker), `inLanguage` and the feed read. Never print `$page->locale` where a language tag is meant.
- **Its slugs are the English ones** (`/zh/pricing/`). A slug in Chinese characters is percent-encoded into something unreadable, and pinyin slugs are rare on Chinese sites.
- **`readingMinutes()` counts Chinese characters on their own**, at 300 a minute, because `str_word_count` sees almost nothing in a language without spaces.

The copy addresses the reader as 你, uses full-width punctuation, and puts a space between Chinese and Latin words or numbers (`Monica 是一个开源的个人 CRM`).

### Russian

- **Its slugs are translated and then transliterated** (`/ru/tseny/`, `/ru/vozmozhnosti/`), because a slug in Cyrillic is percent-encoded into something unreadable, and Latin transliteration is what Russian sites do. The language tag is the bare `ru`.
- **A number never needs a plural form.** Russian has three (1 напоминание, 2 напоминания, 5 напоминаний) and `t()` cannot choose between them, so every string with `:count` is phrased as a label and a number (`Полей: :count`, `Время чтения: :count мин`). Keep it that way when adding one.
- **`readingMinutes()` counts Cyrillic words on their own**, because `str_word_count` only knows Latin letters and would put every Russian post at one minute.

The copy addresses the reader as «вы», lowercase, uses «ёлочки» quotes and writes ё. Monica stays in Latin script, is never declined, and takes feminine agreement (`Monica напомнит`).

## The design system is the authority

`source/_assets/css/design-system/` is vendored verbatim from the v3 design system, `monica-design-system-775829c6-137c-4315-9e1b-8644d7459794`, as the homepage design project (`61528750-b7ae-43b2-bc45-aefec20d3e15`) imports it: `tokens/colors.css`, `tokens/typography.css`, `tokens/shape.css`, `tokens/motion.css`, `base.css` and `components.css`. **Do not edit those files.** Change them in the design project and re-sync. `theme.css` (ours) is the bridge that exposes the tokens to Tailwind.

The design system has its own vocabulary (`--ink`, `--body`, `--hairline`, `--card`, `--identity-1`), declared on `:root`. `theme.css` points the site's utility names at it with `var()` (`--color-text: var(--ink)`) instead of copying values, which is what lets dark mode work without a second set of utilities. Where `theme.css` and the design system declare the same name (`--font-sans`, `--text-caption`, `--text-base`, `--radius-xs`, the three shadows), the two values must be identical, because the design system's copy wins.

Non-negotiable rules, in rough order of how often they get broken:

- **Shadows are tokens, and there are four.** `shadow-panel` (one pixel under a card's hairline), `shadow-nav-active` (the selected row in a segmented control or a sidebar), `shadow-pop` (what genuinely floats: a menu, a tooltip, the chat card, and the drawn windows on the templates, details, reminders, timeline, relationships, vaults, sharing, API, privacy, languages, AI memory, personal data management and MCP pages, which lift off their tinted panels, the glyphs on the tinted vignettes of the AI memory page's "everyday life" cards, the cookie notice, the popovers under the award badges on the homepage, a screenshot opened full screen on a feature post, and the screenshots in a guide's body, which float off the page as the Guide Article design draws them) and `shadow-showcase` (ours, the product picture under the homepage headline, and nothing else). Tailwind's stock shadows stay removed. Never a coloured shadow, and never a shadow on hover.
- **No gradients, no background imagery, no photography.** Flat colour only. Two exceptions. Photos of the two of us, by the owner's decision: the blog byline shows the author's photo (`authorAvatar()` in `config.php`, files in `assets/images/authors/`), falling back to initials for anyone without one, and the about page's team section stands a cut-out portrait of each in a flat tinted arch (`_partials/about/team.blade.php`, files in `assets/images/about/`, each with an `@2x` copy for retina screens, WebP with transparency). The product picture on the homepage shows the demo vault's photo avatars for Chandler Bing, Monica Geller, Rachel Green and Ross Geller, as the application does, also by the owner's decision (`_partials/home/product/avatar.blade.php`, files in `assets/images/home/people/`, 80px with an `@2x` copy); everybody else there keeps their initials. The same partial draws the row of faces above the homepage headline (`_partials/home/hero.blade.php`), eagerly, since it is in the first screenful. The AI memory page draws its examples from the same vault through the same partial, so they appear there too (Chandler borrowing a book and the Thanksgiving dinner in `_partials/ai-memory/`). So do the people, details, relationships, timeline and reminders pages, by the owner's decision, wherever their drawings show one of those four (`_partials/people/`, `_partials/details/`, `_partials/relationships/`, `_partials/timeline/`, `_partials/reminders/`). The partial knows each of them by the demo vault's spelling and by `cast` in the page's language, so a drawing may pass either. The other is not ours to flatten: the assistants' own marks on the API page (Claude, OpenAI, Gemini, in `_partials/api/brand.blade.php`) are drawn as each company draws them, Gemini's gradients included. They are inline SVG because OpenAI's is `currentColor` and has to follow dark mode, and they GitHub's mark beside the star count in the header and on the GitHub Trending award badge (`_partials/github-mark.blade.php`), Docker's whale on the Docker Hub award badge (`_partials/docker-mark.blade.php`, from Simple Icons), and the marks of the clients with an MCP setup guide on the AI memory page (`_partials/ai-memory/client-mark.blade.php`: Claude and ChatGPT reuse the API page's marks, and Claude Code, Cursor and Codex come from LobeHub Icons, in `currentColor`, by the owner's decision) are the only third-party marks on the site. **One illustration family**, deliberately: the pandas, at the foot of every page (by day and by night), behind the homepage headline (by day and by night, `_partials/home/product.blade.php`, `assets/images/home/meadow-day.webp` and `meadow-night.webp`), beside the pricing headline (by day and by night, `_partials/pricing/hero.blade.php`, `assets/images/pricing/`), at the end of the team page's mission, where the signature was (the globe from Québec to France, by day and by night, `_partials/team/mission.blade.php`, `assets/images/team/`) on the rule under the blog index heading (`_partials/blog/index.blade.php`, `assets/images/blog-index/garden.webp`) keeping a secret in the cookie notice (`_partials/cookie-notice.blade.php`, `assets/images/cookies/`, with an `@2x` copy), tending its library under the AI memory page's headline and tidying it beside the page's open-source section (by day and by night, `_partials/ai-memory/hero.blade.php` and `open.blade.php`, `assets/images/ai-memory/`, with `@2x` copies), organizing its shelves beside the personal data management page's headline (by day and by night, `_partials/personal-data/hero.blade.php`, `assets/images/personal-data/`, with `@2x` copies) and reading in its archive in the same page's dark ownership band (night only, since that band is dark in both themes, `_partials/personal-data/ownership.blade.php`), at its desk beside the MCP page's headline, its filing cabinet wired to the assistants (by day and by night, `_partials/mcp-server/hero.blade.php`, `assets/images/mcp/`, with `@2x` copies) and looking after its server in the same page's dark self-hosting band (one picture, `_partials/mcp-server/self-hosting.blade.php`), travelling the world under the languages page's headline (one picture for both themes, its background transparent, `_partials/languages/hero.blade.php`, `assets/images/languages/`, with an `@2x` copy), reading beside the handbook's introduction (by day and by night, `_partials/handbook/index.blade.php`, `assets/images/handbook/`, with `@2x` copies), recruiting at the top of the contribute page (light mode only, `_partials/contribute/page.blade.php`, `assets/images/contribute/`, with an `@2x` copy), celebrating on the sign-in page, the young one in its party hat for the new Monica and the grandfather in his armchair for Monica classic (by day and by night, `_partials/sign-in/version.blade.php`, `assets/images/sign-in/`, with `@2x` copies) asleep at its desk under the sales page's headline, asleep in its office chair as the head of sales, eating bamboo as the account executive, asleep in the grass as business development, and building software in the same page's closing argument (by day and by night, `_partials/sales/hero.blade.php`, `team.blade.php` and `why.blade.php`, `assets/images/sales/`, with `@2x` copies) beside the headline of every guide, the two pandas at their garden desk by day and at the signpost by night (one pair for every guide, `_partials/guide/illustration.blade.php`, `assets/images/guides/panda-day.webp` and `panda-night.webp`, with `@2x` copies) turning contact cards into a spreadsheet beside the vCard to CSV converter's headline (by day and by night, `_partials/vcard-to-csv/hero.blade.php`, `assets/images/vcard-to-csv/`, with `@2x` copies) and in the popovers under the four award badges on the homepage, on its throne, at its desk, in its cage and on its whale (by day and by night, `_partials/home/awards/popover.blade.php`, `assets/images/home/panda-throne-*`, `panda-desk-*`, `panda-cage-*` and `panda-whale-*`, with `@2x` copies). The last three are light mode only until they have night versions. Nothing else gets one.
- **Two marketing grounds besides the page**: `bg-ground-sage` behind the homepage's agents section, and `bg-ground-cream` for the footer and behind the homepage headline, where it matches the meadow's sky. They are ours, declared at the bottom of `theme.css` with their dark values. Do not add a third. The tinted panels behind the drawings on the templates, details, reminders, timeline, relationships, vaults, sharing, API, privacy and languages pages are not grounds: each is an identity colour at 14% (`bg-identity-1/14`), so it follows dark mode on its own.
- **Primary actions are near-black** (`--color-primary`). There is no accent colour: links, focus rings and selection are all near black too. `text-accent` still compiles, and resolves to the link colour.
- **Sentence case everywhere**, including buttons, headings and labels. Uppercase only for 11–12px metadata labels, and applied with the `uppercase` utility so translations stay correct.
- **No emoji**, ever. No exclamation marks, no "Awesome!", no gamification.
- **Hover is subtle and additive**: background, border-colour or text-colour change. Never movement, scale, glow or shadow. Hover is never the only route to an action. One exception, by the owner's decision: the popovers under the award badges on the homepage pop open (scale with an overshoot, `ease-pop` in `theme.css`, off under `motion-reduce`). It opens on keyboard focus too. The features, resources and docs menus in the header are the other, also by the owner's decision (the resources menu, `_partials/resources-menu.blade.php`, holds every guide under its topic and the comparisons, while the blog is a plain header link after it; the docs menu, `_partials/docs-menu.blade.php`, groups the handbook, the documentation and contributing; both are built like the features menu): each opens when a mouse rests on it (`data-menu-hover`, handled in `app.js`; a click, a tap and the keyboard still open it) and its panel pops open with the same `ease-pop`, through Tailwind's `starting:` variant. Nothing else gets that easing.
- **Radii are 6 for a control, 8 for a surface, 4 for marks too small for 6.** Fully round is for a badge, a chip and an avatar only. Ordinary buttons are never pills.
- **One font: the system stack.** Nothing is downloaded. `source/_assets/fonts/Inter-Variable.woff2` is still on disk only because the social card template (`scripts/og/page.html`) loads it.
- **Every `<img>` carries `width` and `height`**, its file's own pixels, so the browser reserves the box before the bytes arrive and nothing on the page moves. The CSS still does the sizing; the attributes only supply the ratio.
- **`loading="lazy"` below the fold, `fetchpriority="high"` on nothing but the LCP image.** Today no page has an image as its LCP, so nothing carries the hint. When one does, give it to that one image only: handing it to a second tells the browser nothing. The mark in the header is eager because it is in the first screenful of every page; the one in the footer is lazy because it never is.
- **Marketing shows the real product.** No device mockups, browser chrome, stock photography or fabricated screenshots. `_partials/home/product.blade.php` draws the product with the application's own classes and tokens for exactly this reason, with the demo vault's real content. Its sidebar switches between seven screens (one partial each in `_partials/home/product/`; Groups opens the Central Perk regulars group, which the group's name on Chandler's page opens too) through a group of native radio buttons and `group-has-[#id:checked]`, so it needs no JavaScript. One more, Chandler Bing's contact page, has no sidebar entry: every person's name in the screens is a `<label for="mn-screen-profile">`, so clicking any name opens it, and People stays selected while it is open. Each screen is one `role="img"` with a label, because it is a picture of the interface rather than a working copy. A sidebar entry with no screen yet (Animals) is drawn but not selectable; giving it a screen means a partial, an entry in `$screens`, and its copy in every `lang/` file. People are drawn with `_partials/avatar-initials.blade.php`, never a generated face.

Voice: address the reader as *you*; Monica refers to itself in the third person. Label actions with verbs ("Add a relationship", not "Create relationship entity"). Relationship direction is always a sentence ("Élise is Marc's partner"), never an arrow.

## Tailwind conventions

Tailwind's stock palette, type scale, radii, fonts and shadows are reset to `initial` in `source/_assets/css/theme.css`. **Every utility that exists came from a design token.** If a class you want doesn't exist, the answer is almost never an arbitrary value. Check whether the design system has a token for it, and add it to `@theme` if so.

- Colour utilities keep the design-system spelling: `text-text-secondary`, `bg-surface-subtle`, `border-border-strong`. Verbose, deliberate, traceable.
- Spacing is 4px-based (`--spacing: 4px`), matching `--space-*`. `p-6` is 24px.
- Marketing rhythm: `py-section-sm lg:py-section` (60px to 88px).
- `mn-*` component classes live in Tailwind's `components` layer, so utilities in markup override them. `class="mn-btn mn-btn-primary w-full"` works. The variants are single-dash (`mn-btn-primary`, `mn-btn-secondary`, `mn-btn-ghost`, `mn-btn-small`), as the v3 design system spells them.
- An `<a class="mn-btn">` carries `no-underline hover:no-underline`, so a button never picks up the link underline whatever the base layer decides next.
- **No `@apply`.** Repeated markup becomes a Blade partial, not a new CSS class.
- **Dark mode follows the reader's system setting until they press the theme button**, which sits in the header and in the footer (`_partials/theme-toggle.blade.php`). An inline script in `_partials/color-scheme.blade.php` (included by `_layouts/base.blade.php` and by the 404 page, which has its own head) puts `.dark` on `<html>` before the first paint, from the stored choice or else from `prefers-color-scheme`, and follows the system when it changes. It also handles the button's click, on the document, so it survives Turbo. A choice is stored in `localStorage` (key `theme`) only while it differs from the system setting, so pressing the button back to what the system says returns the page to following the system. The button holds no state: both icons are in the markup and `dark:` decides which one shows, each with its own screen reader label. The design system swaps its own values under `.dark`, and every utility follows because `theme.css` points at them. The colour and shadow tokens are `@theme inline`, so a utility writes the design system's variable itself (`var(--card)`) and resolves it on the element: that is what lets a nested `.dark` (the dark panels on the pricing page) turn just one panel dark. Tailwind's `dark:` variant is redefined in `theme.css` to follow the same class on `<html>` (and only there, so a nested `.dark` panel is not night time), so a `dark:hidden` picture and the colours around it can never disagree. A colour that has to stay the same in both themes (the terminal, the inverse surface) is a fixed value in `theme.css`, not a `var()`. An image that needs a night version is two lazy `<img>`, one `dark:hidden` and one `hidden dark:block`, as the footer meadow does. Never a `<picture>` with a `(prefers-color-scheme: dark)` source: the media query follows the system, not the button, so the picture would disagree with the page around it.
- Tailwind scans Blade through the `@source` lines at the bottom of `main.css`. A new template directory outside `source/` needs adding there or its classes get stripped.

## Templates

Plain Blade with `@include`, not Blade components. Jigsaw's view finder resolves anonymous components under `source/components/`, a directory that would then be built into output, so partials are the safe path.

Partials take data through the `@include` array: `@include('_partials.icon', ['name' => 'star', 'size' => 16])`. Underscore-prefixed directories are never written to the build.

## Where things go

| What                                | Where                                              |
| :---------------------------------- | :------------------------------------------------- |
| Page shell, `<head>`                | `source/_layouts/base.blade.php`; the head itself in `source/_partials/head.blade.php`, shared with `_layouts/standalone.blade.php` (a page with no site header, breadcrumb or footer) |
| SEO, Open Graph, JSON-LD            | `source/_partials/seo.blade.php`                    |
| Cookie notice                       | `source/_partials/cookie-notice.blade.php`; its dismissal (one first-party cookie, `cookie_notice`) in `cookie-notice-state.blade.php`, inline in the head |
| Homepage sections                   | `source/_partials/home/`                            |
| People page                         | `source/_partials/people/`, one partial per section; the FAQ is the shared `_partials/faq` |
| Inventory page                      | `source/_partials/inventory/`, one partial per section; reuses the possessions page's header and Details partials |
| Possessions page                    | `source/_partials/possessions/`, one partial per section; the possession header and its Details panel in `header.blade.php` and `fields.blade.php`, a possession's current location and its stays in `kept-now.blade.php` and `stay.blade.php` |
| Locations page                      | `source/_partials/locations/`, one partial per section; a row of the locations tree in settings in `tree-row.blade.php`; reuses the possessions page's header, Details and stay partials |
| Knowledge page                      | `source/_partials/knowledge/`, one partial per section; the column of folders beside every Knowledge screen in `folders.blade.php`. Its drawings hold the demo vault's own Knowledge, plus the water shutoff note and the paint list in Home |
| Notes page                          | `source/_partials/notes/`, one partial per section; draws the knowledge page's Water shutoff note and Home folder from `knowledge.note` and `knowledge.home`, through `_partials/knowledge/note.blade.php` and `contents-folder.blade.php`, which the knowledge page uses too |
| Lists page                          | `source/_partials/lists/`, one partial per section; draws the knowledge page's paint list (`knowledge.list`) and the locations page's paperback (`locations.book`); a Knowledge list in `_partials/knowledge/list.blade.php`, which the knowledge page uses too |
| Folders page                        | `source/_partials/folders/`, one partial per section; draws the knowledge page's folders, Home folder and paint list, through the shared `_partials/knowledge/` pieces (the folder column takes an open actions menu, the contents folder a compact layout) |
| Maintenance and loans page          | `source/_partials/maintenance-loans/`, one partial per section; a maintenance record in `record.blade.php`, a row of a possession's loans in `loan.blade.php`, the top of the Loans section while it is lent in `active.blade.php`; reuses the possessions page's header |
| Timeline and reminders page         | `source/_partials/timeline-reminders/`, one partial per section; its life events reuse `_partials/people/life-event` |
| Templates page                      | `source/_partials/templates/`, one partial per section |
| Details page                        | `source/_partials/details/`, one partial per section |
| Reminders page                      | `source/_partials/reminders/`, one partial per section |
| Timeline page                       | `source/_partials/timeline/`, one partial per section |
| Relationships page                  | `source/_partials/relationships/`, one partial per section |
| Vaults page                         | `source/_partials/vaults/`, one partial per section |
| Sharing page                        | `source/_partials/sharing/`, one partial per section |
| API and MCP page                    | `source/_partials/api/`, one partial per section; the assistants' marks in `api/brand.blade.php` |
| Privacy page (the feature, not the policy) | `source/_partials/privacy-features/`, one partial per section |
| Languages page                      | `source/_partials/languages/`, one partial per section |
| AI memory page                      | `source/_partials/ai-memory/`, one partial per section |
| Personal data management page       | `source/_partials/personal-data/`, one partial per section; the small product drawings in `screen.blade.php` |
| MCP server page                     | `source/_partials/mcp-server/`, one partial per section; the copyable endpoint in `code.blade.php` |
| Handbook                            | articles in `source/_handbook_<locale>/` (Markdown), frame in `source/_layouts/handbook.blade.php` and `handbook-article.blade.php`, index and contents in `source/_partials/handbook/` |
| About page                          | `source/_partials/about/`, one partial per section; the portraits in `assets/images/about/`, the small photos are the blog's author photos |
| Shared partials (icon, flag, header)| `source/_partials/`                                 |
| Header menus                        | the features menu in `source/_partials/site-header.blade.php`, the resources menu in `resources-menu.blade.php`, the docs menu in `docs-menu.blade.php` |
| Locale pages                        | `source/<locale>/`                                  |
| Blog posts                          | `source/_posts_<locale>/` (Markdown), images in `source/assets/images/blog/` |
| Guides                              | articles in `source/_guides_<locale>/` (Markdown), frame in `source/_layouts/guide.blade.php`, its body cut into sections by `guideSections()` in `config.php`, index, contents and illustration in `source/_partials/guide/`, screenshots in `source/assets/images/guides/<slug>/` |
| Blog templates                      | `source/_layouts/post.blade.php`, `source/_partials/blog/` |
| Blog post body styling              | `source/_assets/css/prose.css`                      |
| Blog RSS feed                       | `source/_partials/blog/feed.blade.php`, `source/<locale>/blog/feed.blade.xml` |
| Support page                        | `source/_partials/support/`, address and doc links in `config.php` |
| Sales page                          | `source/_partials/sales/`, one partial per section; the homepage's "Contact sales" button and the footer link land on it |
| Sign-in page                        | `source/_partials/sign-in/`, on `_layouts/standalone`; one column per version in `version.blade.php`, the two sign-in URLs are `signIn` and `signInClassic` in `links` in `config.php` |
| Terms and privacy policy            | `source/_partials/legal/document.blade.php`, copy in `lang/<locale>.php` |
| vCard to CSV converter (free tool)  | markup in `source/_partials/vcard-to-csv/`, code in `source/_assets/js/tools/` (see its README), copy under `vcardToCsv` in `lang/`, tests in `tests/` |
| CSV to vCard converter (free tool)  | markup in `source/_partials/csv-to-vcard/`, code in `source/_assets/js/tools/csv-to-vcard/` and the shared `contact-engine/`, copy under `csvToVcard` in `lang/`, tests in `tests/` |
| vCard viewer (free tool)            | markup in `source/_partials/vcard-viewer/`, code in `source/_assets/js/tools/vcard-viewer/` and `contact-engine/viewer/`, copy under `vcardViewer` in `lang/`, samples `source/assets/tools/viewer-*.vcf`, tests in `tests/` |
| vCard merger (free tool)            | markup in `source/_partials/vcard-merger/`, code in `source/_assets/js/tools/vcard-merger/` and `contact-engine/merger/`, copy under `vcardMerger` in `lang/`, samples `source/assets/tools/merger-*.vcf`, tests in `tests/` |
| Copy                                | `lang/<locale>.php`                                 |
| Routes, helpers, links, locales     | `config.php`                                        |
| Production domain                   | `config.production.php`                             |
| Root language redirect              | `cloudflare/redirect-rules.json`, applied by `scripts/cloudflare/apply-redirect-rules.sh` |
| Star count fetch                    | `bootstrap.php`                                     |
| `/llms.txt` for language models     | `source/llms.blade.txt`, sections in `llms` in `config.php`; see the `llms-txt` skill |
| Dead link checking                  | `scripts/links/check.php`, wired up in `bootstrap.php` |
| Locale drift check                  | `bootstrap.php`, against `cloudflare/redirect-rules.json` |
| Design tokens to Tailwind           | `source/_assets/css/theme.css`                      |
| Vendored design system              | `source/_assets/css/design-system/` (do not edit)   |
| Compiled CSS entry                  | `source/_assets/css/main.css`                       |
| Compiled JS entry                   | `source/_assets/js/app.js`                          |
| Icons                               | `source/_partials/icon.blade.php`, the product's own glyphs |
| Avatars (initials)                  | `source/_partials/avatar-initials.blade.php`        |
| Images, OG cards, robots.txt        | `source/assets/`, `source/og/`, `source/robots.txt` |

## SEO and social cards

`source/_partials/seo.blade.php` owns the whole head: title, description, canonical, robots, hreflang, Open Graph, Twitter card and JSON-LD. **A new page gets all of it by extending `_layouts.base` with `locale` and `page` front matter.** Never hand-write a meta tag in a page.

- Every crawler-facing URL is absolute, built from `baseUrl` in `config.production.php`. If the domain changes, that is the first edit, plus the hard-coded line in `source/robots.txt` and the two hostnames in both expressions in `cloudflare/redirect-rules.json`. A production build fails until that third one is done, and the deploy applies it.
- hreflang is emitted for every locale **including the current one**. Reciprocity is what makes the cluster credible.
- `og:locale` needs `language_TERRITORY` (`fr_FR`), from `ogLocales`. hreflang uses the bare code, so the two differ on purpose.
- `source/sitemap.blade.xml` builds the sitemap by walking `routes` and `locales`, with `xhtml:link` hreflang annotations. It is named `.blade.xml` so Jigsaw writes `sitemap.xml` rather than `sitemap.html`. Its XML declaration is echoed as a string, because a literal `<?xml` would be parsed as a PHP open tag.
- **`lastmod` is hand-kept, never the build date.** Three sources, one per family of URL: an ordinary page reads the `lastmod` map in `config.php` (via `$page->lastmodFor($key)`, which throws on a key with no entry), a post reads `$post->lastmodDate()`, and a page of the blog index reads the newest post it lists. Nothing derives it from a file's mtime or from the deploy, because a sitemap that claims every page changed on every deploy teaches a crawler to ignore the field. Move a date when the copy changes in a way a reader would notice, not for a refactor behind identical text.
- `source/index.blade.php` and `source/404.blade.php` both set an explicit `permalink`, because pretty URLs would otherwise write them to `index/index.html` and `404/index.html`. Both carry `noindex`, and neither is in the sitemap.

Marketing pages declare explicit `ogTitle` and `ogDescription` in their locale dictionaries. Articles use their editorial title and summary for social previews. `npm run build` also runs `scripts/seo/check.php`; `npm run seo:report` exports the rendered SEO sheets to `docs/seo/`. See [the SEO reference](../docs/seo/README.md) for the editorial choices and regeneration workflow.

### The JSON-LD graph

One `@graph` per page, whose nodes reference each other by `@id` instead of repeating themselves. Two of them are site-wide and keep a fixed `@id` on every page in every locale (`/#organization`, `/#website`), so a crawler reading fifty pages sees one organisation rather than fifty. The rest are per page and hang their `@id` off the canonical, which is unique by construction.

| Node | Where | `@id` |
| :--- | :--- | :--- |
| `Organization` | every page | `/#organization` |
| `WebSite` | every page | `/#website` |
| `WebPage` | every page | `<canonical>#webpage` |
| `BreadcrumbList` | any page with more than one crumb | `<canonical>#breadcrumb` |
| `SoftwareApplication` | homepage, pricing, the people, details, timeline and reminders, possessions, inventory, locations, maintenance and loans, knowledge, notes, lists and folders pages and product landing pages | `/#software` |
| `BlogPosting` | posts | `<canonical>#post` |
| `Article` | handbook articles and guides | `<canonical>#article` |

- **The `WebPage` type is chosen per page**: `CollectionPage` for the blog, handbook and guides indexes, `AboutPage` for the team and about pages, `WebPage` for everything else including a post, which carries its `BlogPosting` alongside rather than instead.
- **The breadcrumb trail is built from the route key**, and its labels are `meta.breadcrumb.*` in `lang/`, one per route key, kept apart from `nav` because a nav label is written to be scanned and a crumb is read out in a search result. The homepage gets no trail: a single crumb states that the root is the root.
- **`SoftwareApplication` is on the homepage, pricing and the people, details, timeline and reminders, possessions, inventory, locations, maintenance and loans, knowledge, notes, lists, folders, personal data, AI memory and MCP product landing pages.** Its four offers (monthly, yearly, lifetime, self-hosted) read their prices from `plans` in `config.php`, as bare numbers, because a crawler wants `9.00` and `USD` while a reader wants `$9`. Keep structured offers and displayed prices consistent, so **a price change is an edit in `config.php` and, in every `lang/` file, an edit to `pricing.prices`, to `meta.pricing.description` (which names the prices in prose), and to the discount answer in the pricing FAQ (which quotes twelve monthly payments).** No `aggregateRating`: there is no review data, and inventing one is the fastest way to a manual action.
- `scripts/links/check.php` resolves JSON-LD values under the keys in `JSON_LD_URL_KEYS`, which is what checks every breadcrumb `item`. `@id` is deliberately not in that list: it is an identifier spelled like a URL and is never meant to resolve.

### Social cards

Every page has a social card of its own, `source/og/<key>-<locale>.jpg`, 1200x630, JPEG at quality 88, and so do every handbook article and every blog post, `source/og/handbook-<slug>-<locale>.jpg` and `source/og/blog-<slug>-<locale>.jpg`. The later pages of the blog index share its first page's card. `features` has no page and so no card.

- **The copy is a `meta.<key>.ogImage` block in `lang/<locale>.php`**, and nowhere else: `eyebrow` (the orange uppercase line), `title`, `accent` (the italic orange line under it), `description`, `alt` and `background` (a file in `scripts/og/backgrounds/`, `filing-cabinet.png` when left out). Only `title` is required. Without `alt`, the image is described by the words written on it; give one when the picture says more than its text. Keep each field short: the copy shares the card with a drawing.
- **A handbook article's or a post's card comes from its own front matter**, so there is nothing to add to `lang/`: the eyebrow is the article's section (`handbook.sections.*`) or, for a post, the blog card's eyebrow and the year it was published; its `title` is the headline and its `description` the line under it. A `card` map in the front matter overrides any of those fields (`card: {title: Shorter title}`). It is `card`, not `ogImage`, because a front matter key shadows the helper of the same name. A description too long for the card is left out, and the script says which.
- **A card's URL carries a hash of its file** (`/og/pricing-fr.jpg?v=879d5b6b`), added by `$page->ogImage()`. Social platforms keep an image by its URL for weeks whatever the headers say, so a redrawn card has to arrive under a new URL, and an unchanged one keeps its URL. Rendering is deterministic (the same copy gives the same bytes), so `npm run og` only moves the hashes of cards that actually changed. Nothing to purge on Cloudflare: each Pages deploy does that. A link already shared keeps its old preview until the platform re-reads the page (Facebook's Sharing Debugger and LinkedIn's Post Inspector force it).
- **The English block is what gives a page a card.** `$page->ogImage()` in `config.php` checks `lang/en.php`, then reads the locale's block through `t()`, so a card missing from one language fails the build instead of falling back. `seo.blade.php` reads `og:image`, its type and its alt from that helper, and so does the JSON-LD.
- **`npm run og` draws them**: `npm run og -- pricing` for one page, `npm run og -- --locale=fr` for one language. `scripts/og/cards.php` reads the blocks from `lang/`, and `scripts/og/pages.mjs` writes each into `scripts/og/page.html` and screenshots it with one headless Chrome, driven over its DevTools protocol, so there is no dependency to install. It is Node rather than PHP because PHP runs in a container here that cannot see Chrome; set `CHROME` if it is somewhere unusual. The JPEGs are committed, so the build and CI never need a browser. **Run it whenever a card's copy, the template or a background changes, and commit the JPEGs.** A new page or a new locale needs its cards drawn too, or the dead-link check fails the build.
- **The script refuses a bad card** rather than writing it: a font or background that did not load, or copy that does not fit. The template shrinks the headline (52px down to 44px), then the description (21px down to 17px), then the headline again (down to 36px), then leaves out a handbook article's description (which stops at 19px rather than 17px) and gives its headline its full size back, until the copy fits its safe area, which follows the filing cabinet drawing: the headline stops at x=516, the description at x=476, and the block ends above y=505, where the rocks begin. A new background with a different shape may need its own safe area.
- **A background carries the Monica mark itself**, top left, and leaves the left half empty. The template writes nothing over the mark. The illustration's own labels (Contacts, Notes, Memories) are part of the drawing and stay English in every locale.
- **Two fonts, both in the repository:** Noto Serif for the headline (`scripts/og/fonts/`, OFL), and the Inter file in `source/_assets/fonts/`. Chinese falls back to Noto Serif CJK SC from the system and keeps its accent upright, because a slanted CJK glyph is a forgery. The serif, the orange and the drawing are for the cards alone, by the owner's decision; the site itself keeps one font and no accent colour.
- Chrome fails a missing file silently, so `page.html` resolves its assets by relative path from `scripts/og/` and reports back whether they loaded; the script stops on one that did not. Still look at the images: an exit code says nothing about whether a card reads well.

Giving a new page its card: add the `ogImage` block under `meta.<key>` in every `lang/` file, run `npm run og -- <key>`, look at the eight JPEGs, then `npm run build` and `npm run seo:report`.

## Star count

`bootstrap.php` reads `monicahq/monica` from the GitHub API in a `beforeBuild` listener and writes `starCount` into config, so templates use `$page->starCount`. It floors to the nearest thousand, so 24,956 renders as `24k+`. **Floor, never round**: the `+` promises at least that many.

Failures keep the fallback in `config.php` and print a warning rather than breaking the build. `GITHUB_TOKEN` is read from the environment and only lifts the 60-per-hour unauthenticated rate limit.

## Other conventions

- **Static by default.** Jigsaw outputs files. Nothing runs server-side in production, and the root's language redirect stays that way on purpose: it is zone configuration rather than a Worker, because a Worker would bill a request for every hit on `/`. See "The root" above. Anything that seems to need a Worker needs asking about first.
- **One script, on every page.** `source/_assets/js/app.js` loads three things: [instant.page](https://instant.page) (prefetch on hover), [Turbo Drive](https://turbo.hotwired.dev) (swap `<body>` instead of reloading the document), and [Alpine](https://alpinejs.dev) (the billing toggle on the pricing page and on the homepage, the pricing page's calculator and FAQ filters, and the copy buttons on the blog, the handbook and the MCP page, and nothing else). It is on every page because Turbo can only intercept a click from a page already running it, so a page without it is a dead end.
- **Turbo swaps `<body>` and leaves `<head>` and `<html>` alone.** Anything that has to change with the page and lives outside `<body>` will not. That is why the locale picker's links carry `data-turbo="false"`: a Turbo visit across languages would serve French copy in a document still declaring `lang="en"`. Add it to any link or form Turbo has no business handling, such as one posting to somebody else's endpoint.
- **Both prefetchers are on, and they are not interchangeable.** Turbo's own prefetch (on by default since Turbo 8) holds the in-flight fetch in its cache and swaps it into the visit on click, so it is the only one a Turbo visit can consume. instant.page issues `<link rel="prefetch">`, which warms the HTTP cache that an ordinary browser navigation reads, which is what the `data-turbo="false"` locale links do. Turning either off leaves one class of link fetching on click.
- **No `turbo:load` hook re-initialising Alpine.** Turbo replaces the whole `<body>`, which Alpine's own MutationObserver already sees; calling `Alpine.initTree` on top would bind every directive twice. A setup using Turbo's morph refreshes would need the hook, because morph patches nodes in place. The exceptions are the four free tools, whose code is not in `app.js`: each section is `x-ignore` (with `data-vcard-converter`, `data-csv-converter`, `data-vcard-viewer` or `data-vcard-merger`) until `app.js` has imported its controller on `turbo:load`, then handed to `Alpine.initTree` once. That keeps its code off every other page.
- **The support address is never in the HTML as text.** `supportEmail` in `config.php` is printed by `_partials/support/email.blade.php` reversed and base64-encoded in `data-email`, and `app.js` turns it into a `mailto:` link on `turbo:load`. Without JavaScript the address is still readable, written backwards and drawn the right way round by `unicode-bidi: bidi-override`. Never write the address into a template or a `lang/` file, and leave it out of the JSON-LD.
- The FAQ, the features, resources and docs menus in the header and the language menu are native `<details>` and must stay that way. `app.js` adds the one thing `<details>` cannot do, closing on Escape or a click elsewhere, to any `<details data-menu>`. Reach for Alpine only when a native element genuinely cannot do the job, and ask first.
- **Anything Alpine touches is server-rendered in its default state first.** Bind with `x-text` wrapped around real content (`<span x-text="plans[period].price">$90</span>`), never an empty element filled in on load. A control that does nothing without Alpine carries `js-only`, which `_layouts/base.blade.php` hides inside a `<noscript>` block, so a reader without JavaScript is not offered a dead button.
- Alpine state comes from `lang/` through one `json_encode` into `x-data`, so copy never gets hard-coded into an expression. Blade escapes the quotes and the browser decodes them; see `_partials/pricing/plans.blade.php`.
- Class names inside `x-bind:class` are literal strings in the template, so Tailwind's scanner finds them. Building one by concatenation makes it invisible to the scanner and the class silently vanishes from the stylesheet.
- **No new dependencies without asking**, Composer or npm.
- **Marketing copy is the owner's call.** Draft it when asked, but don't rewrite existing headlines, pricing or product claims as a side effect of an unrelated change.

## Known gaps

The homepage, pricing, the team page, the about page (route key `about`, linked from the footer's company column), the support page (route key `support`, also in the footer's company column), the blog and the two legal pages exist. So does the sign-in page (route key `signIn`, at `/en/sign-in/`, which the header's sign-in button opens): while the new Monica (`my.monicahq.com`) and Monica classic (`app.monicahq.com`) run side by side with separate accounts, it sends each reader to the right sign-in form. It is the one page on `_layouts/standalone`, with its own small header and footer instead of the site's, and it goes away, or back to a plain link, once there is a single version. The people page ("Remember the person, not just the phone number", route key `people`, at `/en/features/people/`, which the header's People heading opens) leads on to the details, relationships, timeline and AI memory pages; it links on to the possessions and knowledge pages. The timeline and reminders page ("Keep the moments. Remember the next one.", route key `timelineReminders`, at `/en/features/timeline-and-reminders/`, which the header's "Timeline & reminders" item opens) is a short page that sends readers on to the timeline and reminders pages. The possessions page ("Know your things a little better.", route key `possessions`, at `/en/features/possessions/`, which the header's "Possessions" heading opens) hangs straight off the homepage; it links on to the knowledge page ("Keep what you know somewhere you can find it.", route key `knowledge`, at `/en/features/knowledge/`, which the header's Knowledge heading opens), and on to the notes page ("Leave a useful note for later.", route key `notes`, at `/en/features/notes/`, under it in the breadcrumb, which the header's Notes item opens); and on to the lists page ("Some things make more sense in a list.", route key `lists`, at `/en/features/lists/`, also under it, which the header's Lists item opens), and on to the folders page ("Give useful information a place you will recognise.", route key `folders`, at `/en/features/folders/`, also under it, which the header's "Folders & organisation" item opens). The inventory page ("Keep an inventory that fits your things.", route key `inventory`, at `/en/features/inventory/`, which the header's "Inventory & tags" item opens) and the locations page ("“Somewhere safe” could use an address.", route key `locations`, at `/en/features/locations/`, which the header's "Locations" item opens) and the maintenance and loans page ("Keep the history with the thing.", route key `maintenanceLoans`, at `/en/features/maintenance-and-loans/`, which the header's "Maintenance & loans" item opens) sit under it. The templates page ("Your contacts, your way", route key `templates`) the details page ("Remember the details that matter", route key `details`), the reminders page ("Remember to reach out", route key `reminders`), the timeline page ("Keep the moments worth remembering", route key `timeline`), the relationships page ("Understand how people are connected", route key `relationships`), the vaults page ("A place for each part of your life", route key `vaults`), the sharing page ("Share only what you choose", route key `sharing`) the API and MCP page ("Your contacts, connected to your tools", route key `api`) the privacy page ("Personal details deserve a private place", route key `privacyFeatures`, at `/en/features/privacy/`) and the languages page ("Your language. Their names.", route key `languages`) exist too. The privacy page is about the product; the privacy policy is the legal document under route key `privacy`, and the two are separate pages. The documentation, the self-hosting guide, the API and MCP references and the changelog live in the application (`my.monicahq.com/docs`, `my.monicahq.com/changelog`), and `links` in `config.php` points at them. A link still waiting for its destination is a `#` placeholder there, which the dead link checker lists without failing.

`source/_partials/icon.blade.php` holds the product's own glyphs, copied from the v3 design system. Seven (`chevron-left`, `code`, `download`, `globe`, `panel`, `phone`, `rss`) have no product glyph and are drawn on the same grid; replace them if the product ever draws its own. An unknown name fails the build. Never substitute a third-party icon library; §9.1 of the specification forbids it.

## The blog

`/en/blog/`, ten posts a page, plus a page per post. The 43 posts are Markdown, one file per post per language: most were imported from the old site, and the newest are the rebuild series.

**One collection per locale.** The bodies are translated, so a post is a different file in every language: `source/_posts_en/`, `source/_posts_fr/`, and so on, read by the `posts_en`, `posts_fr`, ... collections that `config.php` builds by looping over `$locales`. Everything else about them (sort order, the helpers) comes from one shared `$postSettings` array, so it cannot drift between languages. One collection per language rather than one with a `locale` field, so the French index lists French posts without filtering a pile of 344 items.

`locale` is a collection setting, so it is stated once per language rather than 39 times, and `$page->locale` is set before `_layouts/post.blade.php` runs. That is what `t()`, the `<html lang>` attribute, the canonical and the hreflang cluster read, and none of them has to know a collection is involved.

**A template that needs the archive names it from the locale**: `$posts = ${'posts_' . $page->lang()}`, in `_layouts/post.blade.php` (for the previous and next post, drawn by `_partials/blog/pager.blade.php`), `_partials/blog/index.blade.php` and `_partials/blog/feed.blade.php`. The sitemap deliberately uses `$posts_en`: slugs are identical across languages, so the English archive is the list of slugs, and a translation missing from one locale becomes a dead-link failure rather than a silent gap.

**The slug does not change between languages.** `/de/blog/life-events/` is the German page. Only `title` and `description` are translated in the front matter; the slug, the date and the author are the same fact in every language's file. That is what lets one `postPath()` serve the canonical, the hreflang cluster, the sitemap and the feed without a per-locale slug table.

**URLs go through `canonicalPath()`.** Three shapes live behind it: an ordinary page named by its route key, the blog index, and a post. The canonical, the hreflang cluster, the sitemap and the dead-link checker all call it, so they cannot drift apart. `blogPath($locale)` and `postPath($slug, $locale)` are the two building blocks.

**The index is one list, not pages.** Each locale index (`source/<locale>/blog.blade.php`) is front matter and an `@include`, with no `pagination` block, so Jigsaw writes one page per language. `_partials/blog/index.blade.php` draws every post of the language, newest first, through `blogArchive()` in `config.php`: one group per calendar month for the build month and the five before it (months with no post are left out), then one "Older posts" group, whose rows carry their year. A row (`_partials/blog/archive-group.blade.php`) is the short date, the full title and the reading time, in one link; month names and date patterns are `blog.months`, `blog.monthsShort`, `blog.monthHeading`, `blog.shortDate` and `blog.shortDateYear` in `lang/`. The window moves at the first deploy after a month turns. The old `/<locale>/blog/page/N/` URLs are gone from the build, and a splat rule per language in `_redirects` (`bootstrap.php`) sends them to the index with a 301. `scripts/seo/check.php` fails a build where a language's index lists fewer rows than it has posts.

**Dates are timestamps.** YAML reads an unquoted `date: 2018-10-12` as a date and hands it back as ten digits, so anything that displays a date or gives one to a crawler calls `$post->isoDate()`. `readingMinutes()` and `authorInitials()` are collection helpers alongside it.

**`updated` is the one fact about a post that may differ between languages.** It is optional front matter, it feeds `$post->lastmodDate()` and through it the sitemap's `lastmod`, and it falls back to `date` because a post nobody has touched was last modified when it was published. Per locale on purpose: the slug and the date are the same fact in every language, but a French translation corrected on its own should say so without moving the others. Set it only for a change a reader would notice.

**Images go through `bodyHtml()`, never `getContent()`.** It is the rendered Markdown with every `<img>` given its intrinsic `width` and `height` (read off the file with `getimagesize()` at build time), plus `loading="lazy"` and `decoding="async"`. `![alt](src)` is all an author can write, so the alternative is raw `<img>` tags in 344 Markdown files repeating numbers that are already facts about the files on disk. Both the post page and the index card render through it, and `feedContent()` is built on top of it. Lazy on all of them without exception: every image in this collection is inside a post body, under a title, a lede and a byline, and the index carries ten whole posts at once.

**Alt text is per locale and describes the screenshot.** It lives in the Markdown, so it is translated with the body. Say what the screen shows and what state it is in ("the life events tab on a contact, empty, offering to add the first one"), not what the file is. `![image]` is not alt text.

`.mn-prose` in `source/_assets/css/prose.css` styles the rendered Markdown. It is the one place on the site that styles by element rather than by class, because the markup is generated and there is nothing to hang a utility on. Nothing else belongs in that file.

**A post's fenced code is coloured at build time**, by `scrivo/highlight.php` through `$highlightCode` in `config.php`, which `bodyHtml()` calls: it writes `hljs-*` classes, and `prose.css` colours them with tokens that change under `.dark` (never the identity colours, which do not, and fall under AA on the dark block). A fence with no language, or one the library does not know (`text`, `csv`), stays plain. Nothing runs in the browser, and the Markdown copy never sees a span. The handbook and the guides keep plain blocks.

**The feed** is RSS 2.0 at `/<locale>/blog/feed.xml`, the 20 newest posts with their full bodies. `feedContent()` rewrites every `src` and `href` to an absolute URL first, because a feed is read on someone else's host and root-relative markup resolves against that host instead of ours. `rfcDate()` exists because RSS accepts only RFC 2822 dates. `lastBuildDate` is the newest post's date rather than the build's, so rebuilding the site does not tell every reader the feed changed.

**Every post is also published as Markdown**, next to its page (`/fr/blog/life-events.md`), by Jigsaw's own `output_markdown` setting in `$postSettings`. Being a collection setting, it reaches every post in every locale with nothing to add to a post. Each post's head links to its file (`rel="alternate" type="text/markdown"` in `seo.blade.php`), so the dead-link check fails a production build where a post lost its Markdown, and `/llms.txt` lists the posts by their Markdown files, as it does the handbook's articles. Every other page gets its copy from the built HTML: an `afterBuild` listener runs `scripts/markdown/pages.php`, which converts each page's innermost `<main>` with `league/html-to-markdown` and writes it beside the page (`/fr/tarifs.md`, and `/fr.md` for a home page). Navigation, sidebars (`<aside>`), controls and icons are left out, a drawing of the interface (`role="img"`) becomes its label, and an FAQ question is set in bold. Three attributes steer the rest from a template: `data-md-skip` leaves an element out, `data-md-code` turns a terminal drawn in `<div>`s into a code block (one line per child), and `data-md-item` turns sibling elements drawn as a list into one. The file's docblock lists every rule. The `.md` files are served as `text/plain` by `cloudflare/_headers` (copied to the root of the build by `bootstrap.php`), because a browser downloads `text/markdown` rather than showing it. `$page->markdownPath()` says where any page's copy is; the head's `text/markdown` alternate and the "View as Markdown" link under the footer's copyright both read it, and the dead-link check is what fails a build where a page lost its copy. Jigsaw cuts a slug at its last dot when it names the file (`v0.2.0` becomes `v0.2.md`), so an `afterBuild` listener in `bootstrap.php` moves those back to their full slug before the check runs.

Autodiscovery (`rel="alternate" type="application/rss+xml"`) is in `_layouts/base.blade.php`, so it is on every page rather than only the blog: the page someone is on when they decide to subscribe is rarely the index. It points at the current locale's feed. That is safe under Turbo for the same reason `<html lang>` is: the link is identical across a locale, and crossing locales is a full page load because the locale picker carries `data-turbo="false"`.

**`outdated: true` marks a post that no longer describes Monica** (the mobile apps, Chandler, old roadmaps). `_layouts/post.blade.php` then shows `_partials/blog/outdated-notice.blade.php` above the body, a warning notice naming the year the post was written, with its copy under `blog.outdated` in `lang/`. Set it in every locale's file of the post, and leave `date` and `updated` alone: flagging a post is not a change to it, so its `lastmod` must not move.

**A post about a feature that just shipped carries `category: feature`**, the only category there is (the two the old site used were dropped on import). It is listed with every other post, in date order, and the layout gives it more: a "New feature" badge beside its date, its main screenshot (`screenshot` in the front matter) above the body, numbered circles on the steps (`.mn-prose-feature ol` in `prose.css`), and under the body the useful links (`docs`, `pullRequest`, and the issue tracker) and the similar features (`related`, other posts' slugs), from `_partials/blog/feature-links.blade.php` and `related-features.blade.php`. `isFeature()` in `config.php` checks that front matter and fails the build on what is missing. Every image in a feature post becomes a figure linking to its own file, its Markdown title as the caption (`$screenshotFigures` in `config.php`), and `app.js` opens that link full screen in a native `<dialog>` (`_partials/blog/lightbox.blade.php`) instead, with the arrows moving between the post's screenshots. The labels are under `blog.feature` in `lang/`. The `feature-post` skill covers writing one, from the changelog entry to the screenshots. Adding a post means drawing its cards afterwards (`npm run og -- blog-<slug>`), and a Markdown file in **every** `source/_posts_<locale>/` with `title`, `slug`, `date`, `author` and `description` (plus `updated` once it has been changed), and nothing else to register. The same slug and the same date in all of them, the title, the description and the body translated. A post present in one language and missing in another fails the dead-link check, because the sitemap lists it for every locale.

See the [collections docs](https://jigsaw.tighten.com/docs/collections/).

## The handbook

`/en/handbook/`, plus a page per article (`/en/handbook/principles/`). How the project is run, as its maintainer writes it down. It works like the blog, with two differences.

**It is written in every locale, but its list of locales is its own.** `$handbookSlugs` at the top of `config.php` names the locales its articles exist in, with a translated slug for each (`/fr/manuel/`, `/de/handbuch/`, `/ru/rukovodstvo/`), and both the `handbook` route and the `handbook_<locale>` collections are built from it. Everything downstream reads the route's own locales rather than `$locales`: the sitemap, hreflang, and the locale picker on a handbook page. So dropping a language means taking its slug out of `$handbookSlugs`, and adding one back means a slug there, a `source/_handbook_<locale>/` holding every article with the same filenames and slugs, and the `handbook` block of `lang/en.php` translated into that locale's file. The header and the footer link to it through `$page->routeLocale('handbook')`, which lands on the default locale for a language without one; such a link carries `hreflang` and `data-turbo="false"`, because it crosses languages. Article slugs are the same in every language, as the blog's are: only `title`, `description` and the body are translated, and links between articles name the locale's own handbook slug. `wordCount()` and `readingMinutes()` count Chinese characters and Cyrillic words on their own, as the blog does.

**Every article is also published as Markdown**, next to its page (`/en/handbook/principles.md`), by Jigsaw's own `output_markdown` collection setting. "View as Markdown" opens that file and "Open in Claude" and "Open in ChatGPT" ask the assistant to read it. "Copy for LLM" copies the same text from the page itself (`markdown()` in `$handbookSettings`), through Alpine as the blog's copy-link button does.

An article's front matter is `title`, `slug`, `section` (a key of `handbookSections` in `config.php`, titled by `handbook.sections.*` in `lang/`), `order` within its section, `description` and `updated`, which is the sitemap's `lastmod` and is required. The book its length is compared to and the random fact in its sidebar are picked from its slug, so the same article always says the same thing. Both lists are in `lang/`. A new or retitled article needs its social cards drawn, `npm run og -- handbook-<slug>`, or the dead-link check fails the build.

## The guides

`/en/guides/`, the index, plus a page per guide (`/en/guides/<slug>/`): long practical articles in every locale ("How to keep in touch with friends as an adult"). They work like the blog's posts, with three differences.

**The index is the `guides` route**, translated per locale in `$guideSlugs` (`/de/ratgeber/`, `/ru/gaydy/`), one page file per locale (`source/de/ratgeber.blade.php`) that includes `_partials/guide/index.blade.php`. It lists every guide of the page's language under its topic, in the Resources menu's order and with its names, in its own tones, and leaves out a topic with no guide yet. Its copy is `guide.index` and `meta.guides` in `lang/`. A guide's breadcrumb is Home, Guides, then the guide.

**A guide is one Markdown file per locale** in `source/_guides_<locale>/`, read by the `guides_<locale>` collections, with the same slug, topic, author and date in every language; only `title`, `description` and the body are translated. `topic` is a key of `guideTopics` in `config.php`, in the order of the Resources menu's topics, and `checkFrontMatter()` fails the build on a missing field or an unknown topic. A guide borrows the blog's helpers (reading time, dates, byline) and its screenshot figures, and is also published as Markdown next to its page.

**The Resources menu follows the collection.** Its Guides heading and "Browse all guides" lead to the index, each topic's name to its section of the index, and under each topic it lists every guide filed there, newest first, as the index does. A topic with no guide yet stays plain text. `/llms.txt` lists the guides under the index, and each has a social card, `source/og/guide-<slug>-<locale>.jpg` (`npm run og -- guide-<slug>`); the index's own is `guides-<locale>.jpg`.

**The page is the Guide Article design**, from plain Markdown. `_layouts/guide.blade.php` draws the header (the topic chip, the date, the reading time, the headline, the byline and the illustration, one pair of pandas by day and by night shared by every guide, in `_partials/guide/illustration.blade.php`) and three columns from the `wide` breakpoint (1180px, `theme.css`): the contents, the guide, and the Monica panel with how much is left to read. `guideSections()` in `config.php` cuts the rendered body at its h2 and recognises the rest by shape, in every language: the h2 naming Monica is the "In Monica" band and its h3 are numbered steps, the section whose h3 all end in a question mark is the FAQ (native `<details>`), the list just before the FAQ is the checklist (checkboxes), the section just after it is the closing, a blockquote opening on bold words is a tip and any other a message, and three or more paragraphs in a row opening on bold words are a numbered run of points. Its styles are `.mn-prose-guide` in `prose.css`. `app.js` moves the reading progress, marks the current section in the contents and counts the checklist; the page reads whole without it.

A guide's body uses only that: blockquotes for a tip or a sample message, a table (which scrolls sideways on a phone), lists and bold lead ins. Product steps are checked against the application before they are written, with real screenshots from the demo vault, and no editorial comment is ever left in a content file: Jigsaw would publish it in the page and in its Markdown copy.

## The free tools

Four free tools: `/en/tools/vcard-to-csv/`, the vCard to CSV converter, `/en/tools/csv-to-vcard/`, its inverse (route key `csvToVcard`), which matches a spreadsheet's columns to vCard fields and writes one `.vcf`, `/en/tools/vcard-viewer/` (route key `vcardViewer`), which opens VCF files to read them and converts nothing, and `/en/tools/vcard-merger/` (route key `vcardMerger`), which combines several VCF files into one, every record kept. Like `features`, the route key `tools` is only the prefix their slugs nest under: it is `pageless`, and the `_redirects` listener in `bootstrap.php` sends each locale's prefix to the vCard to CSV converter with a 302 (not a 301, because it may become an index). There is no index of the tools, by the owner's decision. Each breadcrumb is Home then the tool. All four are linked from the Resources menu's aside and from the footer, and each tool links to the others. They share one engine (`source/_assets/js/tools/contact-engine/`) and are the only pages whose JavaScript is more than a few listeners: `source/_assets/js/tools/README.md` explains it. The CSV to vCard page has no panda yet: the space beside its headline holds a drawing in markup until one is commissioned. The viewer's and the merger's pages have none either: the space beside each headline is reserved and left empty.

## The features section

`/en/features/` has no page. The route key `features` stays because its slug is the prefix the feature pages nest under (`/en/features/timeline/`), and the header's features menu still links into it while the pages its items describe are written. `pageless` in `config.php` keeps it out of the sitemap. Search engines still showed the old index, so an `afterBuild` listener in `bootstrap.php` writes a `_redirects` file to the root of the build that sends each locale's features index to its people page with a 301, both read from `routes`.

**The slugs nest**, so `timeline` in English is `features/timeline` and the file is `source/en/features/timeline.blade.php`. The helpers need nothing special for this: they only ever join a slug to a locale prefix. A slug with a slash and a file in a subdirectory are the whole trick.

Each feature page is its own route key with its own partials directory (see the table above), and its breadcrumb is Home then the page itself: there is no Features crumb, because there is no Features page. A page that goes deeper into another names that one between the two, from `breadcrumbParents` in `config.php` (the details, relationships, timeline and reminders, timeline and reminders pages sit under the people page, the inventory, locations and maintenance and loans pages under the possessions page, the notes, lists and folders pages under the knowledge page), and the JSON-LD trail follows, since both read `breadcrumbTrail()`.

## Docs

Full documentation: https://jigsaw.tighten.com/docs

- [Collections](https://jigsaw.tighten.com/docs/collections/)
- [Site variables and helper functions](https://jigsaw.tighten.com/docs/site-variables/)
- [Event listeners](https://jigsaw.tighten.com/docs/event-listeners/)
- [Pretty URLs](https://jigsaw.tighten.com/docs/pretty-urls/)
- [Compiling assets](https://jigsaw.tighten.com/docs/compiling-assets/)

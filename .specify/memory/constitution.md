# Monica Marketing Site Constitution

## Core Principles

### I. Static by Default (NON-NEGOTIABLE)

The site MUST be static files built by Jigsaw. PHP builds the site and MUST NOT run in production.
Nothing runs server side: no Cloudflare Worker, Pages Function, `functions/` directory or
`_routes.json`. Behaviour that needs the edge is zone configuration committed to the repository
(as `cloudflare/redirect-rules.json` is) and applied by the deploy, never edited in a dashboard.
Anything that seems to need server code MUST be raised with the owner before it is written.

Rationale: a static site cannot go down at the origin, costs nothing per request, and every hit a bot
makes on it stays free.

### II. Simplicity Over Abstraction

Templates and helpers MUST be written as simply as possible so any contributor can read them without
tracing indirection. Plain Blade with `@include`, never Blade components. Repeated markup becomes a
partial, never a CSS class, and `@apply` MUST NOT be used. Extraction is justified only when the logic
is non trivial, reused in several places, or a concept worth naming. Comments MUST explain why
something non obvious is done, never what the code does. No new Composer or npm dependency is added
without the owner's approval.

Rationale: the owner is not a Jigsaw expert, and the site is maintained by a small team. Boring,
idiomatic code is the code that survives.

### III. Jigsaw Conventions Are the Default

Features MUST be built the way Jigsaw documents them: collections, front matter, `config.php` helpers,
event listeners in `bootstrap.php`. Where Jigsaw lacks a feature (locale routing, Markdown copies of
pages), it is built by hand in the place `.claude/CLAUDE.md` names, and any other deviation MUST be
justified in the pull request that introduces it. URLs MUST come from `route()`, `localePath()` and
`absolute()`, never from string concatenation, and `route()` MUST NOT be wrapped in `absolute()`.

Rationale: a predictable structure means somebody who reads the Jigsaw documentation already knows
this codebase.

### IV. Every Language Ships Together (NON-NEGOTIABLE)

The site ships in every configured locale at once: English, French, German, Spanish, Portuguese,
Dutch, Simplified Chinese and Russian. Every user visible string MUST live in `lang/<locale>.php` and
MUST NOT be hard coded in a template. A string added to `lang/en.php` MUST be added to every other
`lang/` file in the same change; a missing key fails the build, and that failure MUST NOT be
silenced. Slugs are translated per locale (transliterated for Russian, English for Chinese), every
URL is locale prefixed, English included, and a page, post or handbook article exists in every locale
its route declares. Layouts MUST NOT be pinned to English label lengths. The language rules of
`.claude/CLAUDE.md` (Chinese `zh-Hans` tag and spacing, Russian plurals phrased as label and number,
the forms of address) are binding.

One exception, the owner's decision of 2027-01-01: the description of a publication in the press
catalogue (`source/_press/`) is written in English and MAY be published before its translations. A
page in another language then shows the English text, marked `lang="en"`. Nothing else on that page,
and no other text on the site, may use this exception.

Rationale: an untranslated string is a broken page for part of the readers, and a page missing in one
language is a dead link in every hreflang cluster that names it.

### V. Accessible to Everybody (NON-NEGOTIABLE)

WCAG 2.2 AA is a delivery condition for every page, not a pass at the end. Every page a change
touches MUST be operable with the keyboard alone, announced correctly by a screen reader, free of
information carried by colour alone, contrast compliant in light and dark mode, focused visibly at
all times, readable zoomed to 200%, and free of animation when the system asks for reduced motion.
Hover is never the only route to an action. A drawing of the interface is one `role="img"` with a
translated label. Every `<img>` carries alternative text, `width` and `height`.

Rationale: the product is held to this standard, and the page that sells it cannot be held to less.

### VI. The Design System Is the Authority

`source/_assets/css/design-system/` is vendored from the Monica v3 design system and MUST NOT be
edited here; it changes in the design project and is re synced. Every Tailwind utility comes from a
design token, so an arbitrary value is almost never the answer. The rules in `.claude/CLAUDE.md` are
binding, notably: four shadow tokens and no others; flat colour only, with no gradients, background
imagery or photography beyond the exceptions the owner has listed; one illustration family, the
pandas; two marketing grounds and no third; near black primary actions and no accent colour; sentence
case; no emoji and no exclamation marks; subtle, additive hover; the radii scale; the system font
stack; and dark mode that follows the theme button rather than the media query. A new exception to
any of these MUST be the owner's decision and MUST be recorded in `.claude/CLAUDE.md`.

Rationale: the site is the first screen of Monica most people see, so it MUST look like the product,
and every exception that is not written down becomes the precedent for the next one.

### VII. Marketing Shows the Real Product

Pictures of Monica MUST be drawn with the application's own classes, tokens and the demo vault's real
content. Device mockups, browser chrome, stock photography, generated faces and fabricated screenshots
MUST NOT be used. Copy MUST NOT claim a capability the product does not have, and MUST NOT contradict
the Product Invariants below. Headlines, prices and product claims are the owner's call and MUST NOT
be rewritten as a side effect of an unrelated change.

Rationale: a reader who signs up after seeing a picture that is not the product has been lied to, and
the open source project's credibility is the asset the site exists to spend carefully.

### VIII. Every URL Is Correct and Checked

A production build MUST fail on a dead link, a missing fragment, a relative URL, a canonical that is
not self referential, a non reciprocal hreflang cluster, or a sitemap that disagrees with the build,
and that check MUST NOT be weakened to make a change pass. Every page gets its head (title,
description, canonical, hreflang, Open Graph, JSON-LD) from `_partials/seo.blade.php` and MUST NOT
hand write a meta tag. `lastmod` is hand kept and moves only for a change a reader would notice.
Every page, handbook article and post has its own social card, committed as a JPEG, and an entry in
`/llms.txt`. Structured offers and displayed prices MUST agree, and no review data is ever invented.

Rationale: search engines and social platforms remember mistakes for weeks, and a check that only
warns is a check nobody reads.

### IX. Every Visible Change Is Logged

Every change a reader of the site could notice MUST have an entry in `changes.php`, timed in UTC,
which feeds the `/changes` page. Writing it is part of finishing the work, through the `site-changes`
skill.

Rationale: the site is public and changes often. A reader, and the owner a month later, should be able
to tell what changed and when without reading the Git history.

### X. Fast Without Asking

The site MUST stay fast for a reader on a slow connection without them doing anything. One script,
`app.js`, loads on every page and holds Turbo, instant.page and Alpine; nothing else is added to it
without the owner's approval. Fonts are not downloaded. Images below the fold are lazy, and
`fetchpriority="high"` goes on the LCP image only. Anything Alpine touches is server rendered in its
default state first, and a control that does nothing without JavaScript carries `js-only`. Native
`<details>` elements stay native.

Rationale: a page that works before its script runs is a page that works for everybody, and speed is
an argument the site makes on the product's behalf.

### XI. The Written Record Is Short

Every artifact under `specs/` MUST be as short as it can be and still decide what it decides. A fact
MUST appear in exactly one of them; the others link to it rather than restate it.

| Artifact | Cap |
| --- | --- |
| `spec.md` | 120 lines |
| `plan.md` | 100 lines |
| `research.md` | 80 lines |
| `tasks.md` | one line per task, plus phase headings and the dependency list |
| `data-model.md`, `quickstart.md`, `contracts/*` | 60 lines each, and each MUST be omitted when another artifact already carries its content |

A requirement is one sentence. A rejected alternative is named in one line, not argued. Prefer a
table to a paragraph. Never restate the specification inside the plan, or the plan inside the tasks.
A cap MAY be exceeded, and the pull request MUST then say which one and why.

Rationale: a specification nobody finishes reading governs nothing, and duplicated passages are the
ones that go stale first.

## Product Invariants

These are facts about Monica, governed by the application's own constitution in `monicahq/monica`.
Copy on this site MUST NOT contradict them; when the application amends one, the copy follows.

- Monica is mono user. An account is one person. There are no roles, invitations, members, shared
  vaults or real time collaboration, and the site MUST NOT suggest a team product.
- Sharing is a revocable read only link, never collaboration.
- No artificial intelligence is built into the product. Readers connect the tool of their choice
  through MCP, the API or webhooks, and copy MUST say so rather than imply an assistant inside Monica.
- Everything that can be done in the interface can be done through the API.
- Self hosted and hosted run the same product. The hosted version has a limited free plan and one
  thing above it, full access, bought once or by subscription. There are no tiers, no per plan
  features and no trial, and copy MUST NOT invent any.
- The product ships in every configured locale and is built to WCAG 2.2 AA.

## Technology and Architecture Constraints

- Build: Jigsaw on PHP, Vite, Tailwind CSS 4. Runtime: Turbo Drive, instant.page and Alpine.js. A
  single page application framework or a client rendered page is out of scope.
- Hosting: Cloudflare Pages, uploaded by GitHub Actions from `build_production/`. Cloudflare's own
  Git builds stay off.
- The layout is described in `.claude/CLAUDE.md` ("Where things go"). New work goes where that table
  says; a new top level directory, or a new place for copy, URLs or SEO, requires an amendment.
- Copy lives in `lang/<locale>.php`, routes, helpers and locales in `config.php`, posts in
  `source/_posts_<locale>/`, handbook articles in `source/_handbook_<locale>/`, the descriptions of
  publications about Monica in `source/_press/`.
- The support address is never written into a template, a `lang/` file or the JSON-LD.
- Analytics MUST be cookieless and MUST load on the production domain only.

## Development Workflow and Quality Gates

- Every task starts on a new branch cut from an up to date `main`, named `YYYY-MM-DD-{name}`.
- Commits and pull request titles MUST follow Conventional Commits, and the subject MUST read as one
  short sentence naming the outcome, not the mechanics.
- Documentation, README files and any prose this project writes MUST NOT use dashes as punctuation,
  neither the em dash nor the hyphen. Rephrase with a period, a comma or parentheses.
- Claude Code MUST NOT be mentioned, and no AI attribution added, in commits, pull requests, issue
  comments or code comments.
- Before a change is considered done: `npm run build` passes (the build, the dead link check and the
  SEO check), every `lang/` file carries the new copy, changed social cards are redrawn with
  `npm run og` and looked at, `/llms.txt` lists any new page, and `changes.php` has its entry.
- Also before a change is considered done, for any page it touches: it is checked in light and dark
  mode, on desktop, tablet and phone, with the keyboard alone, and in a long locale (German) and a
  short one (Chinese). A reviewer who cannot tell MUST ask rather than assume.
- Local testing MUST NOT use Claude in Chrome.
- CI is the gate: `ci.yml` runs a production build on every pull request and publishes a preview. A
  red pipeline blocks merge.
- When an implementation is unclear, ask for clarification before writing code rather than guessing
  at intent.

## Governance

This constitution supersedes other conventions and habits. Where it conflicts with a comment, a past
pull request or an older document, this file wins. Where it conflicts with what the codebase
demonstrably does, that is a defect in one of the two, and the pull request that discovers it MUST say
which and fix it rather than leave both standing.

`.claude/CLAUDE.md` holds the operational detail (how the languages, the blog, the handbook, SEO and
the social cards work, and every exception the owner has granted) and MUST stay consistent with the
principles above. This file says what is non negotiable; that one says how. Facts about the product
itself belong to the application's constitution and specification in `monicahq/monica`, and this file
only restates the ones the site's copy could contradict.

Amendments are proposed as a pull request that changes this file, states what changed and why, and
lists any code or documentation that must follow. An amendment is adopted when that pull request is
merged.

Versioning follows semantic versioning. MAJOR for removing or redefining a principle in a way that
invalidates existing practice, MINOR for a new principle or materially expanded guidance, PATCH for
clarifications and wording that change no obligation.

Compliance is reviewed at pull request time. A reviewer MUST be able to point at the copy in every
`lang/` file, the passing build and the `changes.php` entry for the change under review, and to say
which of the eleven principles the change had to satisfy. Complexity that steps outside these
principles MUST be justified in the pull request or removed.

**Version**: 1.1.0 | **Ratified**: 2026-12-07 | **Last Amended**: 2027-01-01

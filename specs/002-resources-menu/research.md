# Research: Resources menu in the header

## 1. How to build the menu

- **Decision**: A new partial, `source/_partials/resources-menu.blade.php`, a native `<details data-menu data-menu-hover class="group/resources">` whose `<summary>` uses the header's `$navLink` classes, and whose panel reuses the docs menu's wrapper classes (`absolute inset-x-4 top-full z-50 pt-2 sm:inset-x-7`, then `rounded-lg border border-border bg-canvas shadow-pop` with the `ease-pop` / `starting:` transition and `motion-reduce:transition-none`).
- **Rationale**: `app.js` already closes any `details[data-menu]` on Escape or an outside click and opens any `details[data-menu-hover]` on pointer rest, so the menu behaves like Features and Docs with no script change. A native `<details>` opens without JavaScript (FR-010, FR-011). The `.claude/CLAUDE.md` rule about hover easing names "the features and docs menus"; Resources is a third menu of the same family, and the CLAUDE.md line gets updated to name it.
- **Alternatives considered**: Alpine dropdown (rejected: CLAUDE.md says header menus stay native `<details>`); inlining the menu in `site-header.blade.php` (rejected: the file is long and the docs menu already set the precedent of one partial per menu).

## 2. Where the latest posts come from

- **Decision**: `${'posts_' . $page->lang()}->sortByDesc('date')->take(3)`, each linked with `$page->postPath($item->slug)` and dated with `$item->isoDate()` in a `<time datetime>`.
- **Rationale**: This is how `_layouts/post.blade.php` and `_partials/blog/index.blade.php` name a locale's archive, and how `_partials/blog/latest-posts.blade.php` picks recent posts. Jigsaw passes every collection to every template, so the header can read it on any page. Built at build time, a new post appears with no edit (FR-006).
- **Alternatives considered**: a hand-kept list in `lang/` (rejected: goes stale, breaks FR-006).

## 3. How dates are shown

- **Decision**: ISO dates (`2026-12-04`) in `font-mono text-mono text-text-muted`, as every other post date on the site prints them.
- **Rationale**: The site never spells dates out (the byline, the pager, the sidebar and the related features all use `isoDate()`), and an ISO date needs no per-locale month names. The design's "4 December 2026" was drawn before that convention was visible to it.
- **Alternatives considered**: localised long dates via `IntlDateFormatter` (rejected: a second date format on the site and a dependency on the intl extension at build time).

## 4. What the not-yet-existing entries look like

- **Decision**: Guides (heading, description, label, five topics, "Browse all guides") are drawn as the design draws them, arrows included, but as `<div>` and `<span>` rather than `<a>`: no `href`, no `hover:` classes, not focusable. The topics are a `<ul>` of plain `<li>`. The Comparisons heading is plain text with no arrow, since it will not become a link while there is no comparisons index; its three pages are links below it.
- **Rationale**: The owner asked for the menu to "pretend" the guides exist, so they keep their final look and only gain an `href` later (no redraw). Without an `<a>`, nothing reaches the dead-link checker and nothing is offered to a keyboard user (FR-007, SC-003).
- **Alternatives considered**: `href="#"` placeholders (rejected: listed by the dead-link checker as a launch item and focusable); a "Coming soon" badge (rejected: not asked for, and marketing copy is the owner's call).

## 5. Comparison labels

- **Decision**: The three items read `meta.breadcrumb.compareDex`, `compareFolk` and `compareMesh`, linked with `$page->route('compareDex')` and so on.
- **Rationale**: Those labels already exist in every locale and are each page's own name ("Monica vs Dex"); copying them into `nav` would only create a second place to keep them in step.
- **Alternatives considered**: three new strings under `nav.resourcesMenu` (rejected: duplication); reusing `footer.compareDex` (same strings, but the breadcrumb is the page's canonical name).

## 6. Colours and glyphs

- **Decision**: The design's hex values are exactly the identity tokens, so: Guides tile `identity-5`, Blog tile `identity-6`, Comparisons tile `identity-3`; topics `identity-7` (people), `identity-2` (place), `identity-6` (text-lines), `identity-1` (memory), `identity-3` (lock). Tiles are `bg-identity-N/12 text-identity-N`, as in the docs menu. Glyphs: `journal`, `note`, `layers`, `people`, `place`, `text-lines`, `memory`, `lock`, `arrow-right`, `chevron-down`, all present in `icon.blade.php`.
- **Rationale**: Tokens follow dark mode on their own (FR-012); no new glyph has to be drawn (FR-013). Class strings are literal in the partial so Tailwind's scanner finds them.

## 7. Layout at every width

- **Decision**: The panel is `flex flex-wrap`, the Guides column `flex-[3_1_600px]`, the right column an `<aside>` `flex-[1_1_340px]` on `bg-surface-subtle`, `max-lg:border-t lg:border-l`, as the docs menu's aside. The topics grid is one column on phones, two from `sm`. The panel scrolls inside `max-h-[calc(100dvh-140px)]`.
- **Rationale**: Same responsive behaviour as the Docs menu, so the header needs nothing new on narrow screens. Long German titles wrap inside the card (`text-pretty`), never widen it.

## 8. The current section

- **Decision**: The summary carries `aria-current="page"` when `$page->page` is `blog`, `post`, `compareDex`, `compareFolk` or `compareMesh`.
- **Rationale**: Replaces the Blog link's own current state (FR-014); the comparison pages are reached from this menu now, so they belong to its section too.

## 9. Copy

- **Decision**: English from the design, verbatim, in sentence case: "Resources", "Guides", "Practical ways to organize your life, relationships and memories.", "Explore our guides", the five topic names, "Browse all guides", "Blog", "Notes on building Monica and what we learn along the way.", "Latest posts", "Comparisons", "Find the right software for your needs.". Translated with the `translate` skill, using each locale's conventions (Russian «вы», Chinese full-width punctuation and spaces around Latin words). `nav.blog` stays: the footer still uses it.

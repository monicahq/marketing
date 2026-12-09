# Research: Resources menu redesigned around the guides

| # | Decision | Rationale | Rejected |
| :--- | :--- | :--- | :--- |
| R1 | Blog becomes a second entry in `$navItems`, rendered after `@include('_partials.resources-menu')` | The design orders Pricing, Resources, Blog, Docs; `$navItems` already renders before the menu, so Blog needs its own place after it | Moving Pricing into the loop after Resources (reorders the design) |
| R2 | Blog is current on `blog` and `post` pages; Resources on `guides`, `guide` and the three comparison pages | A page is current in exactly one header entry | Keeping blog pages under Resources |
| R3 | Each topic lists `$guides->where('topic', $topic)` in collection order (newest first) | Same query and order as `_partials/guide/index.blade.php`, so menu and index agree (spec FR-004) | A hand-kept list in `config.php` (drifts on every new guide) |
| R4 | Topic name links to `route('guides')` + `#<topic>`, built with `route()` then appending the fragment | The index gives each non-empty topic `id="<topic>"`; the dead link checker verifies fragments | Linking the topic to its newest guide (today's behaviour, hides the others) |
| R5 | A topic with no guide in the locale is plain text with no list | The index leaves empty topics out, so an anchor would be dead | Hiding the topic (the design always shows five) |
| R6 | Guides column: topics in a two column grid (`sm:grid-cols-2`), each a block of name plus a `<ul>` of guide links | Ten titles fit in two columns on a laptop; one column at phone width | One flat list of ten (loses the sections asked for) |
| R7 | Neutral tiles: `bg-surface` card ground, `border-border`, glyph `text-text-secondary`; topic glyphs `text-text-secondary` | The design drops the identity tints for this menu; `--ink-soft` maps to the secondary text colour | Keeping identity colours (not the design) |
| R8 | Comparisons column `bg-surface-subtle` with `lg:border-l`, rows as full width links with `chevron-right` | Matches the design's card ground and rows; the panel already wraps under `lg` | Chips (today's look) |
| R9 | Comparisons heading stays text, no arrow; "See all comparisons" omitted | No comparisons index exists (spec FR-008) | A `#` placeholder (counted by the dead link checker) |
| R10 | New key `nav.resourcesMenu.comparisons.label` ("Compare Monica"), `nav.resourcesMenu.blog` removed | Every string in `lang/`; the blog block has no other reader (grep) | Reusing `meta.breadcrumb` text for the label |
| R11 | Guide titles shown in full, wrapping | Titles are front matter facts; shortening them needs copy per locale | A `menuTitle` front matter field (more to keep in 80 files) |

The identity tones on the guides index and the guide layout stay as they are: they are other pages, out of scope.

# Research: Bring the footer's links up to date

No NEEDS CLARIFICATION was left in the spec; these settle the design choices it leaves open.

## R1. Shape of the footer's data

- **Decision**: `$columns` in `_partials/site-footer.blade.php` becomes a list of columns, each a list of sections (`label`, `links`). The template loops columns, then sections, each section keeping today's heading and link markup; a column with two sections stacks them with the same gap as between links, larger between sections.
- **Rationale**: FR-001 puts two headings in one column; nesting the existing array is the smallest change and keeps the copy and the URLs where they are.
- **Alternatives considered**: a fifth column (rejected by the owner); a special case for the Developers column in markup (two code paths for one layout).

## R2. Labels: reuse or add

| Link | Label source | New key? |
| --- | --- | --- |
| Features (heading) | `nav.features` | no |
| People, Possessions, Knowledge | `nav.menu.groups.{0,1,2}.title`, read through `$page->t('nav.menu')['groups']` as the header does | no |
| Guides | `nav.resourcesMenu.guides.title` | no |
| Sign in | `nav.signIn` ("Log in", the header button's words) | no |
| Self-hosting guide | `nav.docsMenu.groups.1.items.1.title` | no |
| Issue tracker | `nav.docsMenu.groups.2.items.2.title` | no |
| API and MCP feature page | `footer.apiFeature` ("API and MCP overview") | yes |

- **Rationale**: reusing the header's words keeps the two navigations saying the same thing in every language and avoids eight new translations. The docs menu's two labels are read by position, as the header and the docs menu already pair them; one copy of each word beats a flat duplicate that drifts. "API and MCP overview" tells the feature page apart from the two reference links (`footer.mcp`, `footer.api`) beside it.
- **Alternatives considered**: `meta.breadcrumb.api` ("API and MCP") (reads as a duplicate of the two reference links); a "Sign in" key of its own (the header says "Log in").
- The one new key is translated through the `translate` skill.

## R3. Order and placement

| Column | Order after the change |
| --- | --- |
| Product | Pricing, Personal data management, AI memory, MCP server, What is a personal CRM?, Changelog, Log in |
| Features, then Developers | People, Possessions, Knowledge / Docs, MCP, API, API and MCP overview, Self-hosting, Report a bug |
| Company | About, Blog, Guides, Handbook, Team, Contribute, Support, Contact sales, Privacy, Terms, Website changes |
| Comparisons | unchanged |

- **Decision**: sign in goes last in Product, where a returning user of the product looks; it is a page of the site (`route('signIn')`), not the external form, so the choice between the two versions stays on that page.
- **Alternatives considered**: sign in beside the two buttons above the columns (a third button competes with "Start using Monica").

## R4. Home link on the mark

- **Decision**: wrap the existing mark and wordmark in `<a href="{{ $page->route('home') }}">`, as the header does; its accessible name is the visible "Monica", the image keeping `alt=""`. No underline, as in the header; colour stays `text-ground-cream-ink`, with the focus ring the base layer gives every link.
- **Rationale**: FR-005 with no new copy.

## R5. Things that do not change

- `lastmod`: only `changes` moves (the footer is navigation, not page copy); no page's sitemap date moves.
- Markdown copies of pages: built from `<main>`, so the footer is not in them.
- `/llms.txt`, social cards, JSON-LD: no new page, nothing to add.
- Cross-language links: `$guideSlugs` and the three feature routes cover all eight locales, so none of the new links needs the `locale` override the handbook uses.

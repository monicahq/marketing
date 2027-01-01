# Implementation Plan: Press and mentions

**Branch**: `2027-01-01-press-mentions` | **Date**: 2027-01-01 | **Spec**: [spec.md](spec.md)

## Summary

The catalogue is JSON in `source/_press/`, read and validated once per build by one PHP class. The press page lists every public mention in one static page per language, and the homepage section reads the same class. Search and filters hide rows already on the page, with a script loaded there only. Content arrives after the mechanism, in batches a person approves.

## Technical Context

**Language/Version**: PHP 8.4 (Jigsaw 1.8), Blade, TypeScript, Alpine, Tailwind 4 tokens. No new dependency.
**Storage**: JSON files in the repository, see [data-model.md](data-model.md).
**Testing**: the production build (catalogue, dead links, SEO), Vitest for the query, Playwright for the page, see [quickstart.md](quickstart.md).
**Target Platform**: static files on Cloudflare Pages.
**Performance Goals**: SC-004 and SC-005 of the spec.
**Scale/Scope**: 390 mentions at most at launch, 1,000 as the size to hold, eight languages.

## Constitution Check

| Principle | Verdict |
| --- | --- |
| I Static | Pass. One file per language; filtering happens in the browser. |
| II Simplicity | Pass. One class, one row partial, one controller. |
| III Jigsaw conventions | Pass. An ordinary page reading data from `config.php`, as `/changes` does. |
| IV Every language | **Exception**, for descriptions only. See Complexity Tracking. |
| V Accessible | Pass. Native form controls, real headings and lists, results count in a live region, `lang` on titles and on English descriptions. |
| VI Design system | Pass with the exceptions the spec records, written into `rules/imagery.md` and `CLAUDE.md`. |
| VII Real product | Pass. Press kit screenshots are the demo vault's, already published on the blog. |
| VIII URLs checked | Pass. One ordinary route; no change to canonical, hreflang or the sitemap. |
| IX Logged | Pass. One `changes.php` entry. |
| X Fast | Pass. One line in `app.js` imports the controller on this page only, approved by the owner on 2027-01-01. |
| XI Short record | Pass. No `contracts/`: the only public interface is the address, below. |

Post design re-check: unchanged.

## Decisions

| Question | Choice |
| --- | --- |
| Address | Route `press`, slugs translated (`presse`, `prensa`, `imprensa`, `pers`, `pressa`). |
| Order | Categories in their fixed order, then date. |
| Long list | The introduction links to the catalogue and to the press kit. |
| Filter address | `?q=&category=&language=&country=&year=&version=` with codes, never labels. Unknown values are ignored. Written with `history.replaceState`, keeping Turbo's state. |
| Search text | Read from the row itself, plus its tags in a data attribute, so nothing is sent twice. |
| Results | Rows, then empty categories, are hidden. Nothing is fetched or redrawn. |
| Accents and case | The existing `fold()` of `contact-engine/search.ts`. |
| Links | `rel` comes from the entry (data model). They open in the same tab, like the site's other external links, so `noopener` is not needed. |
| Dates | `blog.shortDateYear`, or the year alone. |
| Country and language names | `press.countries` and `press.languages` in `lang/`, generated once from Unicode names and reviewed. A missing code fails the build. |
| Flags | `_partials/flag.blade.php`, extended with the census's 44 countries by ISO code in uppercase (`PT` is Portugal, `pt` the Brazilian copy). Decorative: the name is beside it. |
| Logos | None at launch: names as text. A logo is added when its permission is recorded. |
| Layout | The mockup the owner approved on 2027-01-01, kept as markup in [design/](design/). |
| Pandas | The press page shows the team page's globe, day and night. The homepage section stands without a picture until the owner supplies one. |
| Entrance effect | CSS only, tied to scrolling, under `motion-safe`. Browsers without support show the section still. |
| Press kit | Links to files already on the site. Conditions of use are drafted for the owner to approve. |
| Maintenance | A `press-mentions` skill holds the weekly procedure. |

## Files

```text
source/_press/                          sources, publications by year, selections, translated descriptions (new)
scripts/press/catalogue.php             reads, validates, sorts, counts (new)
config.php                              route, catalogue, llms, lastmod, links
source/<locale>/<slug>.blade.php (x8)   the page (new)
source/_partials/press/                 page, selection, filters, row, contribute, kit (new)
source/_partials/home/press.blade.php   the homepage section (new), included by the eight index pages
source/_partials/flag.blade.php         the 44 countries (drawn)
source/_partials/seo.blade.php, site-footer.blade.php   `CollectionPage`, link
source/_assets/js/tools/press/          controller.ts, query.ts (new); one line in app.js
lang/<locale>.php (x8), source/og/press-*.jpg (x8), scripts/seo/topics.php
.github/ISSUE_TEMPLATE/press-mention.yml (new)
tests/press/query.test.ts, tests/e2e/press.spec.ts (new); vitest.config.ts includes tests/press
.specify/memory/constitution.md (1.1.0), .claude/CLAUDE.md, .claude/rules/imagery.md, .claude/skills/press-mentions/
changes.php
specs/020-press-mentions/import.csv     one line per census address: number, address, outcome, entry, reason
```

## Order of work

1. Class, schema and ten verified entries covering every field.
2. Page and head in English, then eight languages.
3. Homepage section, search and filters, selection.
4. Press kit, contribution form, weekly procedure.
5. Census entries 001 to 050, which hold the press and the personal stories, then the launch: a page announcing ten mentions would prove the opposite of what it says.
6. The rest of the census in batches of about 50, one pull request each. The person approving a batch gives the human validation of FR-008.

## Complexity Tracking

| Violation | Why needed | Simpler alternative rejected |
| --- | --- | --- |
| English descriptions on translated pages (IV) | Owner's decision, so that a weekly addition does not wait for seven translations. | Translating first slows every addition. `changes.php` already shows English text on every page. |

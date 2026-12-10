# Implementation Plan: Free vCard viewer

**Branch**: `2026-12-09-vcard-viewer` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary

A page in eight locales at `/<locale>/tools/vcard-viewer/` (translated slugs, R11), the third free tool. Its worker reads vCard files with the shared engine, extended so that a card keeps its properties in order (binary ones included), its text range and its byte range; it indexes, searches, sorts and filters records and answers the page a page of rows and one detail at a time. The page draws the design file's workspace with Alpine, text bindings only. Decisions in [research.md](research.md), types in [data-model.md](data-model.md), messages in [contracts/worker-protocol.md](contracts/worker-protocol.md).

## Technical Context

| | |
| :--- | :--- |
| Language | TypeScript (engine, worker, controller) bundled by Vite; Blade and PHP for the page |
| New dependencies | None |
| Storage | None. The `File` objects on the page and the worker's memory, both dropped on clear |
| Testing | Vitest (engine and viewer selectors, exact byte slices), Playwright in three browsers, `npm run build` |
| Target | Current evergreen browsers, desktop and mobile, module workers |
| Performance | 5,000 contacts listed in 2 s or less; search and filter answered in 200 ms or less after a 150 ms debounce |
| Limits | The engine's `LIMITS` (50 files, 50 MiB, 50,000 records); 5 MiB and 16 megapixels a photo; 6,000 raw characters before "Show everything"; 100 list rows a step |

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I Static | Pass: everything happens in the reader's browser. |
| II Simplicity | Pass: no dependency; the engine gains three optional outputs (R1 to R3), the viewer's logic lives in one engine module and one controller. |
| III Jigsaw | Pass: route in `config.php`, a page file per locale, partials, no new listener. |
| IV Languages | Pass: copy and diagnostics messages in `lang/` for eight locales; property names, raw text and values never translated. |
| V Accessibility | Pass: rows are buttons with `aria-current`, tabs follow the ARIA tabs pattern with arrow keys, one polite live region, status in text and icon (R13). |
| VI Design system | Pass: the converters' surface and tokens, `mn-*` controls, `shadow-pop` only on the toast. Illustration slot reserved until the owner's panda (FR-015). |
| VII Real product | Pass: the page shows the tool; the sample is fictional and labelled. |
| VIII URLs | Pass: route, sitemap, lastmod, llms, social card, `WebApplication` and breadcrumb. |
| IX Log | Pass: a `changes.php` entry. |
| X Fast | Pass, under the converters' justified deviation: a controller and a worker fetched on this page only; `app.js` gains one hook. |
| XI Short | Pass: every artifact under its cap. |

## Project Structure

```text
source/<locale>/<slug>.blade.php                  # 8 files, slugs in R11
source/_partials/vcard-viewer/                    # page, hero, viewer (+ drop, files, list, filters, detail, overview, properties, raw, states), how, cta, tools, faq
source/assets/tools/viewer-icloud.vcf, viewer-old-phone.vcf   # the design's fictional sample, two files (R12)
source/_assets/js/app.js                          # one more lazy hook: data-vcard-viewer
source/_assets/js/tools/contact-engine/
  split.ts                                        # optional ranges and binary values (R1, R3), default output unchanged
  ranges.ts                                       # text offsets to byte offsets per encoding (R2)
  search.ts                                       # `fold` exported
  types.ts                                        # additions only: diagnostic codes, severity `info`
  viewer/record.ts, overview.ts, photo.ts, query.ts, session.ts   # R4 to R8
source/_assets/js/tools/vcard-viewer/             # controller.ts, worker.ts, handler.ts, protocol.ts
tests/fixtures/viewer/                            # synthetic: Apple groups, BOM + CRLF + multibyte, broken card, photos (valid, SVG, huge, URI), hostile markup
tests/contact-engine/viewer-*.test.ts, split-ranges.test.ts
tests/e2e/viewer-*.spec.ts                        # quickstart scenarios
lang/<locale>.php                                 # vcardViewer.*, meta.vcardViewer.*, menu and footer labels
config.php                                        # route, lastmod, llms Tools section
```

Links: the Resources menu's Free tools list and the footer gain the tool; both converters link to it beside their link to each other (FR-013). The workspace is `js-only` with a `<noscript>` explanation and `data-md-skip`, as in the converters.

## Design adaptations

The design file is the reference for layout, states and English copy. Departures: the site's own header, footer and breadcrumb (Home then the tool); the `x-import` design system components become `mn-*` markup and the site's icon partial; the toast follows the site's existing tool notices; the list is paged by 100 with "Show 100 more" as drawn, not virtualised (R7). Under `lg` (1024 px) the workspace is one pane, list first, as product spec §4.5 asks.

## Complexity Tracking

| Deviation | Why | Simpler alternative rejected because |
| :--- | :--- | :--- |
| A third worker and controller | Same reason as the converters: records never live on the page's thread | Parsing on the page freezes it at a few thousand cards |
| `.claude/CLAUDE.md` and `tools/README.md` amended | The tool's rows in "Where things go" and the README's table | none |

# Implementation Plan: Free vCard to CSV converter

**Branch**: `2026-12-09-vcard-to-csv` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary

A page in eight locales at `/<locale>/tools/vcard-to-csv/` (translated slugs), drawn from the Claude Design file. It holds a converter that reads vCard files in a Web Worker with a dedicated parser, and writes Standard, Google or Outlook CSV locally. Decisions are in [research.md](research.md), types in [data-model.md](data-model.md), interfaces in [contracts/](contracts/).

## Technical Context

| | |
| :--- | :--- |
| Language | TypeScript 5 (engine, worker, controller) bundled by Vite 6; Blade and PHP 8 for the page |
| New dependencies (dev only, **owner approval needed**) | `typescript`, `vitest`, `@playwright/test`. No runtime dependency. |
| Storage | None. Memory of the worker only, freed by terminating it. |
| Testing | Vitest golden fixtures, Playwright in Chromium, Firefox and WebKit, `npm run build` |
| Target | Current evergreen browsers, desktop and mobile, module workers |
| Performance | 10,000 contacts ready in 5 s or less; no main-thread task over 50 ms from parsing |
| Limits | 50 files, 50 MiB, 50,000 contacts, 500 Standard columns |

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I Static | Pass: a static page; conversion happens in the reader's browser. |
| II Simplicity | Pass, with three dev dependencies awaiting approval. The engine is split into parse, normalize, schema and write because each is tested on its own. |
| III Jigsaw | Pass: route in `config.php`, a page file per locale, partials, `_redirects` from the existing listener. |
| IV Languages | Pass: all copy in `lang/`, eight locales, plurals per R10; CSV headers stay English by spec. |
| V Accessibility | Pass: native inputs, a `<label>` for the drop zone's picker, `aria-live`, a captioned table, 44 px targets. |
| VI Design system | Pass: tokens only. The tool surface is a card with `shadow-panel`; no new ground. The illustration slot is a reserved tinted panel until the owner's panda. |
| VII Real product | Pass: the page shows the tool itself and no picture of Monica; CTA copy is from the design. |
| VIII URLs | Pass: route, sitemap, lastmod, llms, social card, `WebApplication` and breadcrumb in the JSON-LD. |
| IX Log | Pass: a `changes.php` entry. |
| X Fast | **Justified deviation** (Complexity Tracking): a worker chunk loaded on this page only. `app.js` stays the one script. |
| XI Short | Pass: every artifact under its cap. |

## Project Structure

```text
source/<locale>/tools/vcard-to-csv.blade.php   # 8 files (slugs in config.php)
source/_partials/vcard-to-csv/                  # page, hero, converter (+ files, issues, settings, preview, download, done), how, formats, privacy
source/assets/tools/vcard-sample.vcf            # fictional sample for "Try it with a sample file"
source/_assets/js/app.js                        # registers Alpine.data('vcardConverter')
source/_assets/js/tools/contact-engine/         # types, decode, split, unfold, content-line, values, normalize, schema, profiles/{standard,google,outlook}, guard, csv, search, diagnostics
source/_assets/js/tools/vcard-to-csv/           # controller.ts, worker.ts, protocol.ts, download.ts
tests/contact-engine/                           # Vitest: unit and golden
tests/fixtures/vcard/                           # synthetic .vcf per exporter, version and edge case
tests/fixtures/presets/                         # Google's template, Microsoft's sample (pinned)
tests/e2e/                                      # Playwright
lang/<locale>.php                               # tools.vcardToCsv.*, meta.vcardToCsv.*, nav and footer labels
config.php, bootstrap.php                       # route, pageless `tools`, lastmod, llms, redirect
tsconfig.json, vitest.config.ts, playwright.config.ts
```

The nav link goes in the Resources menu's aside, under the comparisons, as a "Free tools" section. The footer gets a "Free tools" section under Comparisons. Partials follow the design's sections. Copy is server-rendered in its default (empty) state, and the converter is `js-only` with a `<noscript>` explanation. It is marked `data-md-skip` so the page's Markdown copy keeps the explanatory sections and the FAQ.

## Design adaptations

The design's own header, footer and inline styles give way to the site's partials and utilities. "Free tools" in the design's header becomes the Resources menu entry (spec FR-011). The design's breadcrumb loses its middle crumb. The Outlook choice reads "Microsoft Outlook (English)" (R4).

## Complexity Tracking

| Deviation | Why | Simpler alternative rejected because |
| :--- | :--- | :--- |
| A worker chunk beside `app.js` (X) | Parsing 50,000 cards on the main thread freezes the page (spec FR-008) | Chunked parsing on the main thread still blocks on one large file and cannot be cancelled cleanly |
| New top-level `tests/` and three config files at the root (layout table) | Nothing in the repository tests JavaScript today | Tests beside the sources would be built by Vite's scan and Tailwind's `@source` |
| `.claude/CLAUDE.md` amended | Adds the tool's rows to "Where things go", the `tools` prefix, and the test commands | none |

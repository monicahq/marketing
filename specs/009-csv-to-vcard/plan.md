# Implementation Plan: Free CSV to vCard converter

**Branch**: `2026-12-09-csv-to-vcard` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary

A page in eight locales at `/<locale>/tools/csv-to-vcard/` (translated slugs, R14), the sibling of the vCard to CSV converter. Its worker reads CSV files with a reader written in the shared contact engine, suggests a mapping from fixed aliases, turns rows into the engine's `Contact`, and writes one `.vcf` in 2.1, 3.0 or 4.0 through one profile per version. Decisions in [research.md](research.md), types in [data-model.md](data-model.md), interfaces in [contracts/](contracts/).

## Technical Context

| | |
| :--- | :--- |
| Language | TypeScript (engine, worker, controller) bundled by Vite; Blade and PHP for the page |
| New dependencies | None at runtime. `ical.js` as a dev dependency for independent 3.0 and 4.0 validation, **owner approval needed** (R11) |
| Storage | None. Worker memory only, freed by terminating it |
| Testing | Vitest (unit, golden per version, round trip with the first tool), Playwright in three browsers, `npm run build` |
| Target | Current evergreen browsers, desktop and mobile, module workers |
| Performance | 10,000 rows ready in 5 s or less; no main thread task over 50 ms from parsing |
| Limits | The first tool's `LIMITS`: 50 files, 50 MiB, 50,000 rows, 500 columns per file |

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I Static | Pass: conversion in the reader's browser. |
| II Simplicity | Pass: no runtime dependency; the engine grows by a reader, a mapping and a writer, each tested alone. One dev dependency awaits approval. |
| III Jigsaw | Pass: route in `config.php`, a page file per locale, partials, no new listener. |
| IV Languages | Pass: copy in `lang/` for eight locales; aliases are engine data, not copy (R5); vCard syntax is never translated. |
| V Accessibility | Pass: native selects with visible labels per mapping row, `aria-live` summaries, captioned tables, status in text and icon. |
| VI Design system | Pass: the first tool's surface and tokens. Illustration slot reserved until the owner's panda (FR-016). |
| VII Real product | Pass: the page shows the tool; compatibility named only once checked (R15). |
| VIII URLs | Pass: route, sitemap, lastmod, llms, social card, `WebApplication` and breadcrumb. |
| IX Log | Pass: a `changes.php` entry. |
| X Fast | Pass, under the first tool's justified deviation: a controller and a worker fetched on this page only; `app.js` gains a hook, not code. |
| XI Short | **Exceeded**: `spec.md` is over 120 lines (eight stories); the pull request says so. Everything else is under its cap. |

## Project Structure

```text
source/<locale>/<slug>.blade.php                 # 8 files, slugs in R14
source/_partials/csv-to-vcard/                   # page, hero, converter (+ files, csv-settings, mapping, issues, preview, export, done), how, example, fields, versions, privacy, faq
source/assets/tools/csv-sample.csv               # fictional sample: several emails, an unmapped column, an ambiguous birthday
source/_assets/js/app.js                         # one more lazy hook: data-csv-converter
source/_assets/js/tools/contact-engine/
  decode.ts                                      # decodeText shared, decodeFile unchanged in behaviour (R2)
  csv-read.ts, csv-detect.ts                     # R1, R3, R4
  mapping/registry.ts, aliases.ts, suggest.ts, validate.ts   # R5, R6
  map-row.ts                                     # row to Contact, R7, R8, data-model eligibility
  csv-batch.ts                                   # files, schemas, mappings, preview, export
  vcard/profiles.ts, fold.ts, serialize.ts       # contracts/vcard-output.md
  types.ts                                       # additions only
source/_assets/js/tools/csv-to-vcard/            # controller.ts, worker.ts, handler.ts, protocol.ts
source/_assets/js/tools/shared/download.ts       # moved from vcard-to-csv/, takes a MIME type
tests/fixtures/csv/                              # synthetic CSV per exporter, delimiter, encoding and edge case
tests/contact-engine/golden-vcard/               # <fixture>.<version>.vcf
tests/contact-engine/csv-*.test.ts, mapping.test.ts, vcard.test.ts, roundtrip.test.ts
tests/e2e/csv-*.spec.ts                          # quickstart scenarios
lang/<locale>.php                                # csvToVcard.*, meta.csvToVcard.*, menu and footer labels
config.php                                       # route, lastmod, llms Tools section
specs/009-csv-to-vcard/import-check.md           # R15
```

Links: the Resources menu's Free tools list and the footer gain the tool; each converter's page links to the other near its formats section (FR-015). The converter is `js-only` with a `<noscript>` explanation and `data-md-skip`, as in the first tool.

## Design adaptations

The first tool's page is the reference (spec Assumptions). The mapping panel follows product spec §4.3 and §4.4: three columns on desktop (heading, sample, destination), a card per column on a phone. CSV settings sit in a native `<details>`, open only when detection is uncertain. The product spec's middle "Free tools" crumb and its ZIP option are dropped (spec Clarifications).

## Complexity Tracking

| Deviation | Why | Simpler alternative rejected because |
| :--- | :--- | :--- |
| `spec.md` over its cap (XI) | Eight independently testable stories, each with its own scenarios | Merging stories would hide what can ship alone |
| `download.ts` moved to `tools/shared/` | Both tools download a file | Importing across tool folders couples them |
| `.claude/CLAUDE.md` and `tools/README.md` amended | The tool's rows in "Where things go" and the README's table | none |

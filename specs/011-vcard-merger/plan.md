# Implementation Plan: Free vCard merger

**Branch**: `2026-12-09-vcard-merger` | **Date**: 2026-12-09 | **Spec**: [spec.md](spec.md)

## Summary

A page in eight locales at `/<locale>/tools/vcard-merger/` (translated slugs, R11), the fourth free tool. Its worker reads files with the viewer's session (R1), keeps the reader's file order (R3), plans the merge and builds it: in preserve mode as byte ranges of the reader's own files, which the page joins with `File.slice()` (R4); in convert mode by rewriting each line into 3.0 or 4.0 with a new transcoder that keeps photos, groups and custom properties and lists what the target cannot hold (R6, R7). The page draws the design file's workspace with Alpine, text bindings only. Decisions in [research.md](research.md), types in [data-model.md](data-model.md), messages in [contracts/worker-protocol.md](contracts/worker-protocol.md).

## Technical Context

| | |
| :--- | :--- |
| Language | TypeScript (engine, worker, controller) bundled by Vite; Blade and PHP for the page |
| New dependencies | None (ical.js is already a dev dependency for reading output back in tests) |
| Storage | None. The `File` objects on the page and the worker's memory, both dropped on Start over |
| Testing | Vitest (plan, preserve byte equality, transcode per target, round trip), Playwright in three browsers, `npm run build` |
| Target | Current evergreen browsers, desktop and mobile, module workers |
| Performance | 5,000 contacts in three files read and built in 3 s or less; 50,000 measured and reported |
| Limits | The engine's `LIMITS` (50 files, 50 MiB, 50,000 records); `BINARY_LIMIT` for a value kept in convert |

## Constitution Check

| Principle | Status |
| :--- | :--- |
| I Static | Pass: everything happens in the reader's browser. |
| II Simplicity | Pass: no dependency; the viewer's session reused unchanged; new engine code is one `merger/` module and one transcoder. |
| III Jigsaw | Pass: route in `config.php`, a page file per locale, partials, no new listener. |
| IV Languages | Pass: copy, loss reasons and diagnostics in `lang/` for eight locales; Russian counts phrased as label and number; property names never translated. |
| V Accessibility | Pass: Move up and Move down buttons beside drag, radio cards are native radios, one polite live region for add, remove, move, validation and completion, status in text and icon. |
| VI Design system | Pass: the earlier tools' surface, `mn-*` controls and icons; no new shadow. Illustration slot reserved (FR-016). |
| VII Real product | Pass: the sample files are fictional and labelled; the invitation claims no import into Monica. |
| VIII URLs | Pass: route, sitemap, lastmod, llms, social card, `WebApplication` and breadcrumb. |
| IX Log | Pass: a `changes.php` entry. |
| X Fast | Pass, under the tools' justified deviation: a controller and a worker fetched on this page only; `app.js` gains one hook. |
| XI Short | Pass: every artifact under its cap (`spec.md` trimmed to 118 lines). |

## Project Structure

```text
source/<locale>/<slug>.blade.php                  # 8 files, slugs in R11
source/_partials/vcard-merger/                    # page, hero, merger (+ drop, files, file-row, summary, output, filename, preview, build, done, states), how, versions, privacy, tools, faq, cta
source/assets/tools/merger-*.vcf                  # three fictional sample files (R12)
source/_assets/js/app.js                          # one more lazy hook: data-vcard-merger
source/_assets/js/tools/contact-engine/
  types.ts                                        # additions only: `encoding-mixed`, `property-lost`
  merger/types.ts, plan.ts, build.ts              # R2 to R5, the plan and the two builds
  vcard/transcode.ts                              # R6, R7: one card's lines into 3.0 or 4.0
source/_assets/js/tools/vcard-merger/             # controller.ts, worker.ts, handler.ts, protocol.ts
tests/fixtures/merger/                            # synthetic: BOM and no final break, windows-1252, mixed versions, photos and X- properties, unterminated and no VERSION, hostile markup
tests/contact-engine/merger-plan.test.ts, merger-build.test.ts, transcode.test.ts
tests/e2e/merger-*.spec.ts                        # quickstart scenarios
lang/<locale>.php                                 # vcardMerger.*, meta.vcardMerger.* (with ogImage), menu and footer labels
config.php                                        # route, lastmod, llms Tools section
```

Links: the Resources menu's Free tools list and the footer gain the tool; the three other tools link to it in their related tools block (FR-014). The workspace is `js-only` with a `<noscript>` explanation and `data-md-skip`, as in the other tools. `.claude/CLAUDE.md` ("Where things go", "The free tools") and `tools/README.md` gain the merger.

## Design adaptations

The design file is the reference for layout, states and English copy. Departures: the site's own header, footer and breadcrumb (Home then the tool); the `x-import` design system components become `mn-*` markup and the site's icon partial; the drag handle reorders with native drag events on desktop only, the arrow buttons everywhere; the loss table becomes a stacked list under `sm`, so the page never scrolls sideways. Under `lg` (1024 px) settings stack below the files.

## Complexity Tracking

| Deviation | Why | Simpler alternative rejected because |
| :--- | :--- | :--- |
| A fourth worker and controller | Records never live on the page's thread, as in the other tools | Parsing on the page freezes it at a few thousand cards |
| A line level transcoder beside `serializeCard` | Convert must keep photos, groups and `X-` properties (R6) | `serializeCard` writes only what `Contact` holds |
| `.claude/CLAUDE.md` and `tools/README.md` amended | The tool's rows in "Where things go" and the README | none |

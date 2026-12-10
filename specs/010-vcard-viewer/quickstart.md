# Quickstart: Free vCard viewer

```sh
npm test && npm run typecheck      # engine, ranges, selectors; converters' golden files unchanged
npm run build && npm run test:e2e  # page in Chromium, Firefox, WebKit
npm run serve                      # /en/tools/vcard-viewer/
```

| # | Scenario | Expected |
| :--- | :--- | :--- |
| 1 | "Try with sample contacts" | 2 files listed; first readable contact (Alice Martin) selected; summary counts reconcile |
| 2 | Alice Martin, Overview | two emails (home, work), mobile and work phones, birthday "March 12" without a year, multiline note intact |
| 3 | Properties tab | `X-` property marked Custom; grouped `item1.X-ABLabel` shown with its group; photo as Binary data with its size |
| 4 | Raw vCard tab | "Original decoded text", wraps; toggle no-wrap; copy gives the full record |
| 5 | Search `elise 0612`, then filters Has birthday + Missing email | the expected record; count "N of M records"; totals unchanged |
| 6 | Filter hides the selected contact | first visible readable one selected, or "No contact selected" |
| 7 | "Download vCard" on record 2 of `tests/fixtures/viewer/bom-crlf-multibyte.vcf` | bytes equal to that record's slice of the fixture |
| 8 | Broken card fixture | unreadable record with an error and its raw text; others readable; the photo URI was not requested |
| 9 | Hostile markup fixture | names, notes and filename shown as text; no script runs, no request |
| 10 | 51 files, or 60 MB | nothing added, reason stated |
| 11 | 5,000 synthetic contacts | first results within 2 s; search answers within 200 ms; cancel mid-read keeps open files |
| 12 | 390 px wide | list first; contact opens full width; Back restores search, scroll and focus |
| 13 | Request interception, whole session | no request carries a canary value, filename or diagnostic |
| 14 | Dark theme, keyboard only, 320 px | tabs by arrows, visible focus, no page-level horizontal scroll |
| 15 | JavaScript off | hero, how it works, CTA, tools and FAQ readable; notice says the viewer needs JavaScript |

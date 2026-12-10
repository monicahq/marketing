# Quickstart: Free CSV to vCard converter

```
npm test && npm run typecheck   # engine, fixtures, golden files, round trip
npm run build                   # site, dead links, SEO check
npm run test:e2e                # Chromium, Firefox, WebKit against build_production/
npm run serve                   # http://localhost:8000/en/tools/csv-to-vcard/
```

Fixtures are in `tests/fixtures/csv/`, all fictional. `UPDATE_GOLDEN=1 npm test` rewrites golden files: read the diff first.

## Scenarios (each one is an e2e test, run by hand too)

| # | Do | Expect |
| :--- | :--- | :--- |
| 1 | Add `common-headings.csv` | Every column mapped; download gives `contacts.vcf` of 3.0 cards, as `golden-vcard/common-headings.3.0.vcf` |
| 2 | Add a Standard CSV written by the first tool | No manual mapping; numbered emails, phones, addresses and websites keep their types |
| 3 | Add `crm-export.csv` | Customer ID unmapped; "Portable" unmapped until set to Phone; download asks to acknowledge |
| 4 | Map two columns to Company | Both rows explain the collision; download disabled until one changes |
| 5 | Add `ambiguous-dates.csv` | Birthdays reported as ambiguous; choosing D/M/Y fills them; preview follows |
| 6 | Switch to 2.1, then 4.0 | Warning counts change (nickname, yearless birthday); preview follows |
| 7 | Add `semicolon-1252.csv` | Detection warning, settings open; switching encoding restores accents |
| 8 | Add `report.xlsx` | "Could not be read" with the save-as-CSV help; other files unaffected |
| 9 | Add two files with equal headings and one other | Two mappings; "Apply to matching files" offered for the pair only |
| 10 | Add `synthetic-10000.csv`, then cancel | Progress shown, page responsive; cancel returns to empty within a second |
| 11 | Full run with canary values | No request carries a canary, success or failure |
| 12 | JavaScript off | Static sections and FAQ read; the converter says it needs JavaScript |

Each in light and dark, at 320 px, with the keyboard alone, in German and Chinese.

## Before the pull request

- `import-check.md` rows filled for every application the page names (R15).
- `npm run og -- csvToVcard`, cards looked at; `changes.php` entry; the 008 golden files unchanged.

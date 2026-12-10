# Import check (R15)

The golden files in `tests/contact-engine/golden-vcard/` parse with ical.js in every version, and read back through the first converter's own reader. That proves the files are well formed. It does not prove that each address book keeps every field. That needs a real import, by hand, into each application below.

## Imports, still to be done by hand

| Application | File | Version | Result |
| :--- | :--- | :--- | :--- |
| iOS Contacts, through iCloud.com | `many-values.3.0.vcf`, `common-headings.3.0.vcf`, `rtl-cjk.3.0.vcf` | 3.0 | not checked yet |
| Google Contacts | the same three | 3.0 | not checked yet |
| Outlook.com | `many-values.2.1.vcf`, `many-values.3.0.vcf` | 2.1, 3.0 | not checked yet |
| Android Contacts | `many-values.3.0.vcf`, `partial-dates.4.0.vcf` | 3.0, 4.0 | not checked yet |

For each, note the fields that did not arrive, labels that changed (Outlook is known to flatten email types), and how the names look in the application's list. Fix what does not land before the tool is advertised for that application.

## Timing

50,000 rows (`node scripts/fixtures/synthetic.mjs`, `synthetic-50000.csv`, 5.8 MB, 10 columns) through the engine, measured in Node on an Apple M1 Pro on 2026-12-10:

| Step | Time |
| :--- | :--- |
| Read, detect, map and check every row | 231 ms |
| Write 50,000 vCard 3.0 cards (12.3 MB) | 296 ms |

In Chromium, `tests/e2e/csv-performance.spec.ts` has 10,000 rows ready in well under its 5 second budget, with no task on the page's thread over 50 ms when it runs alone. Under the full parallel suite on the same machine one task reached 147 ms, inside the 150 ms CI allows for that reason.

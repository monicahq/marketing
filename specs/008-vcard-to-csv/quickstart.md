# Quickstart: validating the converter

```sh
npm ci
npm test                 # Vitest: engine unit and golden tests
npm run typecheck        # tsc --noEmit
npm run build            # Vite, Jigsaw production build, dead links, SEO check
npx playwright install   # once
npm run test:e2e         # Playwright against build_production/, three browsers
```

## Scenarios (each one is an e2e test, run by hand too at `npm run serve`)

| # | Do | Expect |
| :--- | :--- | :--- |
| 1 | Open `/en/tools/vcard-to-csv/` with JavaScript off | The hero, the sections and the FAQ render; the converter is replaced by the "needs JavaScript" notice |
| 2 | Add `tests/fixtures/vcard/apple-icloud.vcf` | One file listed with its version and count; preview of 20 rows; "Download CSV" names the count |
| 3 | Download | `contacts.csv` equals `tests/contact-engine/golden/apple-icloud.standard.csv` byte for byte; "Your CSV is ready" |
| 4 | Add `mixed-broken.vcf` too | The issue summary counts skipped cards and warnings; the list names file, record, property and never a value |
| 5 | Untick every column | Download disabled with its reason; "Reset defaults" restores the nine |
| 6 | Choose `;` and turn the BOM off | Preview unchanged; the file uses `;` and starts without `EF BB BF` |
| 7 | Choose Outlook with `many-values.vcf` | Warning names the contacts losing values; "Use Standard CSV instead" switches back |
| 8 | Add `synthetic-10000.vcf` | Ready within 5 s on a desktop; the progress bar moves; the page scrolls while reading |
| 9 | Cancel during scenario 8 | Back to the empty state within 1 s |
| 10 | Any scenario, with requests intercepted | No request after the page load carries fixture data (names, emails, phones) |
| 11 | Keyboard only, light and dark, 375 px wide | Every action reachable with a visible focus; no horizontal page scroll |
| 12 | `/fr/outils/vcard-en-csv/` | French copy; English CSV headers; `/fr/outils/` answers 302 to it in production |

## Before the pull request

- Import `golden/*.google.csv` into a test Google account and `golden/*.outlook.csv` into Outlook.com and classic Outlook (English), with fictional contacts only; record the result in the pull request.
- Open `formula-injection.standard.csv` in Excel, Google Sheets, Numbers and LibreOffice: nothing evaluates.
- `npm run og -- vcardToCsv` and look at the eight cards; a `changes.php` entry exists.

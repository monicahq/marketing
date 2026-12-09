# Research: vCard to CSV

Each entry is a decision, why, and what was rejected.

## R1. Parser: our own, no dependency

ical.js, vcf, vcard-parser, vcard4-ts and vcard4 were run against the same fixtures (2.1 QP and CHARSET, soft breaks, bare types, folded PHOTO, Apple groups, quoted params, partial dates, a garbage line, `tel:` URIs). None decodes 2.1 quoted-printable or applies `CHARSET`. ical.js (the best for 3.0 and 4.0) aborts the whole file on one bad line. vcf and vcard-parser corrupt quoted parameters, and vcard-parser merges every card into one. vcard4-ts rejects bare 2.1 types, and vcard4 is 4.0 only.
**Decision**: a dedicated TypeScript parser in four stages: card splitter → unfolder (fold = line break followed by a space or tab; a trailing `=` also joins lines in a QP value) → content-line parser following the RFC 6350 §3.3 grammar → per-version value decoding. ical.js's `parse.js` is the model for quoted parameters, not a dependency.
**Rejected**: ical.js plus a 2.1 pre-pass (the pre-pass is most of a tokenizer, and it adds 23 KB under MPL-2.0).

## R2. Encoding

**Decision**: a BOM wins (UTF-8, UTF-16 LE or BE). Otherwise strict UTF-8 (`TextDecoder('utf-8', {fatal: true})`). If that fails, use the first `CHARSET=` found in an ASCII scan. Failing that, windows-1252 with `encoding-assumed`. A QP value is decoded to bytes and then through its own `CHARSET` (or else the file's encoding). `TextDecoder` exists in workers and knows every WHATWG label; an unknown label gives `charset-unsupported`, never a silent replacement.

## R3. Google Contacts preset

**Source**: Google's official import template (pinned at `tests/fixtures/presets/google-template.csv`, plain ASCII, no BOM) and help page support.google.com/contacts/answer/15147365. The current names are `First Name`, `E-mail 1 - Label`, …; `Given Name` is the pre-2022 format. Google matches by header name, accepts `YYYY-MM-DD` and `--MM-DD`, and joins labels with ` ::: `.
**Decision**: the template's names, in its order, with numbered groups (E-mail, Phone, Address, Website) sized to the batch as Standard does, and `Event 1` for the anniversary. Encoding is UTF-8 with no BOM, comma, CRLF. Categories go to `Labels`, joined with ` ::: `. One value per group, never ` ::: ` inside a value cell.

## R4. Outlook preset

**Source**: Microsoft's official sample (pinned at `tests/fixtures/presets/outlook-sample.csv`, from support.microsoft.com "Create or edit CSV files to import into Outlook"). Classic Outlook requires headers in Outlook's own language. Outlook.com asks for UTF-8 and matches by name.
**Decision**: the sample's 92 headers, English (US), labelled "Microsoft Outlook (English)" in the interface. UTF-8 with a BOM, comma, dates `M/D/YYYY`. Fixed slots: emails → `E-mail Address`, `E-mail 2 Address`, `E-mail 3 Address`. Phones by type: cell → `Mobile Phone`; work → `Business Phone`, `Business Phone 2`; home → `Home Phone`, `Home Phone 2`; fax → `Business Fax`, `Home Fax` or `Other Fax`; pager → `Pager`; car → `Car Phone`; anything else → `Other Phone`. Addresses: work → Business, home → Home, other → Other, and a second one of a kind takes a free block or is dropped. The first URL → `Web Page`. Categories are joined with `;`. A value with no slot, or a birthday with no year, counts toward `presetDropped` and the warning offering Standard CSV.
**Rejected**: the Outlook.com header set (one user post from 2022, no primary source). Localised Outlook headers (no primary source for seven languages; deferred and stated in the FAQ).

## R5. Formula injection

**Decision**: OWASP's policy. A cell gets a leading `'` when it starts with `=`, `+`, `-`, `@`, a tab, CR or LF, or with one of those after leading Unicode whitespace, or with a full-width `＝ ＋ － ＠`. It applies to every column, headers excluded (they are ours), and to labels and notes alike. In the Google and Outlook presets, a phone column whose value is only `+`, digits, spaces and `().-/` is left as it is: it cannot hold a function or a reference, and an apostrophe there would be imported into the address book. This is checked in the real import and stated in the FAQ.
**Rejected**: quoting alone (it does not stop execution), and a tab prefix (it is visible in Google Sheets).

## R6. CSV writing

RFC 4180: CRLF, and a field is quoted when it holds the delimiter, `"`, CR or LF, with `"` doubled. Every row has the header's length (asserted). Standard columns cap at 500, and above that `too-many-columns` blocks the export with the reason, never a cut. The bytes come from `TextEncoder`, BOM prepended, and are transferred to the page as an `ArrayBuffer`.

## R7. Where the code runs

- **TypeScript through Vite**, which strips types with esbuild, so nothing new is needed to build. `typescript` (dev) adds `tsc --noEmit` as a check.
- **Worker**: `new Worker(new URL('./worker.ts', import.meta.url), {type: 'module'})`, which Vite emits as its own chunk under `/assets/build/`. It is fetched only by the converter page.
- **Controller**: an `Alpine.data('vcardConverter')` registered from `app.js`, so there is still one script on every page (a few KB more). The engine, the heavy part, lives in the worker chunk.
- **Rejected**: a second page entry (`vite()` per page). Turbo cannot run a script added by a body swap, so the converter would break on a Turbo visit.

## R8. Tests

**Decision**: Vitest (dev) for the engine, with golden fixtures compared byte for byte. Playwright (dev) for the browser: Chromium, Firefox and WebKit, request interception (SC-003), downloads, keyboard. Both run in CI. Synthetic fixtures only.

## R9. Privacy and route

Pirsch records the URL and the referrer only; nothing the tool holds ever reaches a URL, so it stays. A route-level CSP is not added: Turbo visits never receive the document's headers, so it would protect only some visits. The guarantee is instead the worker contract (no network API) plus the interception test. The slug is nested (`/en/tools/vcard-to-csv/`), so the future tools share a prefix. `tools` is `pageless` and gets a 302 (not 301: it becomes an index with the second tool, and browsers keep a 301 for good) to the converter through the existing `_redirects` listener, as `features` does.

## R10. Plurals

`t()` cannot choose a plural form. Counted strings carry `one` and `other` in `lang/`, and the controller picks with `Intl.PluralRules(languageTag)` (French counts 0 as `one`). Russian and Chinese write both forms as a label and a number, as CLAUDE.md requires. Numbers go through `Intl.NumberFormat`.

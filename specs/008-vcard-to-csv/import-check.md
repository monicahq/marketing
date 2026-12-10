# Import check: Google Contacts and Outlook presets

FR-009: neither preset is advertised until a real import has landed every value in the right field. Fictional contacts only (the fixtures in `tests/fixtures/vcard/`), into test accounts.

## How

1. `npm test` so `tests/contact-engine/golden/` is current.
2. Import each `*.google.csv` into a test Google account (contacts.google.com, Import).
3. Import each `*.outlook.csv` into Outlook.com (People, Manage contacts, Import contacts) and into classic Outlook in English (File, Open & Export, Import/Export, Comma Separated Values).
4. Open each imported contact and compare it with the fixture. Record anything in the wrong field, missing or garbled below, fix the profile, regenerate the goldens and import again.

## Fields to check on every contact

Name parts and nickname, every email with its label, every phone with its label (an extension such as `;ext=42` included), every postal address with its label, company, department and job title, birthday (with and without a year), anniversary, website, notes on several lines, labels or categories, and accented, Arabic, Hebrew and CJK text.

## Results

| File | Google Contacts | Outlook.com | Classic Outlook (English) |
| :--- | :--- | :--- | :--- |
| apple-icloud | not yet checked | not yet checked | not yet checked |
| google | not yet checked | not yet checked | not yet checked |
| outlook-21-qp | not yet checked | not yet checked | not yet checked |
| thunderbird | not yet checked | not yet checked | not yet checked |
| many-values | not yet checked | not yet checked | not yet checked |
| partial-dates | not yet checked | not yet checked | not yet checked |
| rtl-cjk | not yet checked | not yet checked | not yet checked |

## Performance

Measured with `tests/e2e/performance.spec.ts` and the engine benchmark: 50,000 contacts read in 0.63 s and written in 0.17 s in Node on an Apple silicon laptop. In Chromium, 10,000 contacts are ready to download 0.3 s after the file is chosen, with no task on the page's thread over 50 ms (none was reported at all).

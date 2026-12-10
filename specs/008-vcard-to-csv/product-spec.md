# Free vCard to CSV Converter — Product, Design & Technical Specification

**Product:** Monica Free Tools  
**Status:** Proposed MVP  
**Canonical route:** `/tools/vcard-to-csv`  
**Audience:** Claude Design, Claude Code, product and QA  
**Architecture decision:** Jigsaw + Alpine.js + TypeScript; client-side processing only.

## 1. Purpose

Build a genuinely useful, free online converter that transforms vCard contact files into CSV files suitable for spreadsheets and contact-management applications. The tool must attract qualified organic traffic and introduce users to Monica without blocking the conversion behind an account or sales funnel.

### Goals

- Convert one or multiple contact files quickly and reliably.
- Preserve as much contact information as CSV can represent.
- Make the conversion understandable through a preview and explicit warnings.
- Keep contact data on the user's device.
- Establish reusable UI components and a contact-processing engine for future tools.
- Generate qualified traffic and measure voluntary visits to Monica.

### Non-goals

No contact editing, merging, deduplication, cloud storage, direct CRM imports, AI, login, paid tiers, or server-side conversion in the MVP. Do not promise perfect lossless conversion: CSV cannot represent every vCard property naturally.

## 2. User stories

- As an iPhone user, I can convert an exported iCloud contact file into a spreadsheet.
- As a user migrating between address books, I can export contacts into a destination-specific CSV format.
- As a privacy-conscious user, I can convert sensitive contact information without uploading it to a server.
- As a user with thousands of contacts, I can preview and export my data without freezing the interface.
- As a user with multiple phone numbers and emails per contact, I can retain those values in the standard CSV export.
- As a user with malformed records, I can understand which records or fields could not be converted.

## 3. Functional specification

### 3.1 Import

- Support `.vcf` and `.vcard`, case-insensitively, with a native multiple-file picker and drag and drop.
- Support files containing one or many `BEGIN:VCARD` / `END:VCARD` blocks.
- Support vCard 2.1, 3.0 and 4.0, including mixed-version batches where possible.
- Do not rely solely on MIME types or filename extensions: inspect file contents.
- Append newly selected files to the current batch; allow individual removal and clear all.
- Preserve input file order and contact order. Never silently deduplicate.
- Display filename, file size, detected versions, valid contact count and warning/error count.
- Initial proposed resource limits: 50 files, 50 MiB total, 50,000 contacts. Enforce and document these limits locally; validate through performance tests before release. Never require payment to exceed a limit.
- Allow cancellation while processing; keep the interface usable.

### 3.2 Preview and summary

Display the number of files, contacts available for export, contacts skipped, and warnings. Show a horizontally scrollable table with the first 20 records by default and pagination if more records exist. Use the actual current export columns; preview must update when configuration changes. Use text-only rendering for imported values.

Allow searching the preview by name, email or phone if inexpensive. Search filters the preview only, not the exported dataset; explicitly indicate this. Show empty values as an em dash visually, but export empty strings. Do not render contact photographs.

### 3.3 Export profiles

| Profile | Behavior |
|---|---|
| Standard CSV | Default. User-selectable columns, dynamic repeated fields, comma or semicolon delimiter, UTF-8 with BOM by default for spreadsheet compatibility. |
| Google Contacts | Verified Google Contacts CSV headers and supported field mapping. |
| Microsoft Outlook | Verified Outlook CSV headers and supported field mapping for the supported locale/version. |

Before implementing destination profiles, inspect official documentation and obtain current example exports/templates. Pin representative fixtures in tests. Do not assume that all Outlook variants or locales share headers. Label the supported locale/version when needed. Keep preset headers, delimiter and encoding fixed to the verified format. Do not advertise a preset until round-trip import compatibility has been checked. If a target cannot preserve multiple values, show a warning and offer Standard CSV as a fallback.

### 3.4 Column selection (Standard CSV)

Default selection: first name, last name, full name, email addresses, phone numbers, birthday, company, postal addresses and notes. Additional fields are available through a compact expandable panel. Provide select all, reset defaults and select none; disable download if no fields are selected. Column groups retain predictable order. No arbitrary drag-to-reorder in MVP.

| Normalized field | vCard property |
|---|---|
| First, last, additional names, prefix, suffix | `N` |
| Full name | `FN` |
| Nickname | `NICKNAME` |
| Emails and types | `EMAIL` |
| Phones and types | `TEL` |
| Company, department, organizational units | `ORG` |
| Job title | `TITLE` |
| Role | `ROLE` |
| Birthday | `BDAY` |
| Anniversary | `ANNIVERSARY` |
| Postal address components and types | `ADR` |
| Websites | `URL` |
| Notes | `NOTE` |
| Categories | `CATEGORIES` |
| Unique identifier | `UID` |

For structured postal addresses, preserve PO box, extended address, street, city, region, postal code and country. Missing properties must remain empty; do not guess names from email addresses or invent missing birth years.

### 3.5 Repeated values

In Standard CSV, determine the maximum count of each selected repeatable property across all exportable contacts and generate numbered column groups dynamically. Keep original ordering and type labels, including custom labels where understood. Prefer preserving an unrecognized label over incorrectly translating it.

Example:

```csv
First Name,Last Name,Email 1,Email 1 Type,Email 2,Email 2 Type,Phone 1,Phone 1 Type
Alice,Martin,alice@example.com,home,alice@work.example,work,+15145550101,cell
```

Use analogous groups for addresses and websites. Establish a safe maximum generated column count (proposed: 500) and report an explicit error or provide a clearly disclosed alternative if exceeded. Never silently truncate.

### 3.6 Download

- Primary action: `Download CSV — {count} contacts`.
- Default filename: `contacts.csv`; optional profile-specific filenames.
- Generate the output locally using a Blob and object URL; revoke the URL after use.
- Use CRLF record endings, quote fields containing delimiters, quotes or newlines, and escape embedded quotes by doubling them.
- UTF-8 with optional BOM for Standard CSV; destination presets follow their verified requirements.
- Keep the original uploaded files unchanged.
- The download action must never be gated by sign-up.
- After requesting a download, show a success state phrased as `Your CSV is ready` (the browser cannot guarantee that the user saved it).

### 3.7 Warnings and errors

Differentiate fatal file errors, skipped records and nonfatal field warnings. Examples: invalid file, unsupported encoding, malformed card, unrecognized property, skipped photo, incomplete birthday, destination-specific truncation. Provide totals and an expandable issue list with file name, record index and property name; avoid exposing sensitive raw content in diagnostic messages. Let users export valid records after a partial failure with a clear disclosure. Disable export if no valid contacts remain.

## 4. Design specification — Claude Design

### 4.1 Design brief

Design a production-ready responsive page for Monica's marketing website. The result should feel like a useful, trustworthy utility from Monica, not an anonymous SEO converter or a SaaS dashboard. Inspect the existing marketing site, guide pages, Blade layouts, typography, spacing, colors, components, illustrations and dark-mode tokens before creating the design. Treat these existing patterns as the source of truth. Do not introduce a new design system.

Monica's visual identity includes cute, hand-drawn pastel pandas, subtle crayon or watercolor textures, and a calm, approachable tone. Use the illustration sparingly so that the tool remains the focal point. Reuse existing artwork or request a dedicated small illustration of a panda organizing address cards; provide transparent light and dark variants. No generic stock photos, loud gradients, excessive cards, gratuitous shadows, or decorative badges.

### 4.2 Page hierarchy

1. Existing marketing header and breadcrumb (`Home / Free tools / vCard to CSV`).
2. Compact hero: H1, concise explanation, privacy reassurance, optional small panda illustration.
3. Converter interface, visible immediately without excessive scrolling.
4. Contextual success state and Monica CTA after conversion.
5. How it works (three short steps).
6. Supported formats and source applications.
7. Privacy explanation.
8. FAQ.
9. Related free tools and relevant guides (only published links).
10. Existing marketing footer.

Suggested hero copy:

> Free vCard to CSV Converter
>
> Convert your VCF files into spreadsheets or contact lists. Free, private, and entirely on your device.

### 4.3 Desktop layout

Use the existing marketing container width. Keep the interactive tool in a single readable surface, approximately 900–1100 px maximum if consistent with the site. Use a compact header above a generously sized drop zone. After import, present file summary, output profile, optional export settings, preview and download in natural reading order. On wide screens, configuration may use two columns where it improves scanning; the preview should span the full tool width.

### 4.4 Mobile layout

Use a single column, native file picker, stacked controls, large touch targets (target 44 px), and a horizontally scrollable preview with visible scroll affordance. No page-level horizontal overflow. Ensure the download action remains easy to reach. Avoid drag-and-drop as the only import mechanism.

### 4.5 Component states

| State | Required design |
|---|---|
| Empty | Upload zone, file picker, accepted formats, local-processing reassurance. |
| Drag over | Clear outline and background change; no layout shift. |
| Parsing | Determinate progress if reliable, otherwise spinner, status and cancel action. |
| Ready | File list, summary, output selection, settings, preview and primary download. |
| Partial success | Calm warning summary and expandable details; allow valid-record export. |
| Failure | Clear reason and recovery action; preserve other valid files. |
| Download requested | Success confirmation, download again, start over and contextual Monica CTA. |

Design all states in light and dark mode, including hover, focus, disabled and keyboard interaction. Use existing semantic color tokens. Do not communicate status using color alone.

### 4.6 Converter copy and controls

- Drop zone: `Drag and drop your vCard files here` / `Browse files` / `Supports .vcf and .vcard files`.
- Privacy: `Your contacts never leave your device.`
- Export format: `Standard CSV (Excel, Google Sheets)`, `Google Contacts`, `Microsoft Outlook` (only when verified).
- Advanced settings: `Choose columns`, `CSV delimiter`, `UTF-8 BOM (Excel compatibility)`.
- Preview: `Previewing 20 of 248 contacts` (use actual counts).
- Warning example: `3 contacts could not be read. 248 contacts are available for export.`
- CTA after download: `Your contacts deserve more than a spreadsheet.`
- CTA supporting copy: `Remember birthdays, stay in touch, and keep track of the people who matter to you with Monica.`
- CTA link: `Discover Monica`.

### 4.7 Accessibility

Target WCAG 2.2 AA. Use semantic headings, explicit form labels, native buttons and inputs, visible focus, sufficient contrast, keyboard access to every action, and `aria-live` for processing and result summaries. Use meaningful table headers and a caption. Respect reduced-motion preferences. Test with keyboard-only navigation and a screen reader. Decorative artwork gets empty alternative text.

### 4.8 Claude Design deliverables

Produce high-fidelity desktop and mobile designs for empty, ready, warning/error and success states in both themes. Include a component inventory, interaction notes, responsive behavior and references to existing design tokens/components. Use fictional data only. Clearly mark controls that require implementation. The design should be implementable using the existing Blade/Alpine stack, without React or a new CSS framework. Do not implement backend services or change unrelated marketing pages.

## 5. Technical specification — Claude Code

### 5.1 Architecture

Keep Jigsaw as the static page generator. Use Alpine.js for UI state and TypeScript modules for the conversion engine. Inspect the actual repository and build pipeline before selecting file locations or adding dependencies. Use the existing asset bundler if available; if TypeScript is not already configured, add the smallest compatible build step or use typed JavaScript with JSDoc if that avoids an unnecessary architectural change. Explain the decision in the PR.

No new backend, database, API endpoint, SPA framework, CDN-loaded parser or WebAssembly requirement. Rust is deferred until profiling or cross-platform reuse demonstrates a need.

```text
Blade static page
  -> Alpine controller
  -> Web Worker (file decoding, parsing, normalization, export)
  -> typed summaries / paginated preview / export bytes
  -> local browser download
```

Illustrative structure (adapt to the repository):

```text
source/tools/vcard-to-csv.blade.php
source/_partials/tools/
  layout.blade.php
  file-upload.blade.php
  privacy-notice.blade.php
  result-summary.blade.php
  tool-cta.blade.php
assets/js/tools/
  shared/file-download.ts
  contact-engine/
    types.ts
    decode.ts
    parse-vcard.ts
    normalize.ts
    export-schema.ts
    export-csv.ts
    profiles/{standard,google,outlook}.ts
    diagnostics.ts
  vcard-to-csv/
    controller.ts
    worker.ts
    protocol.ts
 tests/contact-engine/
 tests/fixtures/vcard/
 tests/e2e/
```

The engine must not depend on Alpine, DOM, analytics, or site-specific code. Keep parsing, normalization, mapping and serialization separate and testable. No generic platform abstraction beyond reusable components needed by this tool.

### 5.2 Data model

Illustrative TypeScript contracts; refine without losing information:

```ts
interface TypedValue<T> {
  value: T;
  types: string[];
  label?: string;
  preference?: number;
}
interface PostalAddress {
  poBox?: string;
  extended?: string;
  street?: string;
  locality?: string;
  region?: string;
  postalCode?: string;
  country?: string;
}
interface ContactDate {
  raw: string;
  year?: number;
  month?: number;
  day?: number;
}
interface Contact {
  source: { fileIndex: number; recordIndex: number; version?: string };
  uid?: string;
  name: { formatted?: string; given?: string; family?: string;
    additional?: string; prefix?: string; suffix?: string };
  nicknames: string[];
  emails: TypedValue<string>[];
  phones: TypedValue<string>[];
  addresses: TypedValue<PostalAddress>[];
  organization: string[];
  titles: string[];
  roles: string[];
  birthday?: ContactDate;
  anniversary?: ContactDate;
  urls: TypedValue<string>[];
  notes: string[];
  categories: string[];
}
interface Diagnostic {
  severity: 'warning' | 'error';
  code: string;
  fileIndex: number;
  recordIndex?: number;
  property?: string;
}
interface ExportOptions {
  profile: 'standard' | 'google' | 'outlook';
  fields: string[];
  delimiter: ',' | ';';
  bom: boolean;
}
```

Preserve structured values and order internally. Never synthesize missing contact data. Unknown properties and unsupported binary data should be accounted for in diagnostics; do not retain raw photo payloads or expose unsupported fields in telemetry.

### 5.3 Parser requirements

Evaluate maintained vCard libraries against fixtures before choosing one. Prefer a proven parser if it supports the required legacy formats and browser use, has an appropriate license and introduces no network calls. Do not implement the entire grammar with a single regex. If a parser cannot support the full MVP, document its gaps and add narrowly scoped adapters or select a better library.

- Decode UTF-8 (including BOM), UTF-16 with BOM, and declared legacy character sets where supported. Warn about ambiguous or unsupported encoding rather than silently replacing characters.
- Handle CRLF and LF, folded lines and vCard 2.1 quoted-printable soft breaks in the correct order.
- Parse case-insensitive property names, quoted parameters, escaped delimiters, grouped properties such as Apple `item1.EMAIL` and associated labels.
- Support version-specific structured values, TYPE parameters, preferences, text escaping and `tel:` URI values. Preserve phone formatting and extensions where possible.
- Handle multiple cards per file and recover valid cards after malformed records where safe.
- Preserve partial dates, Unicode and multiline notes. Never infer a missing year.
- Skip binary PHOTO/LOGO/SOUND payloads without decoding unnecessary large blobs. Report unsupported properties such as custom `X-*` values when not mapped.
- Never fetch remote URLs referenced by contact properties.

Reference standards: [RFC 6350 (vCard 4.0)](https://datatracker.ietf.org/doc/html/rfc6350), [RFC 2426 (vCard 3.0)](https://datatracker.ietf.org/doc/html/rfc2426), [RFC 4180 (CSV)](https://datatracker.ietf.org/doc/html/rfc4180). Use documented vCard 2.1 behavior and real synthetic fixtures; do not assume all versions share the same grammar.

### 5.4 Export engine

Compute export schema across the complete valid dataset before generating rows. Map each normalized record to the selected schema. Keep headers stable, deterministic and profile-specific. Ensure each row has exactly the header's column count. Show preview using the same mapping logic as the download.

Protect against spreadsheet formula injection. Treat all user-controlled cells as data, including names, notes, labels and phone numbers. Detect dangerous leading characters (`=`, `+`, `-`, `@`, tabs, carriage returns and line feeds, including relevant whitespace bypasses). Use a documented spreadsheet-safe text escaping policy and test it in supported spreadsheet applications. Explain that protection may add a leading apostrophe, including for international phone numbers, and that CSV is not a typed spreadsheet format. For destination-specific imports, verify how protection affects imported values and disclose any trade-off; do not silently claim perfect round trips. Quoting alone does not prevent formula execution. See [OWASP CSV Injection](https://owasp.org/www-community/attacks/CSV_Injection).

### 5.5 Worker and performance

Use a dedicated worker for parsing, normalization and export. Pass File objects or transferable buffers to the worker. Keep the full normalized dataset in the worker and return only summary data and paginated preview rows. Use request IDs to ignore stale results after configuration changes or reset. Terminate and recreate the worker on cancellation or reset as appropriate. Release buffers and object URLs when no longer needed.

Test 100, 1,000, 10,000 and 50,000 synthetic contacts and large embedded photo payloads. Proposed targets: 10,000 ordinary contacts parsed and exportable within 5 seconds on a representative desktop, no long blocking main-thread tasks attributable to parsing, and usable cancellation. These are targets, not benchmark claims; adjust documented limits based on testing. Handle memory pressure and worker failures gracefully. Never fall back to server processing.

### 5.6 Privacy and security

- Process contact files only inside the browser. No uploads, external requests derived from contacts, cloud parsing, localStorage, IndexedDB, or persistence of contact data.
- Bundle dependencies locally; do not load executable code from third-party CDNs.
- Render imported data as text, never `innerHTML` / `x-html`. Do not auto-link or fetch URLs in imported records.
- Audit existing analytics, session replay, error reporting and monitoring integrations. Disable any recording or collection of tool inputs, previews, filenames, raw errors or output; if isolation cannot be guaranteed, disable the integration on this route.
- Consider route-compatible CSP restrictions using the site's deployment mechanism; ensure workers and static assets still function.
- Use synthetic fixtures only in the repository, screenshots and logs.
- Inspect the browser network panel and automated request interception to verify that no contact data leaves the page.
- Clear in-memory references on reset or navigation; do not promise secure memory erasure or deletion of downloaded files.

### 5.7 Internationalization

Use existing localization conventions. All interface text, labels, warnings, FAQs and SEO metadata must be translatable. Standard CSV headers should be stable English by default unless explicitly offering localized headers. Destination profiles must use their verified headers rather than UI translations. Support Unicode names and right-to-left text. Do not publish machine-generated locale pages unless complete and useful.

## 6. SEO and acquisition

**Title:** Free vCard to CSV Converter – Convert VCF Files Online | Monica  
**H1:** Free vCard to CSV Converter  
**Meta description:** Convert VCF and vCard files to CSV for Excel, Google Sheets and contact imports. Free, no account required, and processed on your device.

Candidate keywords (unvalidated): vcard to csv, vcf to csv, vcf to excel, convert vcard to csv, iCloud contacts to csv, Apple contacts to csv, iPhone contacts to Excel, convert vcf to Outlook csv, export contacts to spreadsheet. Have Hermes validate volume, competition, search intent and relevant locales before expanding content.

- Render meaningful HTML at build time: hero, instructions, format explanation, privacy text and FAQs must remain indexable without JavaScript.
- Add canonical URL, localized hreflang where supported, sitemap entry, Open Graph metadata and existing site navigation.
- Use truthful structured data such as WebApplication and BreadcrumbList where appropriate; no invented reviews or ratings. FAQ content must be visible; do not expect FAQ rich results.
- Link from relevant published contact organization guides, and add a `/tools` index when appropriate. Do not link to nonexistent pages.
- Avoid near-duplicate keyword landing pages. Prefer one useful canonical converter and distinct guides for different workflows.
- Ensure the page works with JavaScript disabled as an informative page, with an explanation that conversion requires JavaScript.
- Avoid large hero media or unnecessary dependencies; lazy-load noncritical artwork and keep layout stable.

### FAQ content topics

What is a vCard file? How do I convert VCF to CSV? Can I open the result in Excel? Can I convert multiple files? Which vCard versions are supported? Are my contacts uploaded? What happens to photos and custom fields? Can I import the result into Google Contacts or Outlook? Why are there multiple phone columns? Why do some values have an apostrophe? Use accurate answers tied to implemented behavior.

## 7. Measurement

Use the existing privacy-compatible analytics integration only after auditing it. Events: `free_tool_view`, `conversion_started`, `conversion_completed`, `conversion_failed`, `csv_download_requested`, `monica_cta_clicked`. Allowlisted properties: tool slug, export profile, coarse duration and optionally coarse contact-count bucket if justified; no filenames, contact values, raw diagnostics, file contents or persistent identifiers added by the tool. Respect consent settings. Analytics must never block conversion. A download request is not proof the file was saved.

Measure organic impressions, clicks, query positions, conversion completion rate, CTA clicks and attributable sign-ups if existing privacy controls permit. Establish a baseline before setting targets. Do not infer search demand from the proposed keyword list.

## 8. Test plan

### Unit and fixture tests

- Single and multiple contacts, multiple files, mixed versions 2.1/3.0/4.0.
- Synthetic fixtures representative of Apple/iCloud, Google, Android, Outlook, Thunderbird, Samsung and CardDAV exports; verify actual compatibility before advertising it.
- Folded lines, quoted-printable, legacy encodings, BOM, Unicode, escaped separators, grouped custom labels and preference parameters.
- Repeated emails/phones/addresses/URLs, sparse records, structured names and organizations, partial dates and multiline notes.
- Missing boundaries, malformed records, unsupported encoding, large photos and unknown properties.
- Dynamic columns, deterministic order, empty fields, delimiter handling, escaping, Unicode and formula-injection attempts.
- Google/Outlook profile golden files and real import verification against supported variants using fictional contacts.
- File/contact/column limits and cancellation; no silent loss.

### End-to-end tests

Use the existing browser-test tooling or Playwright if appropriate. Test upload, drag/drop, multiple-file removal, preview paging, field selection, delimiter and BOM changes, preset selection, download content, partial failures, reset, cancellation, light/dark mode, mobile layout and keyboard navigation. Intercept requests and assert that synthetic contact data is never transmitted. Run the production Jigsaw build and verify the canonical page, sitemap and metadata. Test supported current browsers (Chromium, Firefox, Safari/WebKit), including mobile file selection.

## 9. Acceptance criteria / definition of done

- [ ] A user can convert valid `.vcf` and `.vcard` files without an account or network upload.
- [ ] Multiple contacts and multiple files work in one batch without silent deduplication.
- [ ] vCard 2.1, 3.0 and 4.0 supported cases pass fixtures.
- [ ] Standard CSV preserves selected repeated values and their type labels.
- [ ] Preview matches export schema and values; skipped records and fields are disclosed.
- [ ] Google and Outlook presets pass verified import tests, or are explicitly deferred rather than advertised.
- [ ] Unicode, partial dates, delimiters and CSV escaping work; formula protection is tested and documented.
- [ ] Large batches remain responsive within documented limits; cancel/reset works.
- [ ] No contact data is sent through analytics, logs, network calls or third-party scripts.
- [ ] UI matches existing Monica design, is responsive, localized, accessible, and works in both themes.
- [ ] Static SEO content, metadata, canonical route and sitemap are present.
- [ ] Unit, browser and production-build checks pass; synthetic fixtures are committed.
- [ ] README documents architecture, supported formats, limits, commands and known limitations.
- [ ] PR includes scope, tests, screenshots in light/dark and mobile, and explicit deferred items.

## 10. Implementation sequence

1. Inspect the marketing repository, existing design components, localization, analytics and build tooling. Verify destination import schemas and parser options. Record decisions.
2. Create the high-fidelity design and reuse existing components.
3. Implement the reusable contact engine with fixtures and unit tests; ship Standard CSV first internally.
4. Implement the worker protocol and Alpine controller, then all UI states.
5. Add verified export profiles, security checks, local downloads and browser tests.
6. Add static SEO content, related links, privacy-safe measurement and localization.
7. Run cross-browser, accessibility and performance checks. Document any incompatibilities and actual measured limits. Open a focused PR.

## 11. Future tools enabled by the same engine

CSV to vCard, vCard Viewer, vCard Validator, vCard Merger, vCard Splitter, Duplicate Contact Finder, Birthday Calendar Generator, Contact QR Code Generator and contact-format-specific migration tools. Keep the engine modular, but do not implement these tools in this PR. Rust/WASM can be evaluated later for shared native/CLI use or measured performance constraints.

## 12. Instructions for the implementing agents

Do not invent repository paths, design tokens, supported formats, import capabilities, benchmark results or search volumes. Inspect the existing source first. Prefer small maintainable changes and established libraries to unnecessary abstractions. Keep the experience free, local and useful independently of Monica. If a requirement cannot be verified, document it, choose a conservative fallback and do not market it as supported. Do not change unrelated pages or add backend infrastructure.

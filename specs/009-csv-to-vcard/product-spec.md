# Free CSV to vCard Converter — Product, Design & Technical Specification

**Product:** Monica Free Tools  
**Status:** Proposed MVP  
**Canonical route:** `/tools/csv-to-vcard`  
**Audience:** Claude Design, Claude Code, product and QA  
**Architecture:** Existing marketing repository; Jigsaw + Alpine.js + TypeScript; browser-only processing; reuse the contact-engine from the vCard to CSV tool.

## 1. Purpose

Build a free, private converter that turns spreadsheet-based contact lists into vCard files suitable for importing into address books and contact-management applications. This is the second tool in the Monica Free Tools collection and the inverse of the vCard to CSV converter.

### Goals

- Convert CSV contact lists without requiring a specific column layout.
- Automatically suggest field mappings while giving users full control.
- Preserve repeated contact values, international characters and structured data.
- Produce valid vCard 2.1, 3.0 and 4.0 output, with 3.0 as the proposed default.
- Make conversion errors and data loss explicit before downloading.
- Attract qualified organic traffic and introduce Monica without obstructing the task.
- Reuse the existing contact engine, visual components, localization and deployment pipeline.

### Non-goals

No XLS/XLSX parsing in MVP (explain how to save spreadsheets as CSV), contact editing, deduplication, direct Google/Apple/Outlook account connection, remote import, AI, server uploads, accounts, payment or persistent storage of contact data. No automatic splitting of ambiguous full names. Do not claim all address books support every vCard version or field.

## 2. User stories

- As an iPhone user, I can turn a spreadsheet of contacts into a VCF file to import into my address book.
- As a user migrating from a CRM, I can map arbitrary CSV headings to contact properties.
- As a user with multiple phone numbers and emails, I can preserve each value and its type.
- As a user with international contacts, I can retain accents, non-Latin names and international phone numbers.
- As a privacy-conscious user, I can convert contact lists without sending them to a server.
- As a user with several CSV exports, I can combine them into one VCF without losing rows or silently merging contacts.
- As a user with ambiguous dates or malformed rows, I can resolve issues or explicitly export only eligible contacts.

## 3. Functional specification

### 3.1 Import

Support multiple `.csv` files, case-insensitively, through drag and drop and a native file picker. Inspect content instead of trusting MIME types. Recognize comma, semicolon and tab-delimited text; allow `.tsv` as an additional supported extension. Reject binary spreadsheets with a clear instruction to export as CSV. Do not silently interpret arbitrary text as a contact list.

Append newly selected files to the batch. Allow removal and clear all. Preserve file and row order; do not deduplicate. Display file name, size, detected delimiter, encoding, data-row count and diagnostics. Proposed limits: 50 files, 50 MiB aggregate, 50,000 contact rows, subject to benchmarking. Limits must be local, documented and enforced before excessive memory allocation. Provide cancellation.

### 3.2 CSV configuration

For each file, detect delimiter using quote-aware parsing of a bounded sample, checking row-width consistency. Detect UTF-8 BOM and UTF-16 BOM; attempt strict UTF-8 otherwise. If decoding fails, suggest Windows-1252 or other supported legacy encodings without claiming certainty. Allow manual encoding and delimiter overrides. Support UTF-8, UTF-16LE/BE, Windows-1252 and ISO-8859-1 as a proposed initial set; browser encoding labels may alias ISO-8859-1 to Windows-1252, so document actual behavior and test it.

Assume the first non-empty logical record contains headers by default; allow an explicit headerless mode with `Column 1`, `Column 2`, etc. Preserve duplicate/empty headers using stable positional column IDs. Show a small raw parsed table before mapping. Reconfiguration reparses the file and invalidates stale results; preserve mappings only when the column identity can safely be reconciled.

Handle quoted delimiters, doubled quotes, embedded line breaks, CRLF/LF, trailing empty cells and BOM. Do not split lines or columns using naive string splitting. Ignore genuinely blank records and report counts. Flag malformed quoting and inconsistent widths; never silently shift cells. Missing trailing cells may be represented as empty with warning; extra cells must be surfaced and never silently discarded. If record boundaries cannot be recovered reliably, stop parsing the affected file and explain why.

### 3.3 Field mapping (core interaction)

Every source column maps to exactly one destination or `Do not import`. Multiple source columns may map to repeated target properties, but scalar collisions require an explicit resolution. Display source heading, sample values, target selector and status. Unmapped columns are not silently discarded: show a summary and require acknowledgment before exporting when they contain non-empty data.

Suggest mappings with deterministic, case-insensitive, accent-aware aliases and known export schemas. Match specific aliases before generic ones; ambiguous matches remain unassigned. Do not infer identity fields from arbitrary numeric data. Recognize the first converter's standard CSV headers, including indexed fields and associated type columns. Verify Google Contacts and Outlook sample headers against the actual first tool and current representative fixtures before advertising support. Provide a reset, clear all, and re-run auto-map action; never overwrite user choices without an explicit action.

Examples:

| Source heading | Suggested destination |
|---|---|
| First Name / Given Name / Prénom | First name |
| Surname / Family Name / Nom de famille | Last name |
| Display Name / Full Name | Full name |
| E-mail 1 - Value | Email, group 1 |
| E-mail 1 - Type | Email type, group 1 |
| Mobile / Cell Phone | Phone, mobile |
| Work Phone | Phone, work |
| Birthday / Date of Birth | Birthday |
| Organization / Company | Company |
| Comments / Notes | Notes |
| Customer ID | Unmapped unless explicitly assigned |

Offer grouped searchable destination selectors:

| Group | Targets |
|---|---|
| Name | First, last, additional name, prefix, suffix, full name, nickname |
| Email | Email value, email type/label |
| Phone | Phone value, phone type/label |
| Address | PO box, extended address, street, city, region, postal code, country, type/label |
| Work | Company, department, job title, role |
| Dates | Birthday, anniversary |
| Other | Website, notes, categories, UID |
| Ignore | Do not import |

Repeatable fields use explicit numbered groups (email 1, email 2; phone 1, phone 2; address 1, address 2). A type or label column attaches to its matching group; it does not become another contact value. Allow fixed types via a small secondary selector (home, work, mobile, other as appropriate). Do not combine address components from separate groups. Unsupported labels or properties must generate version-specific diagnostics. For scalar fields mapped more than once, require the user to choose one column or remove the collision; no hidden last-write-wins behavior. Repeated notes/categories require clearly defined serialization and no silent loss.

For multiple files, automatically reuse mapping suggestions for matching ordered header schemas, with reviewable per-file mappings. Offer `Apply to matching files` only when the schemas match. A different schema gets its own mapping and cannot silently inherit another file's positional assignments.

### 3.4 Date and value normalization

- Preserve phone numbers and postal codes as strings, including leading zeroes and plus signs. Do not infer country codes or reformat numbers destructively.
- Trim surrounding whitespace in identity and contact value fields; preserve meaningful note whitespace and line breaks.
- Do not split full names into first/last names heuristically. If only full name exists, preserve it as FN; construct the required structured name property according to the selected version without pretending a surname was inferred.
- If no formatted name exists, construct one from explicit name components. If a row has only email/phone, offer a clearly labeled fallback display-name policy (email, then phone) and report how many names were generated. Rows without any usable name, email or phone are ineligible by default.
- Recognize unambiguous ISO dates; support explicitly selected `DD/MM/YYYY`, `MM/DD/YYYY`, and yearless month/day formats. Do not guess ambiguous numeric dates or interpret spreadsheet serial numbers without an explicit supported mode. Validate leap years and actual calendar dates; never invent a birth year. Preserve partial dates only where the destination version permits them; otherwise warn and omit only with acknowledgment.
- Treat invalid-looking emails and phones as warnings unless the value cannot be represented safely. Do not perform network validation or lookup.
- Do not split arbitrary values on commas or semicolons unless a user explicitly chooses a supported multi-value rule; those characters may be legitimate data.

### 3.5 Preview and diagnostics

Show total data rows, eligible contacts, skipped rows, warnings and unmapped non-empty columns. Distinguish parsing errors, mapping errors and output compatibility warnings. Present normalized contact preview (first 20, paginated), with name, emails, phones, company and birthday by default. Allow expanding a contact to see all mapped values, using text-only rendering. A search filter affects preview only; never silently changes the export set.

Diagnostics include source file, logical record number, column heading/position and actionable reason. Show bounded samples and aggregated counts; no personal data leaves the browser. Mapping conflicts block download. Recoverable row errors can be skipped only after explicit confirmation; a partial conversion must state exactly how many contacts are omitted. Warn when the chosen version cannot encode mapped values. Preview must update after configuration and version changes; stale worker results must not replace newer state.

### 3.6 Export configuration

| Option | Behavior |
|---|---|
| vCard 3.0 | Proposed default for broad compatibility; verify against target devices |
| vCard 4.0 | Modern format with version-specific syntax and supported partial dates |
| vCard 2.1 | Legacy format; verify encoding and escaping rules against fixtures |
| Single VCF | Default; concatenate complete vCards in source order |
| ZIP archive | One VCF per eligible contact, generated locally |

Do not imply universal import compatibility. Show a concise version explanation and links to relevant import guides. Output version selection changes validation and warning counts. Use `contacts.vcf` and `contacts-vcards.zip` defaults. For ZIP use deterministic safe numbered filenames (`contact-000001.vcf`) rather than raw names, avoiding collisions, traversal and unnecessary exposure of PII. Keep each contact in a complete standalone card; use a maintained ZIP library. No automatic file download before user action. Allow re-download while data remains in memory. Clear all removes file references, mappings, previews and generated artifacts.

## 4. Design specification — Claude Design

### 4.1 Design brief

Design the second Monica Free Tool as a native sibling of the existing vCard to CSV page, not a separate mini-brand. Inspect the existing site and first converter before designing. Reuse typography, tokens, spacing, button styles, header/footer, dark mode, language switcher and component conventions. The page should feel calm, trustworthy and efficient, with Monica's understated pastel hand-drawn panda illustrations used sparingly outside the core task. Do not introduce a competing design system or dashboard navigation.

### 4.2 Page hierarchy

1. Breadcrumb: Home / Free tools / CSV to vCard Converter.
2. Hero: H1 `Free CSV to vCard Converter`; subtitle `Turn your spreadsheet contacts into vCard files. Free, private, and entirely on your device.`
3. Converter card visible without a large decorative hero. Native file picker, dropzone, privacy note.
4. After upload: file summary, CSV settings (collapsed unless detection needs review), mapping panel, preview and output configuration.
5. Primary download action and clear diagnostics.
6. Post-download success state with contextual Monica CTA.
7. Static explanatory content, steps, supported fields, compatibility notes, FAQ, related tools and guides.

### 4.3 Desktop layout

Use the same centered maximum content width as the first tool. Mapping needs room for a three-column layout: CSV column / sample value / vCard field. Sample values may truncate with accessible expansion; avoid displaying too much personal data by default. Use a subtle matched/unmapped/conflict icon and text, not color alone. Keep a summary of mapped and unmapped columns visible. Show file tabs or a selector only when there are several distinct schemas. Preview uses a horizontally scrollable table with expandable details. Output settings appear directly above the primary download button; do not create a mandatory multi-screen wizard. Use progressive disclosure for advanced CSV settings and uncommon destination fields.

### 4.4 Mobile layout

Stack mapping rows into cards: source heading and example above the target selector. Keep control labels visible; full-width primary action. No horizontal page overflow; tables may scroll internally. File picker is always available without drag and drop. Avoid sticky actions that obscure content or mobile keyboard. Verify long translations and 320px viewport behavior.

### 4.5 Component states

| State | Expected design |
|---|---|
| Empty | Dropzone, browse files, formats and privacy message |
| Reading | File list, progress when measurable, cancel |
| Detection uncertain | Inline CSV settings and sample rows |
| Auto-mapped | Matched count and editable mapping rows |
| Unmapped data | Warning with affected column count and review action |
| Mapping collision | Inline explanation and blocked export |
| Multiple schemas | Per-file/schema navigation and explicit reuse action |
| Ready | Preview, version/output choices, primary download |
| Partial conversion | Clear eligible/skipped counts and acknowledgment |
| Exporting | Busy state, prevent duplicate action, cancellation when supported |
| Download requested | `Your vCard file is ready` and contextual Monica CTA; no claim of successful disk save |
| Fatal error | Actionable message, retry/remove file, preserve other valid files |

### 4.6 Suggested copy and controls

- Dropzone: `Drop your CSV files here` / `Browse files` / `CSV and TSV files supported`.
- Mapping heading: `Map your contact fields`.
- Mapping helper: `We matched the columns we recognized. Review them before converting.`
- Unmapped warning: `Some columns contain data that will not be included in your vCard file.`
- Date configuration: `Date format` / `Choose a format for ambiguous dates`.
- Version selector: `vCard version` with 3.0, 4.0, 2.1 choices and concise help.
- Output selector: `One vCard file` / `One file per contact (ZIP)`.
- Download: `Download vCard — {count} contacts` or `Download ZIP — {count} contacts`.
- Privacy: `Your contacts never leave your device.` Only use after privacy acceptance tests pass.
- Success CTA: `Your contacts are more than a file. Keep track of the people you care about with Monica.` Button/link: `Discover Monica`.

### 4.7 Accessibility

Target WCAG 2.2 AA. Keyboard-accessible file selection, mapping, settings, preview and download; visible focus, semantic tables and form labels, sufficient contrast in both themes. Announce meaningful progress and error summaries via live regions without announcing every row. Associate inline errors with inputs. Use text and icons in addition to color. Respect reduced motion. Move focus appropriately after fatal errors or explicit navigation, not on every reactive update. No decorative illustration should obstruct the converter.

### 4.8 Claude Design deliverables

Produce desktop and mobile designs for empty, mapping, ready, warning and success states in light and dark modes. Include components, responsive behavior, copy, interaction rules and token references from the existing marketing site. Show realistic fictional CSV examples with multiple emails, an unmapped column and an ambiguous birthday. Provide implementable handoff with component boundaries; no new backend or authentication. Verify all states against this spec and reuse the first converter where possible.

## 5. Technical specification — Claude Code

### 5.1 Architecture

Implement in the existing marketing repository. First inspect the actual first converter implementation, build tooling, asset paths, translations, shared components, tests and contact-engine contracts. Do not create another repository or a duplicate engine. The following layout is illustrative; adapt to existing conventions:

```text
source/tools/csv-to-vcard.blade.php
source/_partials/tools/                 # reuse existing shared UI
assets/js/tools/
  contact-engine/
    types.ts                           # existing normalized Contact
    decode.ts                          # extend existing decoder
    diagnostics.ts                     # reuse diagnostic model
    parse-csv.ts
    csv-schema.ts
    suggest-mapping.ts
    map-csv-contact.ts
    normalize.ts                       # extend existing normalization
    serialize-vcard.ts
    vcard-profiles/{v21,v30,v40}.ts
  csv-to-vcard/
    controller.ts
    worker.ts
    protocol.ts
  shared/file-download.ts              # reuse
 tests/contact-engine/
 tests/fixtures/csv/
 tests/fixtures/vcard/
 tests/e2e/
```

If the existing engine lives under `packages/contact-engine`, add modules there instead. Keep the engine framework-agnostic: no DOM, Alpine, Jigsaw, storage, analytics or network. The worker orchestrates engine functions, and the controller owns UI state and download. Use existing package management and bundling. Prefer mature, maintained, locally bundled CSV and vCard libraries where appropriate; inspect license, bundle size, correctness and browser support. Do not load libraries from a third-party CDN. No Rust or WASM needed for MVP unless profiling demonstrates a concrete issue and the decision is approved.

### 5.2 Data contracts

Reuse the normalized `Contact`, `TypedValue<T>`, `PostalAddress`, `ContactDate` and `Diagnostic` contracts from tool #1. Extend them compatibly if needed; do not redefine them in the second tool. Proposed new contracts:

```ts
type VCardVersion = '2.1' | '3.0' | '4.0';
type CsvDelimiter = ',' | ';' | '\t';
interface CsvOptions {
  delimiter: CsvDelimiter;
  encoding: string;
  hasHeader: boolean;
}
interface CsvColumn {
  id: string; // stable positional identity within a parsed schema
  index: number;
  heading: string;
}
interface CsvRecord {
  fileIndex: number;
  recordIndex: number; // logical source record, not physical line
  cells: string[];
}
interface MappingTarget {
  field: string; // validate against typed registry, not arbitrary properties
  group?: number;
  fixedType?: string;
}
interface ColumnMapping {
  columnId: string;
  target: MappingTarget | null;
  origin: 'automatic' | 'manual';
}
interface VCardExportOptions {
  version: VCardVersion;
  packaging: 'single-vcf' | 'zip';
}
```

Use a closed typed target registry in production; illustrative strings above are not permission for arbitrary field writes. Extend diagnostics with optional column identity and logical row position. Ensure `Contact.source` remains stable across files and rows. Do not store raw input in exported metadata or telemetry.

### 5.3 Parsing and mapping pipeline

1. Validate local file count, size and content.
2. Decode bytes and detect/confirm CSV configuration.
3. Parse with a quote-aware parser; collect bounded diagnostics.
4. Build stable column schema and suggest mappings using deterministic aliases.
5. Validate user mappings for collisions and orphaned type/address fields.
6. Map rows to shared Contact objects, normalize according to explicit rules, and collect diagnostics.
7. Validate contacts for the selected vCard output version.
8. Return summary and paginated previews; serialize only when requested.
9. Generate VCF or ZIP and initiate browser download.

Expose pure engine functions such as `parseCsv`, `suggestMapping`, `validateMapping`, `mapCsvRecord`, `validateVCardExport`, `serializeVCard` and `serializeVCardBatch`. Keep aliases data-driven and testable; do not use LLMs or fuzzy matching that silently maps uncertain columns. Support standard indexed columns from tool #1 with round-trip fixtures. Never execute CSV cells, formulas or URLs. Avoid object prototype pollution from user-defined headers; use positional arrays or safe maps.

### 5.4 vCard serializer

Implement separate version profiles instead of generating vCard 4.0 and changing the VERSION line. Consult the normative specifications and verify legacy fixtures during implementation: [RFC 6350](https://datatracker.ietf.org/doc/html/rfc6350) for 4.0, [RFC 2425](https://datatracker.ietf.org/doc/html/rfc2425) and [RFC 2426](https://datatracker.ietf.org/doc/html/rfc2426) for 3.0; use an authoritative vCard 2.1 reference and representative files for legacy output.

- Emit complete BEGIN:VCARD, VERSION and END:VCARD blocks, required properties and version-appropriate structured names.
- Serialize FN, N, NICKNAME, EMAIL, TEL, ADR, ORG, TITLE, ROLE, BDAY, ANNIVERSARY, URL, NOTE, CATEGORIES and UID when supported by the chosen profile.
- Implement version-specific text escaping, parameter syntax, value types, encoding and line folding. Escape separators within structured values independently of structural delimiters. Use CRLF and byte-aware folding without splitting UTF-8 code points; apply the correct rules for each version and legacy quoted-printable.
- Prevent property injection through user-supplied newline characters, parameter delimiters or labels. Property names come from the registry only. Never copy arbitrary raw CSV values as vCard syntax.
- Preserve repeated EMAIL/TEL/ADR values and supported TYPE parameters. Translate mobile/home/work types per profile; do not blindly emit 4.0 URI syntax in 2.1/3.0.
- Use UTF-8 for modern profiles; choose and verify a consistent legacy character encoding strategy for 2.1. No lossy transliteration.
- Handle dates and custom labels only where valid; do not invent years or silently drop information. Unsupported properties produce diagnostics. Do not generate arbitrary proprietary extensions by default.
- Preserve supplied UIDs when valid; never silently merge contacts with matching UIDs. Do not generate persistent identity unless explicitly required by a verified profile.
- No remote photo retrieval, embedded executable payloads or external resource fetches.

Example (illustrative 3.0 output):

```vcard
BEGIN:VCARD
VERSION:3.0
N:Martin;Alice;;;
FN:Alice Martin
EMAIL;TYPE=HOME:alice@example.com
TEL;TYPE=CELL:+15145550101
ORG:Example Company
END:VCARD
```

### 5.5 Worker, performance and download

Reuse worker conventions from tool #1. Move decoding, parsing, normalization, version validation and large serialization/ZIP generation off the main thread. Keep source data in worker memory and request preview pages rather than duplicating all contacts in reactive DOM state. Use request IDs and cancellation to prevent stale responses. Transfer ArrayBuffers where appropriate; avoid unnecessary copies. Batch progress events; use indeterminate progress if exact total is unknown. Bound rows, columns, field length, diagnostics and ZIP size based on tests. Proposed performance fixture: 10,000 contacts with several repeated fields; stress test 50,000 rows and cancellation. Do not claim performance targets until measured on representative desktop/mobile hardware.

Generate Blob URLs locally, trigger download through existing helper and revoke URLs when safe. Use `text/vcard` for modern VCF where appropriate and `application/zip` for ZIP; verify legacy download compatibility. No service worker caching of contact artifacts. On clear/reset, terminate or clear worker state and release references. Do not promise secure erasure from browser memory or downloaded files.

### 5.6 Privacy and security

- All personal data remains in browser memory for the active task; no API, server upload, remote conversion or third-party library calls.
- Do not store contact data or mappings containing source headings in localStorage, IndexedDB, cookies, URL parameters or logs.
- Audit existing analytics, session replay, monitoring and error reporting on the route. Disable integrations if they cannot be prevented from collecting inputs, preview, filenames or generated data.
- Render imported text using safe text bindings, never HTML injection. Prevent formula execution, unsafe URL activation and prototype pollution.
- Validate ZIP entry filenames and resource limits. Handle malformed and adversarial CSV without unbounded allocation or infinite loops.
- Use existing CSP and consent mechanisms; ensure worker and bundle loading comply without weakening security globally.
- Network tests must verify no contact values, filenames, file bytes or outputs are transmitted, including during failures.

### 5.7 Localization and build

Use existing translation catalogs and route conventions. Translate labels, errors, help, SEO and static content. Keep wire-format values, property names and vCard syntax independent of UI locale. Date format selection is explicit, not silently inferred from locale. Use localizable pluralization. Preserve existing Jigsaw static build and asset compilation. No new deployment service. Ensure the tool and its core instructions are visible in static HTML; JavaScript-disabled users receive a clear explanation.

## 6. SEO and acquisition

**Canonical path:** `/tools/csv-to-vcard` (adapt localized routes to existing conventions).  
**Title:** `Free CSV to vCard Converter – Convert CSV to VCF | Monica`  
**H1:** `Free CSV to vCard Converter`  
**Meta description:** `Convert CSV contact lists to vCard (VCF) files online. Map contact fields, preview your contacts and download for free. Your data stays on your device.`

Candidate keywords (unverified search volume): CSV to vCard, CSV to VCF, convert CSV contacts to VCF, Excel to vCard, Excel to VCF, spreadsheet to contacts, import CSV contacts to iPhone, convert CSV contacts to Android. For Excel queries clearly explain the prerequisite CSV export; do not claim XLSX support. Validate demand using DataForSEO before creating additional landing pages. Avoid duplicate keyword-variant pages.

Include static step-by-step instructions, an example CSV, supported field table, honest compatibility guidance and FAQ. Add canonical, localized hreflang, sitemap, existing Open Graph pattern and breadcrumbs where applicable. Use structured data only if accurate and supported by the site's current approach; do not promise rich results. Link to vCard to CSV, the tools index, contact organization guide and relevant import guides. Link back to this tool from the first converter. Include clear user-first CTA after conversion; no account gate. Provide a privacy statement that matches tested behavior.

### FAQ topics

- What is a vCard/VCF file?
- How do I convert CSV contacts to vCard?
- Can I convert an Excel spreadsheet? (Save as CSV first.)
- Which vCard version should I choose?
- Can I preserve multiple emails and phone numbers?
- How do I map my own column names?
- Can I import the resulting file into my phone? (Explain verified compatibility and import steps.)
- Are my contacts uploaded anywhere?
- Can I create separate VCF files for each contact?

## 7. Measurement

Reuse existing consent-aware, privacy-audited analytics only. Suggested events: `free_tool_view`, `conversion_started`, `mapping_reviewed`, `conversion_completed`, `conversion_failed`, `vcard_download_requested`, `monica_cta_clicked`. Allowlisted properties: tool slug, output version, packaging, coarse duration and optional coarse contact-count bucket if justified. No headers, filenames, values, mapping content, raw exceptions or persistent identifiers added by the tool. Download requested is not proof of saved file or successful import. Track organic impressions/clicks, conversion completion, download requests and voluntary Monica CTA clicks. Never block conversion on analytics.

## 8. Test plan

### Unit and fixture tests

- CSV: comma, semicolon, tab, BOM, supported encodings, quoted delimiters, doubled quotes, embedded CRLF, empty/duplicate headers, headerless input, trailing cells, malformed quotes and inconsistent widths.
- Mapping: known aliases, localized headings, ambiguous headings, duplicate positional headings, repeated group associations, scalar collision, orphan type field, multiple schemas, manual override and reset.
- Normalization: Unicode, leading zeroes, plus-prefixed phones, full-name-only rows, missing identities, ambiguous dates, leap dates, yearless dates, notes with multiline content.
- Serializer: all three versions, required fields, version-specific parameters and dates, repeated values, Unicode folding, escaping, structured addresses, long notes, unsupported fields, CRLF, injection attempts.
- ZIP: one complete card per eligible contact, safe unique filenames, stable order, no unexpected entries.
- Round-trip: VCF -> standard CSV -> VCF via shared engine; compare normalized supported fields, not byte equality. Include typed repeated values and version-specific known losses. Verify the first converter remains unaffected.
- Compatibility: validate generated files with an independent parser and actual representative Apple/Google/Outlook import workflows when available. Record tested application/version and limitations; do not advertise unverified compatibility.

### End-to-end tests

Upload one/multiple files, change detected settings, map fields, change date format, resolve conflicts, acknowledge ignored fields, preview, choose version, download and inspect VCF/ZIP contents. Test removal, reset, cancellation, malformed file, partial export, mapping changes while worker runs, keyboard navigation, mobile, dark mode and translations. Capture network requests during success/failure using unique synthetic canary values to detect privacy leaks. Use fictional test fixtures only. Benchmark large files and verify responsive main thread. Check static SEO markup, accessible controls and existing marketing build.

## 9. Acceptance criteria / definition of done

- [ ] Uses existing marketing repo and shared tool components; no duplicate contact engine.
- [ ] Multiple CSV files and supported delimiters/encodings can be imported with overrides.
- [ ] Headerless, duplicate headers and multiple schemas are handled safely.
- [ ] Automatic mapping is editable, conservative and deterministic.
- [ ] Repeated fields and structured addresses preserve group associations.
- [ ] Scalar conflicts block export; ignored data and partial conversion are explicit.
- [ ] Preview reflects current mapping, date settings and version validation.
- [ ] VCF 2.1, 3.0, 4.0 serialization passes profile fixtures and independent validation.
- [ ] Single VCF and ZIP output are downloadable locally with correct contact counts.
- [ ] No fabricated dates, inferred surnames, silent deduplication or silent field loss.
- [ ] No contact data leaves the device; privacy network tests pass.
- [ ] Resource limits, cancellation and stale-request handling tested.
- [ ] Responsive, keyboard-accessible, localized light/dark interface matches existing site.
- [ ] Static content, canonical metadata, related links and contextual CTA implemented.
- [ ] Existing converter regression tests and marketing build pass.
- [ ] Verified compatibility and known limitations documented; unsupported claims removed.

## 10. Implementation sequence

1. Inspect first converter and marketing repo; document reusable components, shared contracts and gaps. Verify vCard references, CSV libraries and representative import/export fixtures.
2. Have Claude Design produce mapping-centered designs using existing tool components and tokens.
3. Add CSV decoder/parser and tests, including configuration overrides and malformed input.
4. Implement typed mapping registry, alias detection, schema grouping and normalization with fixtures from tool #1.
5. Implement version-specific serializer and independent validation; add round-trip tests.
6. Implement worker protocol, previews, diagnostics, cancellation and export packaging.
7. Integrate Blade/Alpine interface, localization, privacy and accessibility.
8. Add static SEO content, tool index entry, reciprocal links and contextual CTA.
9. Run regression, compatibility, privacy, performance and end-to-end tests; document results and remaining limitations before release.

## 11. Future tools enabled

The CSV parser, mapping registry and serializer should enable vCard Viewer, Validator, Merger, Splitter, CSV Contact Cleaner, Duplicate Contact Finder and Birthday Calendar Generator. Do not implement those products now. Extract a standalone npm package or repository only when a concrete external reuse requirement exists. Keep dependencies and public interfaces clean enough for that future extraction.

## 12. Instructions for implementing agents

- Read this document and the first converter specification before making changes.
- Treat the existing repository as authoritative for paths, build tooling, component names and actual interfaces. This document is a proposed design, not evidence of implemented code.
- Reuse shared UI and engine primitives. Make narrow, independently testable additions. Avoid unrelated refactoring and speculative frameworks.
- Verify standards and real import compatibility; do not infer legacy syntax or vendor schemas from intuition.
- Do not introduce backend infrastructure, paid APIs, AI, tracking of private data or new repositories.
- If a requirement cannot be fulfilled safely, surface an actionable diagnostic or document the limitation. Never fake compatibility or hide data loss.
- Use existing lint, formatting, test and build conventions. Include tests for every changed engine behavior.
- Provide a concise implementation summary, screenshots in light/dark mode, test commands/results, compatibility matrix, known limitations and deviations from this specification in the pull request.

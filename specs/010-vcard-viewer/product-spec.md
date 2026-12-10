# Free vCard Viewer — Product, Design & Technical Specification

**Product:** Monica Free Tools — Tool 003  
**Status:** Proposed MVP  
**Canonical route:** `/tools/vcard-viewer`  
**Audience:** Claude Design, Claude Code, product and QA  
**Architecture:** Existing marketing repository; Jigsaw, Alpine.js, TypeScript; browser-only processing; reuse the shared contact-engine and free-tool components from vCard to CSV and CSV to vCard.

## 1. Purpose

Build a free, private, read-only viewer for vCard files. Users should be able to inspect an address book without installing software, importing contacts into another application, creating an account or uploading personal data to a server.

Unlike the two converters, the primary outcome is understanding the contents of a file, not transforming it. The viewer must be useful even for a single contact and remain responsive for large address books.

### Goals

- Open one or several VCF files and browse all contacts in one workspace.
- Display standard, repeated, structured and custom properties without silent data loss.
- Make search, sorting, filtering, copying and individual contact extraction easy.
- Explain malformed records and unsupported properties without pretending that every file is valid.
- Introduce Monica as a natural next step for managing relationships, without obstructing the free tool.
- Reuse the previous tools' design system, parser, normalized model, worker infrastructure and build pipeline.

### Non-goals

No contact editing, merging, deduplication, deletion of individual records, automatic repairs, remote address book integration, account, backend, AI, persistent contact storage or full spreadsheet export. Link to the existing vCard to CSV tool instead. Do not introduce a new frontend framework, Rust/WASM or a standalone repository.

## 2. User stories

- I received a VCF attachment and want to know who it contains before importing it.
- I exported my iCloud address book and want to check whether my contacts and birthdays are present.
- I have thousands of contacts and want to find a particular person quickly.
- I want to inspect a person's multiple emails, phone numbers, addresses and notes.
- I am troubleshooting an import and need to inspect the original vCard properties.
- I want to extract one contact from a multi-contact file without changing the original.
- I need to inspect sensitive contact data without sharing it with a third party.

## 3. Functional specification

### 3.1 Empty state and import

Provide a native multi-file picker and drag-and-drop area accepting `.vcf` and `.vcard` case-insensitively. Reuse the existing upload component. Verify content using the shared parser rather than relying on MIME type or extension alone. Accept multi-contact files, mixed supported vCard versions and multiple files. Do not parse arbitrary URLs or fetch remote files.

Append newly imported files to the current session; retain input order and never merge duplicates. Display a file summary with filename, bytes, detected version(s), successfully parsed records, malformed records and diagnostic counts. Allow users to remove an entire source file or clear the session. Removing a file also removes its records, raw data and image resources, and resets an invalid selection. Explain that this affects only the viewer, not the original file.

Use the first converter's established size and record limits. If no limits exist, start with a proposed 50 files, 50 MiB combined and 50,000 records; benchmark before shipping. Enforce limits before expensive allocations, offer cancellation and display progress for large inputs. Do not claim unlimited support. The browser should not freeze while parsing.

Handle UTF-8, BOM, line folding, quoted-printable, legacy encodings and base64 through the shared engine. Reuse existing encoding overrides when available. Support vCard 2.1, 3.0 and 4.0 to the extent verified by fixtures; report unknown versions rather than guessing.

### 3.2 Workspace summary

Show total records, readable contacts, issues and source files. Distinguish malformed/unreadable records from readable contacts with warnings. Counts must reconcile and must not change when a search is applied; show filtered count separately. Mixed versions should appear as a concise summary, with file-specific details available in a disclosure.

The initial view selects the first readable contact. If no records can be parsed, show a recovery state with diagnostics and an option to choose another file. A contact without a name remains visible using a localized fallback such as `Unnamed contact`, with email or phone as secondary identification when available. Never fabricate a name from a value.

### 3.3 Contact list

Each row shows avatar/initials, display name, one useful secondary value (company, email or phone), and a warning indicator if applicable. Long text is truncated visually but accessible in the detail panel. Distinct records with identical names remain distinct. Show source filename when multiple files are open, either in the row or detail metadata.

Provide search across formatted and structured names, nickname, email, phone and organization. Match case-insensitively and accent-insensitively where practical; use normalized phone digits for matching without changing displayed values. Support multiple whitespace-separated terms, with all terms required across indexed fields. No fuzzy identity matching in MVP. Avoid indexing notes and arbitrary custom properties by default to limit memory; state the searchable fields in help text.

Sort by original order (default), display name, first name, last name or company. Use locale-aware collation, stable ties and missing values last for alphabetic sorts. Offer ascending/descending for alphabetic sorts. Sorting must not change source order or record identity.

Filters: all contacts, has email, has phone, has birthday, has photo, missing email, missing phone, has issues, and source file. Within a single categorical group use OR; across groups use AND. Search combines with filters using AND. Provide a clear-all control and accessible active-filter labels. A birthday without a year qualifies if valid. An external photo reference is distinguished from an embedded image; do not fetch it.

Selection must remain on the same record when it is still visible after sorting or filtering. Otherwise select the first matching readable contact or display an explicit empty detail state. Do not show details for a hidden selection. Use stable record IDs rather than list indices.

### 3.4 Contact detail — Overview tab

Display name and avatar at the top, followed by sections that appear only when populated. Preserve all repeated values and their labels; do not collapse multiple addresses or phone numbers into one.

| Section | Properties and display rules |
|---|---|
| Identity | FN, N (given/family/additional/prefix/suffix), NICKNAME; show structured name when available |
| Contact information | EMAIL, TEL, IMPP; preserve original values and home/work/mobile labels |
| Work | ORG, TITLE, ROLE; preserve organizational units |
| Addresses | ADR, LABEL when applicable; display components and source labels; no geocoding or map requests |
| Dates | BDAY, ANNIVERSARY; preserve partial dates and original precision; never invent a year or timezone |
| Websites | URL; display safe text; copying must not initiate navigation |
| Relationships | RELATED and vendor-specific relationship properties when recognized; do not infer links to other records |
| Notes and categories | NOTE, CATEGORIES; preserve line breaks, whitespace and multiple values |
| Media | Embedded PHOTO when safe; other media represented by metadata, not autoplay or remote fetching |
| Metadata | VERSION, UID, REV, source file and record ordinal; unknown values remain visible in Properties |

Show original labels where possible, including Apple grouped labels such as `item1.X-ABLabel`, but do not invent a type when missing. Use the normalized model for display and raw property information for values that cannot be normalized. If a date is invalid, show its original text and a warning. Phone numbers are not reformatted destructively. Notes render as plain text, never HTML or Markdown.

### 3.5 Properties tab

Offer a complete property inspector, separate from the friendly Overview. Show property name, group, parameters (including repeated types), original decoded value when possible and diagnostics. Include unknown and `X-*` properties, preserving order and repetitions. For huge binary values, show type, byte length if known and a bounded preview; make the original available through raw record download. Unknown does not mean invalid. Provide a copy action for individual textual properties.

### 3.6 Raw vCard tab

Show the actual source record, not a reconstructed serialization. Preserve original textual line endings, folds and property order as far as supported by the decoding path; label the view `Original decoded text` when bytes differ from the displayed text. Use a monospace, selectable, escaped text surface; wrap long lines by default with an optional no-wrap mode. Do not inject source as HTML or execute embedded markup. Provide copy raw text and individual record download. For very large records, render a bounded preview, clearly mark truncation and allow explicit expansion or download; copy action should copy the full available text or explain why it cannot.

### 3.7 Embedded photos

Support safe, locally decoded embedded JPEG, PNG, GIF and WebP where the browser and parser support them; use static or non-autoplay presentation as appropriate. Reject SVG, HTML and unsupported content; verify signatures rather than trusting declared MIME type. Enforce proposed 5 MiB decoded bytes and 16 megapixels per image, benchmark and adjust. Inspect dimensions before full decode where feasible; fall back safely. Lazy-load only visible/selected avatars and use initials or a neutral avatar if decode fails. Never request remote PHOTO, LOGO or other URIs. Revoke object URLs on selection cleanup, file removal and reset. Do not decode every photo in a large address book upfront.

### 3.8 Copy and individual download

Allow copying individual visible values, all human-readable contact details and original decoded vCard text. Copy actions require an explicit user gesture and show a localized success or failure message. Preserve repeated values in the plain-text summary. Do not copy hidden binary data in the summary.

Provide `Download vCard` for a selected record. Prefer an exact byte slice of the original complete record including its delimiters where the parser exposes reliable byte offsets. Preserve original version, custom fields, encoding and embedded photos. If exact bytes cannot be recovered, either provide an explicitly labeled reconstructed export using the existing serializer with a loss warning, or disable download and explain why. Never present reconstructed data as the original. Do not generate or guess missing properties to repair a malformed record. Sanitize the filename, handle unnamed contacts and use a `.vcf` extension. No automatic conversion of vCard versions in this tool.

Link to `/tools/vcard-to-csv` for spreadsheet conversion. Navigation must not transfer contact contents via query string, storage or network. Explain that the other tool requires selecting the file again unless an explicit privacy-reviewed in-memory handoff is implemented later.

### 3.9 Diagnostics and states

Keep readable portions of partially malformed files when boundaries are trustworthy. Do not invent contacts from ambiguous record boundaries. Show per-file and per-record diagnostics with severity and a plain-language explanation. If possible, expose line number/property name without sending any diagnostic text off-device. Examples: unsupported version, missing END:VCARD, invalid date, malformed encoded value, unsupported image, missing name, decoding issue. Separate informational unsupported fields from actual malformed data.

Required states: empty; drag active; loading/progress; canceled; one contact; many contacts; multiple files; filtered results; zero results; no readable records; partially readable file; warning detail; raw view; invalid photo; clipboard failure; download failure; file limit exceeded; reset. Errors must be actionable and non-destructive.

## 4. Claude Design specification

### 4.1 Instructions to Claude Design

Design a production-ready responsive web page for Monica's third free tool, `Free vCard Viewer`. Use the current Monica marketing site and the two existing converter designs as the source of truth. Inspect their screenshots, typography, spacing, buttons, form controls, navigation, footer, light/dark theme and panda illustration style before proposing changes. If these assets are unavailable, mark visual choices as provisional rather than inventing a new brand system.

The experience should feel like a friendly, modern address book embedded inside the existing marketing website, not an enterprise dashboard or a new application. Prioritize the utility and clarity of dense personal data. Use restrained decoration, generous but practical spacing, strong hierarchy and readable typography. No invented marketing statistics, trust badges, popups or account gates.

### 4.2 Page structure

1. Existing site navigation and breadcrumb (`Free tools / vCard Viewer`).
2. Compact hero: H1 `Free vCard Viewer`, subtitle `Open and explore VCF files directly in your browser. No upload, no account, no installation.`
3. Primary viewer workspace directly below hero; do not bury it beneath marketing copy.
4. Small privacy reassurance adjacent to file selection and inside the workspace.
5. Short how-to section with three steps: open file, explore contacts, copy or download.
6. Contextual Monica CTA, related free tools, relevant guides and FAQ.
7. Existing footer.

The loaded workspace must remain the visual focus; hero may become more compact but must not disappear from the static page structure. Avoid layout jumps during file parsing.

### 4.3 Empty workspace

Use the exact shared drag-and-drop style where possible: outlined drop zone, upload/file icon, clear `Choose vCard files` button and supported format caption. A small existing-style pastel hand-drawn panda illustration may accompany the empty state, e.g. a panda browsing an address book; it is optional and should never compete with the primary action. If using an illustration, provide light and dark variants or transparent assets appropriate to both themes. Decorative images use empty alt text. No photos of actual contact records in design assets.

Use concise microcopy: `Your contacts stay on your device.` Offer a secondary `Try with sample contacts` action only if it uses a bundled, clearly fictional fixture and the shared tools already support a sample pattern. Never mix sample contacts into a real session without explicit user action.

### 4.4 Loaded desktop workspace

Use a two-pane master-detail layout within a single bordered workspace. Proposed dimensions: 320–360 px list pane, flexible detail pane; adapt to existing container width and typography. Use a balanced border/divider and a subtle selection highlight, not a heavy dashboard sidebar. The header contains file summary, an expandable source-file list, `Add files` and `Clear all` controls. File issues are visible without dominating successful imports.

List pane: search input, sort control, compact filter trigger, count, scrollable list with consistent avatar sizes, selected row state and warning indicator. Show several real-looking fictional rows with varied names, missing values and repeated values. The list should not stretch the document by thousands of rows. Avoid horizontal scrolling in the main interface.

Detail pane: avatar, name, organization/role, source metadata, primary `Download vCard` action, secondary `Copy details` action. Place three tabs immediately below: `Overview`, `Properties`, `Raw vCard`. Overview uses readable labels and grouped sections with copy icons; do not show empty fields. Long notes and URLs wrap. Properties uses a readable table or stacked rows with expandable long values. Raw tab uses a neutral code surface, copy button and truncation notice when necessary. Keep actions easy to reach without covering content.

Suggested fixture: Alice Martin, Studio North, two emails (home/work), mobile and work phones, partial birthday March 12 (no year), a multiline note, a custom property and an embedded photo or initials. Include a second contact missing a name and a third with a parsing warning. Use example.com email addresses and fictional numbers.

### 4.5 Responsive behavior

Desktop: master-detail side by side. Tablet: narrower list or single-pane layout when the content no longer fits comfortably. Mobile: contact list first; tapping a record opens a full-width detail view with a clear `Back to contacts` action. Preserve search, filters, sorting, list scroll and selection on back. Do not rely on hover. Keep copy/download actions reachable and avoid nested scroll traps. Use responsive tabs and wrap long strings. Validate at 320, 390, 768, 1024 and 1440 px, adapting breakpoints to the existing site. No horizontal overflow except an intentionally scrollable raw code surface.

### 4.6 Theme, accessibility and interactions

Reuse site theme tokens and existing dark mode mechanism. Maintain readable contrast (WCAG 2.2 AA target), visible focus, meaningful labels, semantic headings and non-color-only diagnostics. Buttons have adequate touch targets; icon-only controls have accessible names and tooltips where helpful. Tabs support keyboard navigation and selected-state semantics. Use standard list buttons or links with clear selected states rather than complex ARIA widgets unless genuinely necessary. Announce load completion, result counts and copy status via restrained live regions. Respect reduced motion. Preserve focus when switching views and return focus to the corresponding row on mobile back. Do not auto-focus unexpectedly on import.

### 4.7 Deliverables from Claude Design

Produce high-fidelity light and dark desktop designs, a tablet layout and mobile list/detail designs. Include component states for empty, dragging, parsing, single and multi-file loaded, no results, malformed file, warning, custom property inspector, raw code view and successful/failed copy. Provide interaction annotations, responsive rules, spacing and typography tokens mapped to existing components, and final microcopy. Include a handoff identifying reusable components versus new ones. Do not redesign the global website or introduce a new design language.

## 5. Claude Code specification

### 5.1 Inspect first

Before writing code, inspect the marketing repository, prior two tools, their tests and build conventions. Identify the actual parser, serializer, contact types, workers, file controls, analytics and localization APIs. Reuse them; proposed names below are illustrative, not mandatory. Do not duplicate parsing or refactor unrelated pages. Verify whether the engine preserves raw source, property order, unknown fields and byte ranges; extend shared functionality with backward-compatible changes and regression tests where necessary.

### 5.2 Architecture

```text
marketing repository/
  source/tools/vcard-viewer.blade.php
  source/_components/tools/            # existing components + viewer-specific pieces
  source/_assets/js/tools/vcard-viewer.ts
  source/_assets/js/tools/viewer/      # state, search, rendering helpers
  packages/contact-engine/             # existing framework-independent engine
    src/                              # shared parsing, diagnostics, source metadata
    tests/
    fixtures/
```

Jigsaw renders static SEO content and the empty workspace. Alpine.js controls the viewer state and events. TypeScript provides typed application logic. Keep contact parsing and serialization framework-agnostic, with no DOM dependency. Do not bundle the viewer into unrelated pages unnecessarily. Reuse the existing worker infrastructure for parsing and expensive indexing; provide a tested fallback if workers are unavailable, with lower limits if needed. No backend routes, uploads or new services.

### 5.3 Data contract (illustrative)

```ts
interface ViewerRecord {
  id: string; // session-unique, stable across sort/filter
  sourceId: string;
  ordinal: number;
  contact: Contact | null; // existing engine model
  version: string | null;
  properties: readonly ParsedProperty[];
  sourceRange?: { byteStart: number; byteEnd: number };
  rawTextRange?: { start: number; end: number };
  diagnostics: readonly Diagnostic[];
}
interface ViewerSource {
  id: string;
  name: string;
  size: number;
  encoding: string | null;
  records: readonly ViewerRecord[];
}
interface ViewerQuery {
  search: string;
  sort: 'original' | 'displayName' | 'firstName' | 'lastName' | 'company';
  direction: 'asc' | 'desc';
  filters: readonly string[];
  sourceIds: readonly string[];
}
```

Adapt these types to the actual engine. `ParsedProperty` and `Diagnostic` refer to shared types or backward-compatible additions. Raw ranges must refer to the exact corresponding source representation; never treat character indices as byte offsets. Use File/Blob slices or retained buffers for extraction where reliable. Store raw data once per source rather than duplicating whole files per record. Keep search indexes separate from displayed values. Do not expose personal data through global debug variables.

### 5.4 State and processing

Use explicit idle/loading/ready/error states, with progress and session or operation IDs so stale worker replies cannot overwrite a newer state. Cancel previous operations when clearing or removing files as appropriate. A failure in one file must not discard other successful imports. Use immutable record identity and deterministic selectors for search/filter/sort. Debounce search lightly (proposed 100–200 ms) and cancel stale expensive queries. Compute searchable strings once per record; use locale-aware collation and normalized phone digits. Avoid quadratic scans. Paginate or virtualize large lists using an accessible approach consistent with the existing stack; do not render tens of thousands of DOM nodes. Keep selection and counts derived from current results.

### 5.5 Privacy and security

All contact contents, filenames, raw records, search text, notes, photos, diagnostics and clipboard payloads stay local. No fetch/XHR, form submissions, analytics payloads, error reporting, localStorage, IndexedDB, service-worker cache, URL fragments or session persistence containing imported data. Static assets may load normally; audit third-party scripts and prevent session replay or DOM capture of the workspace. Do not claim privacy if existing scripts can collect content; fix or isolate them before release.

Render untrusted values via text bindings/textContent, never `innerHTML`, Alpine `x-html` or HTML sanitization alone. Do not auto-link remote images, URLs, emails or phone numbers; copying is sufficient. If an explicit external link feature is introduced later, validate schemes and require user action. Treat file names as untrusted; sanitize download names. Bound file sizes, record counts, property lengths, decoded binary sizes and image dimensions; handle resource exhaustion gracefully. Use a restrictive CSP consistent with existing site and worker/blob requirements. Do not execute imported strings as expressions, CSS or scripts. Reset references and revoke object URLs when no longer needed; do not promise cryptographic erasure of browser memory. No changes to source files.

### 5.6 Performance and compatibility

Use the existing browser support policy; proposed minimum testing is current Chrome, Firefox, Safari and Edge, plus iOS Safari and Android Chrome. Test worker loading and clipboard/download behavior on Safari. Proposed benchmark targets on a documented representative desktop: usable first results within 2 seconds for 5,000 ordinary contacts after local file read, search/filter response within 200 ms after debounce, no sustained main-thread blocking. Test 50,000 simple records and large photos separately; lower documented limits if measurements require it. Targets are not measured guarantees. Bundle size and peak memory must be recorded in the PR. Avoid eager image decoding and raw text DOM rendering.

### 5.7 Localization

Reuse existing translation conventions for all UI, errors, ARIA labels, dates, numbers, counts and metadata. Keep vCard property names and original imported values unchanged. Support non-Latin names, right-to-left text and mixed direction values using appropriate direction handling. Never localize original raw content. English copy in this document is the source draft, not an instruction to bypass the site's translation pipeline.

## 6. SEO and content

Canonical URL: `/tools/vcard-viewer`.

Proposed title: `Free vCard Viewer – Open VCF Files Online | Monica`.

H1: `Free vCard Viewer`.

Meta description: `Open and read VCF and vCard files in your browser. Browse, search and inspect contacts privately, without uploading files or creating an account.`

Candidate queries (not verified volumes): vCard viewer, VCF viewer, VCF file reader, open VCF file online, view vCard online, how to open a VCF file, read VCF without importing, free VCF viewer. Validate with DataForSEO/Search Console before creating additional pages. Avoid near-duplicate landing pages for synonyms.

Render title, description, instructions, FAQ and internal links statically with Jigsaw. Follow existing canonical/hreflang/sitemap conventions. Add breadcrumbs and tool directory entry. If the site uses structured data, use only accurate supported schema matching visible content; no invented reviews or rich-result promises.

FAQ topics: What is a VCF file? How can I open it without importing? Can I open multiple contacts? Which versions are supported? Are photos visible? Can I convert to CSV? Do my contacts leave my device? Why are some properties shown as warnings? Answer limitations accurately; do not promise universal compatibility.

Internal links: vCard to CSV, CSV to vCard, Free tools index, organize personal contacts guide and personal CRM guide where those routes exist. Inspect actual routes; do not create broken links.

## 7. Monica conversion and measurement

Use a contextual, non-blocking CTA below the workspace: `Turn your address book into something more.` Supporting copy: `Remember birthdays, document conversations and keep track of the people you care about with Monica.` Button: `Discover Monica`. Reuse existing CTA component and verified destination. Never require signup to inspect or download data. Do not imply that opened contacts have been imported to Monica.

Measure only through existing privacy-reviewed analytics and consent rules. Suggested events: viewer opened, import succeeded/failed (generic status only), search used (no query), filter used (predefined filter ID only), tab selected, copy succeeded, record downloaded, CTA clicked. Do not send filenames, source content, exact search terms, raw errors, identifiers, photos or contact properties. If analytics cannot guarantee this, omit the event. Use aggregate Search Console data to assess traffic and qualified acquisition. No new analytics vendor required.

## 8. Test plan

### Unit and fixture tests

- vCard 2.1/3.0/4.0, mixed versions, multiple records/files, folded lines, UTF-8 and existing legacy encoding support.
- Repeated EMAIL/TEL/ADR, structured names, no name, partial birthdays, multiline notes, custom and grouped Apple properties, duplicate UID and duplicate name.
- Unknown properties retained, warnings distinct from errors, readable records recovered only when boundaries are reliable.
- Exact raw text and byte slice extraction with CRLF/LF, BOM, non-ASCII and multibyte characters; explicit reconstructed fallback tests.
- Search with accents, case, phone punctuation, multiple terms, non-Latin text; stable sorting, missing values, combined filters and selection changes.
- Safe filename generation, plain-text copy summary, missing clipboard permission.
- Image signature validation, corrupt/oversized image, remote URL not fetched, object URL cleanup.
- HTML/script payload in names, notes, parameters, raw text and filenames; none executes.

### Integration and end-to-end tests

Use existing test tooling (e.g. Playwright if present). Test initial static page, picker/drop, multiple files, cancellation, removal, reset, warning display, search/filter/sort, tab switching, copy/download, no results, malformed file and limit handling. Verify mobile navigation restores list state and keyboard focus. Test light/dark, keyboard-only and screen-reader labels. Use fictional fixtures only.

Intercept network requests during import, browsing, copy and download: no request may contain any imported value, filename or diagnostic. Assert no remote photo fetch, persistence or replay capture. Test hostile URLs and markup. Verify downloaded original bytes against fixture, not just extension. Regression-test both converters after engine changes. Benchmark representative 1k, 5k and 50k contact sets, including large images, and document browser/device and measured results.

## 9. Acceptance criteria

- [ ] Tool is available at the canonical route and listed alongside the first two tools.
- [ ] No account or backend is required; contact data remains local.
- [ ] Multiple valid VCF files can be opened and individual source files removed.
- [ ] Supported versions and encodings are demonstrated by fixtures, not merely advertised.
- [ ] Search, sorting and combined filters work with stable record selection and accurate counts.
- [ ] Overview shows repeated and structured properties without silently losing values.
- [ ] Unknown/custom fields are visible in Properties; raw view shows original decoded source with honest labeling.
- [ ] Safe embedded photos display locally; remote resources never load.
- [ ] Copy works with explicit feedback; individual export preserves original bytes when supported or clearly explains fallback.
- [ ] Partial failures are recoverable; malformed/unsupported values have actionable diagnostics.
- [ ] Desktop, mobile, dark mode, keyboard navigation and translations match existing standards.
- [ ] Large files are bounded, parsing is cancellable, list rendering remains responsive.
- [ ] Security and privacy tests pass; both previous converters remain functional.
- [ ] Static SEO content, links, FAQ and non-blocking CTA are implemented and verified.

## 10. Implementation sequence

1. Audit previous tools, shared engine, fixtures, design system and actual repo conventions. Document gaps before adding abstractions.
2. Extend engine only where necessary for raw ranges, custom properties or diagnostics; add regression tests first.
3. Implement file/session state, worker integration and search/filter/sort selectors.
4. Build empty and loaded layouts using the approved Claude Design output; implement responsive navigation.
5. Implement Overview, Properties and Raw tabs, then safe photos, copy and individual extraction.
6. Add edge states, accessibility, translations, static SEO and contextual CTA.
7. Run unit, integration, privacy, browser and performance tests. Record actual compatibility and limits.
8. Submit a focused PR with plain-language title, user-facing description, scope, screenshots (light/dark desktop and mobile), test results, limitations and any deviations from the spec.

## 11. Future tools and reuse

The property inspector, raw source preservation, diagnostics and contact list can support a future vCard Validator, vCard Splitter, vCard Merger, Duplicate Contact Finder and vCard Editor. Do not implement these workflows inside the viewer now. Keep reusable components appropriately scoped; avoid speculative abstractions or a separate package/repository unless justified by actual consumers.

## 12. Agent instructions

Claude Design: produce the design and handoff described in section 4 using the real site and prior tools as references. Do not treat illustrative dimensions or copy as fixed if the current design system provides better equivalents. Provide no fake product screenshots or claims.

Claude Code: implement in the existing marketing repository, adapting the spec to actual code conventions. Inspect before changing; preserve previous tools; prioritize deterministic behavior, privacy, loss transparency and tests. Use RFC 6350 (vCard 4.0), RFC 2426 (vCard 3.0) and representative legacy fixtures for vCard 2.1. Verify any compatibility claims against actual samples. Do not invent missing parser capabilities or claim benchmark results before measuring. Raise meaningful tradeoffs in the PR instead of silently deviating. The MVP is read-only; no contact editor, backend, account or new framework.

Reference standards: https://datatracker.ietf.org/doc/html/rfc6350 and https://datatracker.ietf.org/doc/html/rfc2426. These are implementation references, not evidence that the current shared parser already implements them fully.

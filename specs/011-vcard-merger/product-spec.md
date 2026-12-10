# Free vCard Merger — Product, Design & Technical Specification

**Product:** Monica Free Tools — Tool 004  
**Status:** Proposed MVP  
**Canonical route:** `/tools/vcard-merger`  
**Audience:** Claude Design, Claude Code, product and QA  
**Architecture:** Existing Jigsaw marketing repository, Alpine.js, TypeScript, browser-only processing and shared contact-engine.

## 1. Product vision

Build a free, private utility that combines several vCard files into a single downloadable VCF address book. Users must not need an account, an installation, or a server upload. It should be useful for combining exports from different phones, accounts, devices and address books.

The primary promise is file consolidation, not identity reconciliation. If two source files contain the same person, both records must remain in the output. Never silently discard, deduplicate or merge fields belonging to different records.

### Goals

- Combine two or more `.vcf` or `.vcard` files, including multi-contact files.
- Preserve record order, repeated fields, embedded photos and custom properties whenever possible.
- Offer original-version preservation and explicit conversion to a common vCard version.
- Give users a clear account of malformed records, conversion warnings and potential data loss before downloading.
- Reuse the existing converters and viewer infrastructure rather than introducing a fourth implementation of contact parsing.
- Introduce Monica as a natural next step without gating the result.

### Non-goals

No identity matching, deduplication, field conflict resolution, editing, individual record deletion, automatic repair, cloud synchronization, remote URL import, AI, account, backend or persistent contact storage. Do not introduce Rust/WASM, a new frontend framework or a separate repository. A future Duplicate Contact Finder will address overlapping contacts.

## 2. User stories

- I exported contacts from an old phone and a new phone and want a single file to import elsewhere.
- I have several address books from different accounts and want to consolidate them without losing any contacts.
- I received multiple individual contact cards and want to download one combined file.
- I want to combine files without modifying their original vCard properties or versions.
- I need a consistent vCard version for an application that cannot reliably import mixed versions.
- I want to know which records could not be included before downloading my combined file.
- I need to process sensitive contacts locally without sending them to a third party.

## 3. Functional specification

### 3.1 Import and empty state

Reuse the existing free-tool upload component. Support keyboard-accessible file selection and drag-and-drop, multiple selection and repeated imports. Accept `.vcf` and `.vcard` case-insensitively; do not rely solely on extension or MIME type. Validate content with the shared parser. Do not accept remote URLs or ZIP archives in MVP.

A single file can be inspected but cannot initiate a merge; explain that at least two source files with readable records are required. Invalid files remain visible with actionable errors. Adding files appends them in selection order. Selecting the same file again must show a possible repeated-file warning, never automatically remove it. Provide an explicit Add more files action and Clear all action. Removing a source removes its records and associated resources only from the session, not from disk.

Reuse established size/count limits from earlier tools. If none exist, propose 50 files, 50 MiB combined and 50,000 records as initial limits, subject to benchmarks. Reject excess input before expensive allocations. Display progress and allow cancellation for long-running parsing or export.

### 3.2 Source file list

Each source has a stable session ID and shows filename, size, detected versions, readable record count, malformed count and issue status. Display separate rows for files with identical names. Preserve input order. Allow drag reordering plus accessible Move up / Move down buttons and removal. Reordering changes only output order, never record contents. A source may contain multiple vCard versions.

Show details on demand: encoding, warnings, source ordinal and affected record numbers. Avoid placing contact content in error messages unless the user explicitly expands local diagnostics. Distinguish unreadable files, structurally incomplete records, and readable records with warnings.

### 3.3 Summary and record accounting

Show files selected, readable contacts, malformed/unreadable records and warnings. Counts must reconcile; warnings may overlap readable records and are not a separate additive contact count. State explicitly that duplicates are retained. Do not label the result as unique contacts.

Example: 3 files, 491 readable records, 2 malformed records, 4 readable records with warnings. If all readable records are included, the output count is 491, not 493 or a deduplicated estimate.

### 3.4 Output modes

Offer two clearly distinct modes:

| Mode | Behavior |
| --- | --- |
| Preserve original versions (default) | Keep each complete card's original version and properties; avoid reserializing records where safely possible. |
| Convert to one version | Serialize every included contact into the selected supported version using the shared engine. Default selection within this mode: 3.0. |

Preservation mode must not promise byte-for-byte preservation of the entire input file. Necessary record separators, BOM handling or safe encoding changes may alter container bytes. Preserve raw record bytes when safe and compatible. If source encodings cannot be combined into a reliably readable output, block preservation or offer explicit normalization with a clear explanation. Do not silently transcode or change the selected mode. Mixed-version files may not be accepted by every importer; explain this beside the option.

Normalization supports 2.1, 3.0 and 4.0 only where verified by shared-engine fixtures. Version-specific handling must include structured names, addresses, repeated values, type parameters, preference, partial dates, escaped text, line folding, photos and custom properties. Unknown properties should be retained when representable. Report incompatible or unmappable properties, including source and record ordinal. No silent loss. Do not fetch external photo URLs. Never substitute guessed values for missing data.

For unsupported conversions, disable the relevant target or block export with actionable diagnostics. Do not advertise full compatibility until tested. If lossy conversion is possible, require explicit acknowledgment of the loss report before enabling download; allow switching back to preservation mode.

### 3.5 Malformed records

Use shared parser classifications. Do not invent BEGIN/END markers, fix broken records automatically, or include structurally unsafe fragments. Complete records with non-blocking warnings may be exported if supported by the chosen mode. Show exactly how many records cannot be included and why. Default to blocking a partial export until the user explicitly chooses to continue with readable records only. Changing files or options invalidates prior acknowledgment. Never display a partial result as an unqualified success.

### 3.6 Preview

Reuse a lightweight contact list from the viewer if it is already available. Show display name, secondary email/phone/company, source filename and issue status. Keep records in final export order. Provide search and a limited or virtualized list for large inputs. Search affects only the preview, never the output selection. Display the full output count and filtered preview count separately. Use a localized unnamed-contact fallback and stable IDs. Optional detail disclosure may reuse viewer components, but do not build a second full viewer.

### 3.7 Output filename and download

Default filename `merged-contacts.vcf`. Allow editing the basename. Trim whitespace, reject empty names, path separators, control characters and platform-reserved names; append `.vcf` once, case-insensitively. Do not allow path traversal. Provide clear inline validation.

Primary action: `Merge and download` (or `Merge and download 491 contacts` when count is available). Generate one local VCF Blob with an appropriate vCard media type and trigger browser download. Ensure record boundaries cannot be joined accidentally; use encoding and newline rules appropriate to the chosen mode. Do not automatically open or import the output. Revoke object URLs when no longer needed without racing the download.

Show completion summary: output filename, record count, size, selected mode/version, skipped count and warnings. Say that the file is ready or download started; do not claim the file was saved to disk. Allow repeat download without re-import and a Start over action. Any input or option change invalidates stale output. Do not allow overlapping export jobs.

### 3.8 Error and recovery states

Handle unsupported content, unreadable files, empty files, unknown versions, malformed records, size limits, incompatible encodings, unsupported target versions, serialization errors, cancellation and browser memory failures. Preserve successfully loaded inputs after recoverable errors. Provide a retry or remove-file action when relevant. Never include personal content in telemetry or remote error reporting.

## 4. Claude Design specification

### 4.1 Design brief

Design the fourth tool in Monica's existing free-tools suite. Inspect the actual vCard to CSV, CSV to vCard and vCard Viewer pages and their components before drawing anything. Reuse typography, color tokens, spacing, cards, buttons, upload dropzone, header/footer, privacy notices, icons and CTA patterns. The experience should look like a native part of monicahq.com, not a standalone utility or an admin dashboard.

The interface should feel calm, approachable and precise. Prioritize the main workflow and make the difference between combining files and merging duplicate people unmistakable. Use the existing Monica pastel hand-drawn panda illustration style if a suitable illustration is needed; a panda stacking several address books into one is a possible concept. Keep art outside the active workspace, with transparent background and suitable light/dark variants. Do not let decoration displace the functional area.

### 4.2 Page hierarchy

1. Existing marketing header and breadcrumbs: Free tools / vCard Merger.
2. Hero: H1 `Free vCard Merger`; subtitle `Combine multiple VCF files into one address book. Free, private, and entirely on your device.`
3. Main tool card, visible near the top without a large hero pushing it below the fold.
4. Contextual privacy notice and explanatory content.
5. How it works, supported formats, limitations, related tools, FAQ and Monica CTA.
6. Existing marketing footer.

### 4.3 Main workspace

Empty state: prominent dashed dropzone with file icon, concise title `Drag and drop your vCard files here`, helper text `Choose at least two .vcf or .vcard files`, and real Browse files button. Explain that duplicates are kept. Do not show fictional data as if imported. Optional example mode must be explicitly labeled and separate from user files.

Populated desktop state: use a single coherent card. Place source file list and upload-more control first; summary metrics next; output settings and preview below or in a secondary column when there is room. Keep the primary action prominent at the end of the workflow. Do not hide essential options behind a hover interaction. On wide layouts, a source list and settings side by side may be used if consistent with existing tools; do not redesign shared components unnecessarily.

Source rows: drag handle, file icon, filename, size, versions, count, issue indicator, accessible reorder/remove actions. Use a compact warning detail disclosure. Long filenames should truncate visually without losing accessible full names. Add more files must remain obvious. Confirmation is unnecessary for removing a file if it can easily be re-added; clearing the whole session may use the suite's existing confirmation pattern.

Summary: neutral typography for source and record counts; show warnings distinctly but without excessive badges. Use plain copy `Duplicate contacts are kept. This tool combines files, not people.` Avoid the phrase `491 unique contacts`.

Output settings: two radio cards or equivalent native controls. Default `Preserve original versions` with copy explaining maximum fidelity and possible importer limitations. Second option `Convert to one version` reveals a target selector for 2.1, 3.0 and 4.0. Clearly indicate why any target is unavailable. Show a preview of the selected output version(s), filename input and conversion warnings. Do not display a version selector as active when preservation mode is selected.

Preview: compact list or table with names, secondary contact info, source file and issue indicators. Use a disclosure for the preview if needed to preserve hierarchy; show count and a search field when expanded. Empty search results are not an empty export. Do not introduce editing controls or selection checkboxes that imply contacts can be excluded individually.

Primary button: `Merge and download` with download icon; disable until two readable sources, valid filename and required acknowledgments exist. Explain the disabled state nearby. During export display progress, accessible status and cancellation if supported. Do not use fake progress percentages.

Success state: concise completion panel, filename, output count, version(s), warning/skipped counts, Download again and Start over. Keep settings available for adjustment. Place contextual Monica CTA below the result, never before the download.

### 4.4 Responsive behavior

Design at representative desktop (1440px), tablet (768px) and mobile (390px) widths. Stack settings below files on mobile. Keep reorder actions usable without drag gestures. Avoid horizontal scrolling except where a dense optional preview genuinely requires it; prefer compact contact rows. Buttons and controls must remain reachable without covering content. Support long translated strings, RTL where the existing site supports it, and zoom to 200%.

### 4.5 Light/dark, accessibility and interaction states

Use existing semantic design tokens in both themes. Provide visible keyboard focus, labeled controls, logical tab order, sufficiently large touch targets, meaningful status text, WCAG 2.2 AA contrast targets and non-color-only error indicators. Announce file additions/removals, reorder actions, validation and completion via appropriate live regions; avoid announcing every progress tick. Respect reduced motion. Drag/drop must never be the sole interaction method.

Design all states: empty, drag-over, one file, multiple files, mixed versions, repeated file, parsing, canceled parsing, invalid file, malformed record, preservation blocked by incompatible encoding, normalized export with warnings, acknowledged partial export, preview empty, invalid filename, merging, success with and without warnings, and failed download preparation. Include focus, hover and disabled states for interactive components.

### 4.6 Claude Design deliverables

Provide desktop/tablet/mobile light and dark layouts, key state variants, annotated interaction flow, component reuse map, copy deck and responsive/accessibility notes. Identify any genuinely new component and why existing components cannot be reused. Use the actual site's token names after inspection. Do not invent a new branding palette or navigation. Handoff must distinguish visual mock data from production data and explicitly describe the two output modes and partial-export acknowledgment.

## 5. Claude Code — technical specification

### 5.1 Repository and reuse

Work in the existing marketing repository. Before implementation, read its agent instructions, build scripts, the three preceding tool implementations, shared contact-engine public API, test fixtures, localization conventions, security policies and analytics adapter. Adapt paths to reality; the examples below are conceptual, not a mandate to move existing files.

```text
source/tools/vcard-merger.blade.php
source/_assets/js/tools/vcard-merger.ts
packages/contact-engine/src/merge.ts
packages/contact-engine/tests/merge.test.ts
packages/contact-engine/tests/fixtures/merge/
```

Use Jigsaw to generate an indexable static page, Blade for shared markup and Alpine.js/TypeScript for interactive state. Keep file consolidation in a framework-independent module. Extend shared parsing, serialization and diagnostics only when required, with regression tests for existing tools. Do not fork parsers or duplicate the contact model. No new runtime dependency unless justified in the PR.

### 5.2 Data model and API

The following interfaces illustrate the required semantics; align them with existing types rather than introducing incompatible parallel models.

```ts
type VCardVersion = '2.1' | '3.0' | '4.0';
type MergeMode = { kind: 'preserve' } |
  { kind: 'normalize'; version: VCardVersion };

interface MergeSource {
  id: string;
  name: string;
  byteLength: number;
  records: ParsedRecord[]; // existing engine type; stable source/record identity
}

interface MergeOptions {
  mode: MergeMode;
  allowSkippedRecords: boolean;
  allowKnownLosses: boolean;
}

interface MergeReport {
  readableCount: number;
  outputCount: number;
  skippedCount: number;
  versions: VCardVersion[];
  diagnostics: Diagnostic[]; // reuse existing structured diagnostics
  blocking: boolean;
}
```

Provide a planning operation and an execution operation. Planning evaluates ordered sources, output mode, structural errors, encoding compatibility and property mappings. Execution consumes the same immutable inputs and options, verifies the plan is current and returns output bytes and a final report. The engine must not access the DOM, download files or emit analytics. Prefer sharing existing raw record storage and avoiding expensive data duplication. Plan diagnostics must distinguish blocking errors, skipped records, known property losses and informational warnings.

### 5.3 Algorithm

1. Parse each source once using the shared engine and retain raw record spans when available.
2. Preserve the order of source IDs and record ordinals; never use a map keyed by email, UID or name to collect records.
3. Analyze output compatibility. For preservation, determine whether complete raw records can be safely combined, with no internal BOM and an unambiguous separator. Do not trim record contents indiscriminately. Preserve original encoding declarations and folding where possible. If the engine cannot establish encoding compatibility, fail closed and recommend normalization.
4. For normalization, use the target-version serializer and collect property-level diagnostics. Ensure every serialized record has correct framing and target version. Preserve UID collisions rather than deduplicating; optionally issue an informational warning only when detection is inexpensive and accurate.
5. Block export until any required skip/loss acknowledgments are satisfied. Bind these to the exact input revision and mode. Acknowledgments cannot override structural or encoding errors classified as blocking.
6. Join complete card blocks with safe record boundaries. Generate the output bytes, then verify record count and structural integrity using lightweight checks and full round-trip parsing in tests. Avoid parsing the entire output again in production if this would exceed memory limits; document the chosen integrity checks.
7. Return bytes and report. Create the Blob and trigger download only in the UI adapter. Keep output entirely local.

Do not concatenate whole source files blindly: byte order marks, trailing garbage, truncated records and different encodings can cause corruption. Do not use regex splitting on arbitrary `BEGIN:VCARD` text without respecting the engine's property parsing and record framing.

### 5.4 State management and performance

Use existing workers and transferable buffers where available. Define explicit states for idle, importing, ready, planning, blocked, exporting, completed and failed; keep per-source statuses separate. Track a monotonically increasing revision for changes to source list/order or export mode. Discard stale asynchronous results, cancel or supersede old jobs and release worker/object URL resources on reset or navigation. Filename-only changes need not invalidate generated bytes but must update download naming; keep completion UI consistent.

Do not retain base64 photos in multiple UI state copies. Keep heavy payloads outside reactive structures and expose lightweight summaries. Virtualize or paginate preview rows; avoid creating tens of thousands of DOM elements. Measure representative 1,000, 10,000 and 50,000 record fixtures on desktop and mobile-class hardware before setting public limits. Report actual benchmark conditions and adjust limits conservatively. Progress must reflect real work completed or use an indeterminate indicator.

### 5.5 Security and privacy

All contact bytes, filenames, raw records, warnings containing data and search terms stay in browser memory. No uploads, server parsing, remote validation, localStorage, IndexedDB, contact-containing URL parameters, remote logs or session replay of the workspace. Do not load external photos or other URLs from records. Render text through safe text bindings, never raw HTML. Treat source files as untrusted and enforce existing resource limits on file count, size, record length and embedded data. Do not decode embedded photos merely to merge them. Reject unsafe filenames and malformed structures; avoid catastrophic regex and decompression paths. Review CSP and worker configuration using existing site conventions. Verify browser network activity during import/export with synthetic fixtures.

### 5.6 Localization and accessibility implementation

Use existing translation mechanism for all UI copy, diagnostics, plural forms and SEO pages. Keep vCard property names and exported values independent of UI locale. Use locale-aware numbers for display only. Reuse accessible file input, dialogs, status announcements and button components. Test keyboard reordering, removal, output mode selection, acknowledgment and download. Restore focus appropriately after removing a source or resetting the workspace.

## 6. SEO and content

- Canonical route: `/tools/vcard-merger`.
- Title: `Free vCard Merger – Combine Multiple VCF Files Online | Monica`.
- H1: `Free vCard Merger`.
- Meta description: `Combine multiple VCF and vCard files into one address book for free. No signup or upload required. Your contacts stay on your device.`
- Candidate queries: merge VCF files, combine vCard files, merge multiple VCF files into one, VCF joiner, vCard merger online, combine contact files. Validate demand and difficulty with DataForSEO; no search-volume claims are made here.
- Render descriptive content, headings, FAQ and internal links in static HTML. Use existing canonical, hreflang, sitemap and Open Graph conventions. Avoid near-duplicate keyword landing pages and unsupported structured-data claims.

Suggested content: how to combine files in three steps; what a VCF file contains; difference between merging files and merging duplicate contacts; mixed-version compatibility; local processing; how to import the result into another address book. Validate any platform-specific instructions against current documentation before publication.

FAQ: Is it free? Are contacts uploaded? Does merging remove duplicates? Can I combine different versions? Can I keep photos and custom properties? Why might a record be skipped? Can I convert the combined file to CSV? Answer plainly, using the actual implementation's limitations.

Link to the free tools index, vCard to CSV, CSV to vCard, vCard Viewer and relevant contact-organization guides. Link to future tools only when their pages are published.

## 7. Conversion and measurement

Contextual CTA after successful output and in the editorial section: **One address book. One place for all your relationships.** Bring your contacts together and keep track of the people who matter with Monica. Use existing marketing signup/discover destinations and verified product capabilities; never imply that arbitrary VCF import into Monica is available unless confirmed. No account requirement, forced email capture or download interstitial.

Reuse the site's consent-aware analytics adapter. Suggested events: `free_tool_viewed`, `free_tool_import_completed`, `free_tool_merge_started`, `free_tool_merge_completed`, `free_tool_merge_failed`, `free_tool_download_requested`, `free_tool_cta_clicked`, with tool slug `vcard-merger`. Only allow enumerated mode/version, coarse count/size buckets, sanitized error codes and duration buckets where privacy policy permits. Never send filenames, contact values, raw diagnostics or search terms. Do not treat a download request as verified disk save. Measure visits, successful merges, download requests and CTA conversions using the site's established attribution conventions. No additional analytics vendor required.

## 8. Test plan

### Unit and fixture tests

| Scenario | Expected outcome |
| --- | --- |
| Two single-contact files | Two output records in source order |
| Several multi-contact files | Exact sum of included records |
| Same contact or UID in multiple files | All records retained |
| Same filename for different inputs | Distinct source identities |
| Reorder sources | Record blocks reordered, contents unchanged |
| Mixed 2.1/3.0/4.0 inputs | Preserve versions or normalize explicitly |
| UTF-8 BOM, LF/CRLF, missing terminal newline | Valid record boundaries, no interior BOM |
| Mixed incompatible encodings | Preservation blocked with actionable explanation |
| Folded lines, quoted-printable, escaped text | No silent corruption |
| Embedded photos and custom properties | Preserved where supported; explicit losses otherwise |
| External photo URL | Preserved as data where supported, never fetched |
| Repeated fields, partial dates, Unicode | Semantic fidelity for supported conversions |
| Incomplete or malformed card | Explicit skip/block report, no invented repair |
| File with no readable cards | Error; excluded from minimum readable source count |
| Lossy target conversion | Acknowledgment required; stale acknowledgment invalidated |
| Malicious text, unsafe filename, huge properties | Safe rendering and bounded resource use |
| Repeated export with same inputs/options | Deterministic equivalent output |

Use synthetic data and legally redistributable fixtures. For preservation, compare raw record payloads where byte preservation is supported; otherwise compare documented semantic invariants. For normalized output, reparse the exported file and compare every supported field and record count. Explicitly test target-specific unsupported properties. Use representative exports from Apple, Google, Outlook and other relevant clients when available, with sanitized or synthetic contents. Compatibility claims require actual fixture or manual import verification.

### Browser and integration tests

Test file selection, drag/drop, append/remove/reorder, both export modes, preview search, filename validation, partial-export acknowledgment, cancellation, race conditions, repeat download, reset, dark mode, responsive layout, keyboard navigation and no-data-egress assertions. Use the existing test runner and Playwright conventions. Regression-test all three preceding tools after modifying shared modules. Measure large fixtures and verify no unhandled worker errors or accumulating object URLs.

## 9. Acceptance criteria

- [ ] Static, indexable tool page uses existing marketing layout, localization and SEO conventions.
- [ ] Two or more readable source files can be combined locally into one VCF download.
- [ ] Input order is deterministic and user-reorderable; duplicates remain intact.
- [ ] File counts, readable counts, skipped counts and output counts reconcile.
- [ ] Preservation is the default; normalization is explicit and version support is verified.
- [ ] Incompatible encodings and unsupported conversions are surfaced, not silently corrupted.
- [ ] Any partial or lossy export requires current explicit acknowledgment.
- [ ] Preview and search do not alter output membership.
- [ ] Output filename is validated; repeat download and reset work.
- [ ] No contact data leaves the browser or persists beyond the session.
- [ ] Accessibility, light/dark themes, mobile and error states are implemented.
- [ ] Shared-engine tests and previous tools pass; new fixture and browser tests pass.
- [ ] Performance limits are documented and benchmarked before publication.
- [ ] Marketing copy describes verified capabilities and limitations accurately.

## 10. Implementation sequence

1. Inspect existing tools, engine APIs and design components; document reuse and gaps.
2. Establish synthetic merge fixtures and expected record accounting before implementation.
3. Implement framework-independent merge planning, preservation and normalization using shared engine facilities.
4. Add diagnostics, acknowledgment and encoding-compatibility tests.
5. Implement worker integration and cancellation using existing infrastructure.
6. Build the Jigsaw page and interactive workspace according to approved design.
7. Integrate preview, filename/download, localization, SEO content and CTA.
8. Run unit, browser, security and regression tests; benchmark limits.
9. Submit one cohesive PR with simple user-facing title, scope, screenshots in light/dark and mobile, test evidence and remaining limitations.

## 11. Future reuse

The record framing, raw record extraction and output serialization should also support vCard Splitter (Tool 005), vCard Validator and later contact-cleaning tools. Do not build those features now. Avoid speculative abstractions: extend shared capabilities only where this tool or an existing tool needs them.

## 12. Agent instructions

**Claude Design:** Treat Section 4 as the design brief. Inspect existing screens and components before designing. Deliver actual suite-consistent designs with explicit error, preservation and normalization states. Do not introduce new branding or functionality outside the MVP.

**Claude Code:** Treat Sections 3, 5 and 8–10 as implementation requirements. Read the repository's instructions and prior tool code first. Resolve discrepancies by following existing conventions unless doing so compromises fidelity, privacy or acceptance criteria. Report any missing shared-engine capability, unsupported version conversion or unmet performance target explicitly. Do not pretend that planned APIs already exist. Do not change the product scope, deploy a new backend or create a separate repo. Keep implementation small, testable and deterministic.

**Decisions to validate:** Preservation-first is a proposed default prioritizing fidelity over uniform compatibility. Mixed-version imports and encoding compatibility need fixture verification. Proposed limits are not measured. Existing code and designs were not inspected during specification authoring; the preceding Markdown specifications establish intended conventions, not proof of implemented capabilities.

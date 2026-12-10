# Feature Specification: Free vCard to CSV converter

**Feature Branch**: `2026-12-09-vcard-to-csv` | **Created**: 2026-12-09 | **Status**: Clarified

**Input**: User description: "je veux un outil pour le site marketing" from the product spec `vcard-to-csv-spec.md` (the source for limits, field mapping and FAQ topics, not restated here) and the Claude Design project `87c52721-74e7-4e9f-8817-3c0ac27ba8e6`, file `vCard to CSV.dc.html` (the source for layout, states and copy). "Garde le placeholder de l'illustration." "Le code doit être parfait pour le convertisseur."

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Turn a vCard file into a spreadsheet (Priority: P1)

A reader exports their contacts from an iPhone, iCloud, Google or Outlook, drops the file on the page, checks the preview and downloads a CSV that opens correctly in Excel, Google Sheets or Numbers, without an account and without the file leaving their device.

**Why this priority**: it is the whole tool; everything else refines it.

**Independent Test**: drop a synthetic file of 3.0 cards, download, open the CSV in Excel and Google Sheets; every value is in its column with its accents intact, and the browser made no request carrying contact data.

**Acceptance Scenarios**:

1. **Given** the empty converter, **When** the reader drops or browses for one or more `.vcf` or `.vcard` files, **Then** each file is listed with its size, detected versions, contact count and issue count, and a preview of the first 20 contacts appears.
2. **Given** contacts with several emails, phones, addresses or websites, **When** the reader downloads Standard CSV, **Then** each value gets its own numbered column with its type label beside it, in the card's order, and nothing is merged or dropped.
3. **Given** a value starting with `=`, `+`, `-`, `@`, a tab or a line break, **When** it is exported, **Then** it is neutralised as text, and the FAQ explains the leading apostrophe.
4. **Given** a download was requested, **When** the success state shows, **Then** it reads "Your CSV is ready" and offers download again, start over and the Monica invitation.

### User Story 2 - Understand what could not be converted (Priority: P1)

A reader whose file holds a malformed card, a photo or custom fields sees how many contacts were skipped and why, per file, record and property, and can still export the valid ones.

**Why this priority**: silent loss is the worst outcome for someone migrating an address book.

**Independent Test**: a fixture mixing a broken card, a photo and an `X-` property yields a calm summary, an expandable issue list without raw contact content, and a CSV of the valid cards.

**Acceptance Scenarios**:

1. **Given** a file with no vCard in it, **When** it is added, **Then** it is marked "Could not be read" with the reason, and the other files' contacts stay available.
2. **Given** no valid contact remains, **When** the reader looks for the download, **Then** it is disabled and the reason is stated.

### User Story 3 - Choose the columns and the CSV dialect (Priority: P2)

A reader picks the columns they need (select all, reset defaults, select none), switches to the semicolon delimiter for a European Excel, or turns the BOM off, and the preview follows each change.

**Independent Test**: unticking Notes removes its column from the preview and the file; choosing none disables the download.

### User Story 4 - Export for Google Contacts or Outlook (Priority: P2)

A reader picks the Google Contacts or Microsoft Outlook format; headers, delimiter and encoding are fixed to that application's verified import format, and the reader is warned when Outlook keeps fewer values than a contact holds, with Standard CSV offered instead.

**Independent Test**: each preset's file imports into its application with fictional contacts and lands in the expected fields.

### User Story 5 - Large batches stay usable (Priority: P2)

A reader converts tens of thousands of contacts; the page shows progress, stays responsive, and can be cancelled.

**Independent Test**: 10,000 ordinary synthetic contacts are ready to download within 5 seconds on a representative desktop, and cancelling mid-read returns to the empty state.

### User Story 6 - Learn about the tool without JavaScript (Priority: P3)

A search engine or a reader without JavaScript reads the hero, how it works, supported formats, privacy and FAQ, and is told that the conversion needs JavaScript.

### Edge Cases

- Mixed 2.1, 3.0 and 4.0 cards in one batch; folded lines, quoted-printable, UTF-16, legacy charsets (warned, never silently replaced).
- Apple grouped labels (`item1.EMAIL` with `item1.X-ABLabel`), `tel:` URIs, escaped commas and semicolons, partial birthdays (`--03-14`, never a guessed year).
- Large embedded photos; files over the limits (50 files, 50 MiB, 50,000 contacts, 500 columns) are refused with a stated reason, never truncated silently.
- A file that is a `.vcf` in name only; a valid vCard named `.txt` dropped on the zone is read by content.
- Duplicate contacts are kept as they are; files and contacts keep their order.
- Right-to-left and CJK names render and export correctly.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The page MUST convert entirely in the reader's browser: no upload, no storage between visits, no request derived from contact data, no third-party code.
- **FR-002**: The converter MUST accept several files by picker and by drag and drop, append them to the batch, and allow removing one or clearing all.
- **FR-003**: Parsing MUST follow RFC 2426, RFC 6350 and documented vCard 2.1 behaviour, recover the valid cards after a malformed one, and never synthesise a missing value.
- **FR-004**: Every normalised field of the product spec's mapping table (§3.4) MUST be exportable, with its default selection and its fixed column order.
- **FR-005**: The CSV MUST follow RFC 4180 (CRLF, quoting, doubled quotes), give every row the header's column count, and protect every cell against formula injection.
- **FR-006**: The preview MUST use the same mapping as the download, show 20 rows a page, render values as text only, show an em dash for an empty cell, and offer a search that filters the preview only and says so.
- **FR-007**: Issues MUST be split into unreadable files, skipped contacts and field warnings, with totals and a list naming file, record and property, never the raw value.
- **FR-008**: Reading MUST happen off the main thread, report progress, and be cancellable; a reset or a changed setting MUST discard stale results.
- **FR-009**: The Google Contacts and Outlook presets MUST use headers verified against each application's current import format and pinned in tests., and both MUST ship in this release only after a real import into each application has been checked with fictional contacts.
- **FR-010**: The page MUST exist in all eight locales with translated slugs, copy, FAQ and metadata, its head from the shared SEO partial, a `WebApplication` and breadcrumb in its JSON-LD, a social card, and an entry in the sitemap and `/llms.txt`.
- **FR-011**: The tool MUST be linked from the header's Resources menu and from the footer; there is no Free tools index, so its breadcrumb is Home then the tool.
- **FR-012**: The hero illustration MUST stay a reserved placeholder (220 by 176) until the owner supplies the panda drawing in day and night versions; the layout MUST NOT shift when it arrives.
- **FR-013**: The page MUST meet WCAG 2.2 AA in both themes: native controls, `aria-live` status, a captioned preview table, no colour-only status, 44 px touch targets, reduced motion respected.
- **FR-014**: Measurement MUST stay the site's existing page views; the tool sends no event of its own in this release.
- **FR-015**: The change MUST be logged in `changes.php`.

### Key Entities

- **Batch**: the ordered files added, each with name, size, versions found, contact count and issues.
- **Contact**: one card, normalised to the product spec's data model (§5.2), with its source file and record index.
- **Issue**: severity, code, file, record, property; never the value.
- **Export settings**: profile, selected fields, delimiter, BOM.

## Success Criteria *(mandatory)*

- **SC-001**: Every fixture in the suite (versions, encodings, exporters, malformed and edge cases) converts to its expected golden CSV byte for byte.
- **SC-002**: 10,000 ordinary contacts are ready to download within 5 seconds; the page stays responsive throughout and cancellation takes effect within a second.
- **SC-003**: Zero network requests carry contact data during a full conversion, checked by request interception.
- **SC-004**: A first-time reader converts a file in under a minute, with no step needing explanation beyond the page.
- **SC-005**: The production build passes (dead links, SEO check), in all eight locales, both themes and on a 375 px wide screen with no page-level horizontal scroll.

## Assumptions

- The design file is the authority for layout, states and English copy; it is adapted to the site's own header, footer and design system tokens, and any departure is recorded in the plan.
- The "Try it with a sample file" link loads a fictional sample bundled with the page.
- Standard CSV headers stay English in every locale, as the product spec asks; only the interface is translated.
- The converter needs a new script beside `app.js` and new development dependencies (a type checker, a test runner, possibly a parser library); the plan names each one for the owner's approval, as the constitution requires.
- Out of scope: other tools, a Free tools index, a server, editing or deduplicating contacts, custom analytics events.

## Clarifications

### Session 2026-12-09

- Q: Google Contacts and Outlook presets in this release? → A: Yes, both, once each import is verified (FR-009).
- Q: A Free tools index page? → A: No; Resources menu and footer, two-crumb breadcrumb (FR-011).
- Q: Custom analytics events? → A: No; page views only (FR-014).

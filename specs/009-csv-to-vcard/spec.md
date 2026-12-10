# Feature Specification: Free CSV to vCard converter

**Feature Branch**: `2026-12-09-csv-to-vcard` | **Created**: 2026-12-09 | **Status**: Clarified

**Input**: User description: "cree l'outil inverse, csv-to-vcard-spec.md, le contraire de l'autre pr". The product spec is kept beside this file as `product-spec.md`, and is the source for the field registry, the aliases, the serializer rules, the copy and the FAQ topics, which are not restated here. The first tool, the vCard to CSV converter (`specs/008-vcard-to-csv/`, PR #74), is the model for everything this spec does not change: its page structure, its states, its engine, its worker and its tests.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Turn a spreadsheet of contacts into a vCard file (Priority: P1)

A reader with a contact list in a spreadsheet saves it as CSV, drops it on the page, checks that the columns were recognised, and downloads one `.vcf` file that their phone or address book imports, without an account and without the file leaving their device.

**Why this priority**: it is the whole tool; everything else refines it.

**Independent Test**: drop a fictional CSV whose headings are common ones (First Name, Last Name, E-mail, Mobile, Company, Birthday), download, and import the file into an address book: every contact arrives with its fields in the right place and its accents intact, and the browser made no request carrying contact data.

**Acceptance Scenarios**:

1. **Given** the empty converter, **When** the reader drops or browses for one or more `.csv` or `.tsv` files, **Then** each file is listed with its name, size, detected delimiter, detected encoding, data row count and issue count, and the mapping panel appears with the columns it recognised already assigned.
2. **Given** a CSV exported by the vCard to CSV converter (Standard CSV), **When** it is added, **Then** every column is recognised, including numbered emails, phones, addresses and websites with their type columns, without any manual mapping.
3. **Given** the mapping is complete, **When** the reader downloads, **Then** the file holds one complete vCard per eligible row, in file and row order, and the button states how many contacts it holds.
4. **Given** a download was requested, **When** the success state shows, **Then** it reads "Your vCard file is ready", offers download again and start over, and invites the reader to discover Monica; it never claims the file was saved.

---

### User Story 2 - Map my own column names (Priority: P1)

A reader whose CSV comes from a CRM or a hand-made spreadsheet sees each column with a sample value and a destination selector, corrects the suggestions, assigns repeated values to numbered groups (email 1, email 2), and is told about every column that still holds data but goes nowhere.

**Why this priority**: a CSV has no fixed layout, so without mapping the tool only works for files it already knows.

**Independent Test**: a fictional CSV with a "Customer ID" column, two email columns, an unrecognised "Portable" heading and two columns both mapped to Company; the reader maps "Portable" to a mobile phone, is blocked until the Company collision is resolved, acknowledges that Customer ID will not be included, and the download reflects exactly those choices.

**Acceptance Scenarios**:

1. **Given** a heading the tool does not recognise with certainty, **When** the mapping is suggested, **Then** that column stays unassigned; nothing is mapped on a guess.
2. **Given** two columns mapped to the same single-valued field, **When** the reader looks at the download, **Then** it is disabled and the collision is explained beside both columns until one is changed.
3. **Given** an unassigned column that holds data, **When** the reader tries to download, **Then** a summary names the column count and asks for an acknowledgement before exporting.
4. **Given** the reader changed a mapping by hand, **When** anything is re-detected, **Then** the manual choice is kept unless the reader explicitly resets or re-runs the automatic mapping.

---

### User Story 3 - See what could not be converted (Priority: P1)

A reader whose file holds rows without any name, email or phone, malformed quoting, or dates in an ambiguous format sees how many contacts are eligible, how many are skipped and why, per file, row and column, and can still export the eligible ones after confirming.

**Why this priority**: silent loss is the worst outcome for someone moving an address book.

**Independent Test**: a fixture mixing an empty-identity row, a broken quote and a `03/04/1990` birthday yields a calm summary, an issue list naming file, row and column without the raw value, a date format choice, and a vCard file of the eligible rows only after the reader confirms the partial export.

**Acceptance Scenarios**:

1. **Given** a file that is not a readable CSV (a binary spreadsheet, a file whose rows cannot be recovered), **When** it is added, **Then** it is marked "Could not be read" with the reason (for an Excel file, how to save it as CSV), and the other files stay usable.
2. **Given** a birthday column holding dates that could be day first or month first, **When** no date format is chosen, **Then** those dates are not guessed; the reader is asked to choose a format, and until then the affected dates are reported, never invented.
3. **Given** no eligible contact remains, **When** the reader looks for the download, **Then** it is disabled and the reason is stated.

---

### User Story 4 - Choose the vCard version (Priority: P2)

A reader picks vCard 3.0 (the default), 4.0 or 2.1, and the warnings and the preview follow the change. The download is always one `.vcf` file holding every eligible contact.

**Why this priority**: most readers keep the default; some devices and older address books need another version.

**Independent Test**: the same fixture exported in each version passes an independent vCard parser and the profile's golden file; a partial birthday warns in 3.0 and 2.1 and is kept in 4.0.

**Acceptance Scenarios**:

1. **Given** a mapped value the chosen version cannot hold, **When** the version changes, **Then** a version-specific warning names the field and the count of affected contacts.
2. **Given** any version, **When** the reader downloads, **Then** they receive one `contacts.vcf` file holding every eligible contact as a complete card, in file and row order.

---

### User Story 5 - Combine several files (Priority: P2)

A reader with several CSV exports adds them together; files sharing the same headings share one mapping, a file with different headings gets its own, and the result is one vCard file in file and row order, without merging duplicates.

**Independent Test**: two files with identical headings and a third with different ones produce two mappings, an explicit "Apply to matching files" action, and one file holding every eligible row of all three.

---

### User Story 6 - Override what was detected (Priority: P2)

A reader whose file was read with the wrong delimiter, encoding or header assumption opens the CSV settings, changes them, sees the raw table update, and the mapping and preview follow without stale results.

**Independent Test**: a semicolon-delimited Windows-1252 file opened as comma and UTF-8 shows a clear detection warning; switching to semicolon and Windows-1252 restores the accents and the columns.

---

### User Story 7 - Large files stay usable (Priority: P3)

A reader converts tens of thousands of rows; the page shows progress, stays responsive, and can be cancelled.

**Independent Test**: 10,000 ordinary synthetic rows are ready to download within 5 seconds on a representative desktop, and cancelling mid-read returns to the empty state.

---

### User Story 8 - Learn about the tool without JavaScript (Priority: P3)

A search engine or a reader without JavaScript reads the hero, how it works, an example CSV, the supported fields, the version guidance and the FAQ, and is told that the conversion needs JavaScript.

### Edge Cases

- Comma, semicolon and tab delimiters; quoted delimiters, doubled quotes, line breaks inside a cell, CRLF and LF, a BOM, trailing empty cells.
- UTF-8, UTF-16 with a BOM, Windows-1252 and ISO-8859-1; a file that fails strict UTF-8 is never silently decoded as something else without saying so.
- Headerless files (columns named Column 1, Column 2), duplicate headings, empty headings, a heading such as `__proto__`.
- A row with more cells than headings: the extra cells are reported, never dropped silently or shifted into other columns.
- A full name only: kept as the display name; never split into first and last name.
- A row with only an email or a phone: an explicit, labelled choice to use it as the display name, with a count of generated names.
- Phone numbers and postal codes with leading zeros or a leading plus are kept as written.
- Notes with line breaks; values containing commas, semicolons, colons or newlines that must not break the vCard structure (no property injection).
- Yearless birthdays (`--03-14` in 4.0, warned in 3.0 and 2.1), 29 February in a non-leap year, spreadsheet serial dates (not interpreted).
- Right-to-left and CJK names, long values folded without splitting a character.
- Files over the limits (50 files, 50 MiB, 50,000 rows) are refused with a stated reason, never truncated silently.
- Duplicate contacts and duplicate UIDs are kept as they are, never merged.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The page MUST convert entirely in the reader's browser: no upload, no storage between visits (mappings included), no request derived from contact data, no third-party code loaded from elsewhere.
- **FR-002**: The converter MUST accept several `.csv` and `.tsv` files by picker and by drag and drop, read them by content rather than by type, refuse binary spreadsheets with instructions, append to the batch, and allow removing one file or clearing all.
- **FR-003**: Parsing MUST be quote-aware (RFC 4180 and its common delimiter and encoding variants), detect delimiter, encoding and header row with manual overrides, and report malformed rows rather than shifting cells.
- **FR-004**: Every column MUST map to exactly one destination from a closed list (the product spec's target groups, §3.3) or to "Do not import". Repeated fields use numbered groups; a type column attaches to its group.
- **FR-005**: Automatic mapping MUST be deterministic and conservative: case and accent insensitive aliases in every site locale, the first tool's Standard CSV headings and its Google Contacts and Outlook headings, specific aliases before generic ones, ambiguous headings left unassigned, manual choices never overwritten without an explicit action.
- **FR-006**: A single-valued field mapped twice MUST block the download until resolved; unassigned columns holding data MUST be acknowledged before download; a partial export MUST state exactly how many contacts are omitted.
- **FR-007**: Values MUST be normalised by the product spec's rules (§3.4): no inferred surnames, no guessed dates, no invented years, phones and postal codes kept as strings, no splitting on commas or semicolons.
- **FR-008**: The output MUST follow RFC 6350 for 4.0, RFC 2426 for 3.0 and the vCard 2.1 specification for 2.1, each through its own profile (escaping, parameters, dates, line folding in bytes with CRLF), with 3.0 as the default. Property names MUST come from the registry only.
- **FR-009**: The preview MUST use the same mapping and normalisation as the download, show 20 contacts a page with name, emails, phones, company and birthday, expand to every mapped value, render values as text only, and offer a search that filters the preview only and says so.
- **FR-010**: Issues MUST be split into unreadable files, mapping problems, skipped rows and version warnings, with totals and a list naming file, row and column, never the raw value.
- **FR-011**: Reading, mapping and writing MUST happen off the main thread, report progress, and be cancellable; a changed setting or mapping MUST discard stale results.
- **FR-012**: The conversion engine MUST extend the first tool's engine (its decoder, its `Contact` model and its issue model), not duplicate it; the first tool's golden files MUST stay unchanged.
- **FR-013**: A Standard CSV written by the first tool and read back by this one MUST give back the same contacts for every field both tools support (round trip), checked by tests.
- **FR-014**: The page MUST exist in all eight locales with translated slugs, copy, FAQ and metadata, its head from the shared SEO partial, a `WebApplication` and breadcrumb in its JSON-LD, a social card, and an entry in the sitemap and `/llms.txt`.
- **FR-015**: The two tools MUST link to each other, and the new tool MUST be linked from the header's Resources menu and from the footer. There is no Free tools index: `tools` stays pageless, its redirect keeps pointing at the vCard to CSV converter, and the breadcrumb is Home then the tool.
- **FR-016**: The hero illustration MUST be a reserved placeholder of the first tool's size until the owner supplies a panda drawing in day and night versions; the layout MUST NOT shift when it arrives.
- **FR-017**: The page MUST meet WCAG 2.2 AA in both themes: native controls with visible labels for every mapping row, `aria-live` status without announcing every row, a captioned preview table, status never by colour alone, 44 px touch targets, reduced motion respected, no page-level horizontal scroll at 320 px.
- **FR-018**: Measurement MUST stay the site's existing page views; the tool sends no event of its own in this release.
- **FR-019**: Compatibility claims (iPhone, Android, Google Contacts, Outlook) MUST appear on the page only for imports actually checked with fictional contacts, recorded in the feature's import check.
- **FR-020**: The change MUST be logged in `changes.php`.

### Key Entities

- **Batch**: the ordered files added, each with name, size, detected and overridden settings (delimiter, encoding, header row), row count and issues.
- **Schema**: the ordered headings of a file, identified by position; files with identical schemas can share a mapping.
- **Column mapping**: one column, its destination (field, group, fixed type) or none, and whether it was suggested or chosen.
- **Contact**: one eligible row, normalised to the first tool's `Contact` model, with its source file and row.
- **Issue**: severity, code, file, row, column; never the value.
- **Export settings**: vCard version, date format, display-name fallback.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Every fixture in the suite (delimiters, encodings, exporters, malformed and edge cases) converts to its expected golden vCard, per version, byte for byte, and every output passes an independent vCard parser.
- **SC-002**: Round trip: every vCard fixture of the first tool, converted to Standard CSV and back, gives the same contacts for every supported field.
- **SC-003**: 10,000 ordinary rows are ready to download within 5 seconds on a representative desktop; the page stays responsive throughout and cancellation takes effect within a second.
- **SC-004**: Zero network requests carry contact data during a full conversion, success or failure, checked by request interception with canary values.
- **SC-005**: A first-time reader with a common spreadsheet converts it in under two minutes, with no step needing explanation beyond the page.
- **SC-006**: The first tool's tests and golden files pass unchanged, and the production build passes (dead links, SEO check) in all eight locales, both themes and on a 320 px wide screen.

## Assumptions

- The first tool's page, states and components are the design reference; a Claude Design file may refine the mapping panel, and any departure from the first tool is recorded in the plan.
- The "Try it with a sample file" link loads a fictional sample CSV bundled with the page, with several emails, an unmapped column and an ambiguous birthday.
- vCard property names, CSV headings in the sample and the vCard syntax stay the same in every locale; only the interface is translated. The date format is chosen explicitly, never inferred from the page's language.
- The display-name fallback (email, then phone) is offered but off by default.
- Several values in one cell (for example "a@x.com; b@y.com") are kept as one value; no multi-value splitting rule ships in this release.
- No new runtime dependency is added for CSV parsing; the parser is written in the engine and tested like the first tool's. Any new dependency is named in the plan for the owner's approval.
- Out of scope: one file per contact (ZIP), a Free tools index, XLS or XLSX reading, editing or deduplicating contacts, photos, connecting to Google, Apple or Outlook accounts, a server, custom analytics events, the further tools in §11 of the product spec.

## Clarifications

### Session 2026-12-09

- Q: With a second tool, does `/en/tools/` become a Free tools index? → A: No; it stays pageless, the breadcrumb is Home then the tool, and both tools are linked from the Resources menu and the footer (FR-015).
- Q: Offer one file per contact as a ZIP? → A: No; one `.vcf` only in this release (User Story 4).

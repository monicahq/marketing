# Feature Specification: Free vCard viewer

**Feature Branch**: `2026-12-09-vcard-viewer` | **Created**: 2026-12-09 | **Status**: Draft

**Input**: User description: "cree un autre outil, basé sur la spec suivante: vcard-viewer-spec.md", with the Claude Design file `vCard Viewer.dc.html` (project `87c52721-74e7-4e9f-8817-3c0ac27ba8e6`). The product spec is kept beside this file as `product-spec.md` and is the source for the Overview sections (§3.4), the diagnostics examples (§3.9), the security rules (§5.5) and the test plan (§8), which are not restated here. The two converters (`specs/008-vcard-to-csv/`, `specs/009-csv-to-vcard/`) are the model for everything this spec does not change: page structure, engine, worker, tests. The design file is the source for the layout, the states and the English copy.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See who is in a vCard file without importing it (Priority: P1)

A reader with a VCF attachment or an address book export drops it on the page, sees how many contacts it holds, and reads any of them, without an account, without importing it anywhere, and without the file leaving their device.

**Independent Test**: drop a fictional iCloud-style file; the summary reads its contact count, file count and versions, the first readable contact is selected, its Overview shows every email, phone and address with its label, and the browser made no request carrying contact data.

**Acceptance Scenarios**:
1. **Given** the empty viewer, **When** the reader drops or browses for one or more `.vcf` or `.vcard` files, **Then** the workspace shows the total records, readable contacts, records with issues and source files, and selects the first readable contact.
2. **Given** a selected contact, **When** the Overview tab shows, **Then** only populated sections appear, every repeated value is kept with its original label (Apple `item1.X-ABLabel` included), notes keep their line breaks and nothing is reformatted or invented.
3. **Given** a contact without a name, **When** it is listed, **Then** it reads "Unnamed contact" with an email or phone as secondary text; no name is made up from a value.

### User Story 2 - Find one person in a large address book (Priority: P1)

A reader with thousands of contacts searches by name, nickname, email, phone or company, sorts, and filters by what is present or missing, and the selection and the counts stay right.

**Independent Test**: on 5,000 synthetic contacts, "élise 0612" finds the contact named Elise whose phone is `06 12…`; filtering "Has birthday" and "Missing email" combines as AND across groups and OR within one; the selected contact stays selected while it is still visible.

**Acceptance Scenarios**:
1. **Given** a search, **Then** every whitespace-separated term must match one of the indexed fields, case and accent insensitively, phones by digits only; the help text names the fields searched.
2. **Given** a sort by display name, first name, last name or company, **Then** collation follows the page's language, ties keep file order, missing values go last, and the direction can be reversed; "Original order" is the default.
3. **Given** filters and a search that hide the selected contact, **Then** the first visible readable contact is selected, or an explicit "No contact selected" state shows; the totals never change, the filtered count shows separately.
4. **Given** more results than fit, **Then** the list shows 100 rows and a "Show 100 more" button; the page never renders every record at once.

### User Story 3 - Inspect the original properties (Priority: P1)

A reader troubleshooting an import opens the Properties tab to see every property in file order (group, name, parameters, decoded value, custom and `X-*` ones marked "Custom", never as invalid) and the Raw vCard tab to see the record's original decoded text.

**Independent Test**: a record with an `X-SOCIALPROFILE`, a grouped Apple label and an embedded photo shows all of them in Properties, the photo as "Binary data" with its size and a bounded preview, and the Raw tab shows the exact source lines, folds included.

**Acceptance Scenarios**:
1. **Given** a value longer than 280 characters, **Then** Properties shows the start and a "Show all" control; a raw record longer than 6,000 characters shows a marked preview, "Show everything" and a copy that copies all of it.
2. **Given** the Raw tab, **Then** it is labelled "Original decoded text", is selectable monospace text that wraps by default with a toggle, and never interprets the source as markup.

### User Story 4 - Copy or extract one contact (Priority: P2)

A reader copies one value, a whole contact's details as plain text, or the raw text, and downloads one contact as its own `.vcf` file, leaving the original unchanged.

**Independent Test**: "Download vCard" on the second record of a three-record CRLF file with a BOM and non-ASCII names gives exactly that record's bytes; "Copy details" puts every visible value, repeats included, on the clipboard without binary data, and a refused clipboard shows "Could not copy" with what to do instead.

### User Story 5 - Understand a damaged file (Priority: P2)

A reader whose file has a record without `END:VCARD`, an invalid birthday, an unsupported photo or a remote photo sees each problem in plain words, with its line and property, separated by severity (error, warning, note), and still reads every record whose boundaries are reliable.

**Independent Test**: a fixture with those four cases lists one unreadable record (its text kept in the Raw tab), three readable ones with their diagnostics, and requests nothing from the remote photo's address.

### User Story 6 - Several files, and back to the list on a phone (Priority: P3)

A reader opens several files, filters by source file, removes one (its records, raw text and images go with it) or clears all. On a phone the list comes first, a contact opens full width with "Back to contacts", and going back restores the search, filters, scroll and focus on the row.

### User Story 7 - Learn about the tool without JavaScript (Priority: P3)

A search engine or a reader without JavaScript reads the hero, how it works, the Monica invitation, the two other tools and the FAQ, and is told the viewer needs JavaScript.

### Edge Cases
- vCard 2.1, 3.0 and 4.0 in one file; an unknown version reported, not guessed; a record with no VERSION read as far as possible.
- UTF-8 with or without BOM, quoted-printable, legacy encodings and folding, through the shared engine and its overrides.
- Duplicate names and UIDs stay distinct records, never merged; partial and invalid dates (`--0312`, `2023-02-30`) shown as written, the invalid one with a warning.
- Photos: JPEG, PNG, GIF, WebP verified by signature; SVG, HTML or unknown bytes refused; over 5 MiB or 16 megapixels not displayed; a URI never fetched; initials instead.
- Markup and script in names, notes, parameters, filenames and raw text are shown as text and never run.
- Right-to-left, CJK and mixed-direction values are displayed with the right direction.
- Over 50 files or 50 MB in total: nothing is added and the reason is stated; reading can be cancelled, keeping the files already open.
- A file with no vCard record: a recovery state naming it, with "Choose another file".

## Requirements *(mandatory)*

### Functional Requirements
- **FR-001**: The viewer MUST read entirely in the reader's browser: no upload, no storage between visits, no request derived from contact data, no remote photo or URL ever fetched, and no event of its own sent to analytics.
- **FR-002**: The viewer MUST accept several `.vcf` and `.vcard` files by picker and drag and drop, read them by content, append them in order, and allow removing one file or clearing all, explaining that the original files are unchanged.
- **FR-003**: Parsing MUST reuse and, where needed, extend the shared contact engine (decoder, `Contact` model, issues) to keep each record's properties in order with their groups and parameters, its source range and its diagnostics; both converters' golden files MUST stay unchanged.
- **FR-004**: Reading and indexing MUST happen off the main thread with progress and cancellation; a newer operation MUST discard stale results; one file failing MUST NOT discard the others.
- **FR-005**: The workspace MUST follow the design file: summary with an expandable file list, "Add files" and "Clear all"; a list pane with search, sort, filters and count; a detail pane with avatar, name, role, source metadata, "Download vCard", "Copy details" and the tabs Overview, Properties, Raw vCard.
- **FR-006**: Search, sort and filters MUST behave as User Story 2 states, on stable record identifiers, with the filters Has email, Has phone, Has birthday, Has photo, Missing email, Missing phone, Has issues and, with several files, Source file.
- **FR-007**: The Overview MUST show the sections of product spec §3.4 only when populated, keeping every repeated value, original labels, partial dates and phone numbers as written, and notes as plain text.
- **FR-008**: "Download vCard" MUST give the record's exact original bytes when its range is reliable; otherwise it MUST be disabled with the reason. No record is reconstructed or repaired.
- **FR-009**: Every imported value MUST be rendered as text only; nothing is linked automatically, and download names MUST be sanitised, with "Unnamed contact" as the fallback and `.vcf` as the extension.
- **FR-010**: Embedded photos MUST be decoded only for visible rows and the selected contact, and every object URL released on change of selection, removal and reset.
- **FR-011**: Diagnostics MUST be per file and per record, with severity, line, property and a plain-language message; custom properties are never diagnostics.
- **FR-012**: The page MUST exist in all eight locales with translated slugs, copy, FAQ (the design file's eight questions) and metadata, its head from the shared SEO partial, a `WebApplication` and breadcrumb in its JSON-LD, a social card, and an entry in the sitemap and `/llms.txt`.
- **FR-013**: The three tools MUST link to each other, and the viewer MUST be linked from the header's Resources menu and from the footer. `tools` stays pageless and the breadcrumb is Home then the tool, not the design's "Free tools" crumb.
- **FR-014**: The page MUST end with the Monica invitation ("Turn your address book into something more.", "Discover Monica"), which never blocks the viewer and never implies contacts were imported.
- **FR-015**: The hero illustration MUST be a reserved placeholder until the owner supplies a panda in day and night versions; the layout MUST NOT shift when it arrives.
- **FR-016**: The page MUST meet WCAG 2.2 AA in both themes: keyboard-operable tabs with selected state, list rows as buttons with a visible selected state, restrained `aria-live` announcements for load, counts and copy, status never by colour alone, 44 px touch targets, reduced motion respected, no page-level horizontal scroll at 320 px.
- **FR-017**: A "Try with sample contacts" action MUST load a bundled, clearly fictional sample only on the reader's request.
- **FR-018**: The change MUST be logged in `changes.php`.

### Key Entities

- **Source**: one file opened, with its name, size, versions, record count and issues; its text kept once.
- **Record**: one vCard in a source, with a stable identifier, its ordinal, its properties, its source range, its `Contact` when readable, and its diagnostics.
- **Property**: group, name, parameters, decoded value, line, and whether it is known or custom.
- **Diagnostic**: severity, code, line, property and message; never sent anywhere.
- **Query**: search text, sort and direction, filters; derived results never change the records.

## Success Criteria *(mandatory)*

### Measurable Outcomes
- **SC-001**: Every fixture (versions, encodings, exporters, malformed and edge cases) gives its expected records, properties and diagnostics, and every extracted record matches its source bytes exactly.
- **SC-002**: 5,000 ordinary contacts show their first results within 2 seconds on a representative desktop, and a search or filter answers within 200 ms; 50,000 simple records stay usable or are refused with a stated limit.
- **SC-003**: Zero network requests carry contact data, filenames or diagnostics during a full session, success or failure, checked by request interception with canary values.
- **SC-004**: A first-time reader finds a named contact in a 1,000-contact file in under one minute with no explanation beyond the page.
- **SC-005**: Both converters' tests and golden files pass unchanged, and the production build passes (dead links, SEO check) in all eight locales, both themes and on a 320 px wide screen.

## Assumptions

- The design file's English copy is the source draft; every string goes through `lang/`. Its "Free tools" crumb and site header are illustrative; the site's own header, footer and breadcrumb apply.
- Limits are the converters' (50 files, 50 MB, 50,000 records) and the design's (5 MB per photo, 6,000 raw characters before truncation, 100 rows per page of the list); measured results go in the pull request.
- vCard property names, raw text and imported values are never translated; only the interface is.
- No new runtime dependency; any is named in the plan for the owner's approval.
- Out of scope: editing, merging, deduplicating, repairing or converting contacts, a Free tools index, remote address books, opening a file from a URL, a handoff of contacts to the other tools, custom analytics events.

# Feature Specification: Free vCard merger

**Feature Branch**: `2026-12-09-vcard-merger` | **Created**: 2026-12-09 | **Status**: Draft

**Input**: User description: "nouvel outil: vcard-merger-spec.md", with the Claude Design file `vCard Merger.dc.html` (project `87c52721-74e7-4e9f-8817-3c0ac27ba8e6`). The product spec is kept beside this file as `product-spec.md` and the design file as `design/vcard-merger.dc.html`. The product spec is the source for the record accounting example (§3.3), the filename rules (§3.7), the algorithm's safety rules (§5.3), the security rules (§5.5) and the test plan (§8), which are not restated here. The three earlier tools (`specs/008-vcard-to-csv/`, `specs/009-csv-to-vcard/`, `specs/010-vcard-viewer/`) are the model for everything this spec does not change: page structure, engine, worker, limits, tests. The design file is the source for the layout, the states and the English copy.

## User Scenarios & Testing *(mandatory)*
### User Story 1 - Combine several contact files into one (Priority: P1)
A reader with exports from an old phone and a new phone (or several accounts) drops them on the page and downloads one `.vcf` holding every contact from every file, in file order, without an account and without the files leaving their device.

**Independent Test**: drop two fictional files of 241 and 236 contacts; the summary reads 2 files and 477 readable contacts, the button reads "Merge and download 477 contacts", and the downloaded `merged-contacts.vcf` holds 477 records, the first file's in its order, then the second's, each record's text identical to its source; the browser made no request carrying contact data.

**Acceptance Scenarios**:
1. **Given** the empty merger, **When** the reader drops or browses for `.vcf` or `.vcard` files, **Then** each is read by its content (not its extension), appended in selection order, and listed with its name, size, versions, readable count and issue status.
2. **Given** the same person (same name, email or UID) in two files, **When** the files are combined, **Then** both records are in the output, and the summary says "Duplicate contacts are kept. This tool combines files, not people." Nothing is ever called "unique".
3. **Given** only one readable file, **When** it is listed, **Then** its contacts can be previewed but the merge is disabled, with "Add at least one more file to combine" beside it.
4. **Given** a successful merge, **Then** a completion panel states the file name, contact count, size, the version or versions written, and any left out or warnings; it offers "Download again" and "Start over", says the download started (never that the file was saved), and only then shows the Monica invitation.

### User Story 2 - Choose the order of the files (Priority: P1)
A reader decides which file's contacts come first, by dragging a file or with Move up / Move down buttons, and removes a file added by mistake.

**Independent Test**: with three files, moving the third to the top by keyboard alone changes the output's record order to that file's records first and nothing else; the move is announced to a screen reader.

**Acceptance Scenarios**:
1. **Given** several files, **When** one is moved, **Then** only the order of the record blocks changes, never their content, and the preview follows the new order.
2. **Given** a file removed, **Then** its records leave the session (the file on disk is untouched), focus moves to a sensible neighbour, and any generated output or acknowledgment becomes stale.
3. **Given** "Clear all", **Then** the reader confirms first ("Remove all 3 files from this page?").
4. **Given** the same file chosen twice, or two files with the same name, **Then** both stay as separate rows; a repeated file shows "Possible repeat" and is never removed automatically.

### User Story 3 - Know what will be left out before downloading (Priority: P1)
A reader whose file contains incomplete records (no `END:VCARD`, no `VERSION`) is told how many cannot be included and why, before the download, and decides whether to continue with the readable ones.

**Independent Test**: three files, one holding 2 incomplete records among 14; the summary reads "Cannot be included: 2", the merge stays disabled until the reader ticks "Continue with N readable contacts and leave out 2 incomplete records", and adding, removing or reordering a file, or changing the output, unticks it.

**Acceptance Scenarios**:
1. **Given** incomplete records, **Then** the tool never invents a missing marker, repairs, guesses or includes a fragment; "Details" on the file lists each by record number and reason, without contact content.
2. **Given** a file with no readable record, **Then** it is shown as "Could not be read" with a way to remove it, and does not count toward the two files needed.
3. **Given** the counts, **Then** files, readable contacts, records that cannot be included and records with warnings reconcile; warnings overlap readable contacts ("still included") and are never added to them.

### User Story 4 - Make every contact the same vCard version (Priority: P2)
A reader whose target app refuses a file mixing versions chooses "Convert to one version" and a target, sees which properties the target cannot hold, and confirms before downloading.

**Independent Test**: converting a mix of 2.1, 3.0 and 4.0 to 3.0 lists every `ANNIVERSARY`, `GENDER` and `KIND` with its file, record and reason; the merge is disabled until "I understand these properties will be left out" is ticked; "Keep original versions instead" returns to preservation; the output reparses to the same number of records, all `VERSION:3.0`, UTF-8.

**Acceptance Scenarios**:
1. **Given** the default, **Then** "Preserve original versions" is selected and the version picker is not shown as active; beside it, the tool says a mixed file may not import everywhere and names the versions the output will contain.
2. **Given** "Convert to one version", **Then** the targets 3.0 (default) and 4.0 are offered; 2.1 is shown unavailable with its reason until conversion to it is verified, and files already in 2.1 can still be preserved.
3. **Given** a lossy conversion, **Then** nothing is lost silently: every property the target cannot hold is reported with its file, record number and reason, and the acknowledgment is required again after any change to the files, their order or the target.
4. **Given** a photo or URL stored as a web address, **Then** it is never fetched, in either mode.

### User Story 5 - Files that cannot be combined as they are (Priority: P2)
**Independent Test**: a UTF-8 file and a Windows-1252 file in preservation mode block the merge with a message naming both encodings and a "Convert to one version" action (which writes everything in UTF-8); choosing it enables the merge; the mode never changes on its own.

### User Story 6 - Check the result before downloading (Priority: P2)
A reader looks through the contacts in export order, searches for one, and sees which file each came from, knowing that search only filters the preview.

**Independent Test**: on 491 contacts, the preview shows 20 rows in export order with "Show 50 more"; searching "martin" shows "N contacts match · 491 in your file"; a search with no match says the file still contains all 491 and offers "Clear search"; the download count never changes. A contact without a name reads "Unnamed contact". There are no checkboxes, edit or delete controls.

### User Story 7 - Name the file (Priority: P3)
A reader renames the output. The basename is trimmed, `.vcf` is added once whatever its case, and an empty name, a path separator, a control character or a reserved system name is refused inline, disabling the merge. Renaming alone does not invalidate a file already built; the next download uses the new name.

### User Story 8 - Long files, cancelling and failures (Priority: P3)
Reading and combining show real progress (or an indeterminate bar, never a fake percentage) and can be cancelled; cancelling reading keeps the files already read. If the browser runs out of memory while building the file, the files and settings stay, with "Try again" and "Back to settings".

### User Story 9 - Learn about the tool without JavaScript (Priority: P3)
A search engine or a reader without JavaScript reads the hero, how it works, the difference between combining files and merging duplicates, the two output modes and the versions, the privacy section, the related tools, the FAQ and the Monica invitation, and is told the merger needs JavaScript.

### Edge Cases
- UTF-8 with a BOM in a second or later file, LF and CRLF mixed, a file without a final line break: the output has clean record boundaries and no BOM inside it.
- Folded lines, quoted-printable, escaped text, embedded photos and `X-` properties are copied untouched in preservation; in conversion they are carried where the target can hold them and reported otherwise.
- A file mixing versions; an unknown version reported, never guessed. Markup or script in names, filenames and diagnostics is shown as text and never runs.
- Over 50 files, 50 MB in total or 50,000 contacts: the excess is refused before it is read, with the reason; the files already added stay.
- An input or option change while a file is being built discards that build; two builds never run at once. "Try it with three example files" loads clearly fictional files on request only.

## Requirements *(mandatory)*
### Functional Requirements
- **FR-001**: The merger MUST work entirely in the reader's browser: no upload, no storage between visits, no contact data in a URL, no remote photo or URL fetched, and no event of its own sent to analytics.
- **FR-002**: Files MUST be added by picker and by drag and drop, read by content, appended in order, with "Add more files" always visible, removal per file and "Clear all" with confirmation; the original files are unchanged.
- **FR-003**: Parsing and serialising MUST reuse and, where needed, extend the shared contact engine and its diagnostics, keeping each record's original text span; the earlier three tools' tests and golden files MUST stay unchanged.
- **FR-004**: Records MUST be collected in file order then record order, never keyed by name, email or UID; output count MUST equal readable records included.
- **FR-005**: Preservation (the default) MUST copy each complete record's original text, joined with a safe record boundary, with no interior BOM, and MUST block, never transcode silently, when the sources' encodings cannot share one readable file.
- **FR-006**: Conversion MUST rewrite every included record in the chosen target version, in UTF-8, through the shared serializer; only targets verified by the engine's fixtures are offered (3.0 and 4.0 at launch); every property the target cannot hold is reported by file, record and reason.
- **FR-007**: The merge MUST be disabled, with the reason stated beside it, until there are two files with readable contacts, a valid file name, and the current acknowledgment of any left-out records or lost properties; acknowledgments MUST reset when the files, their order or the output mode change, and MUST NOT override a blocking encoding error.
- **FR-008**: Reading and combining MUST happen off the main thread with progress and cancellation; a newer change MUST discard stale results.
- **FR-009**: The workspace MUST follow the design file: file list with drag handle, position, name, meta, issue badges, Details disclosure, Move up / Move down / Remove; summary of four counts; Output with the two radio cards and the target picker; File name; Preview with search; the merge button; the success, failure and Monica invitation panels.
- **FR-010**: The preview MUST list contacts in export order, a page at a time, with search on name, email, phone and company that never changes the output, and separate full and filtered counts.
- **FR-011**: The output file name MUST follow product spec §3.7, default `merged-contacts.vcf`; the file MUST be offered as a vCard download and its object URL released without racing the download.
- **FR-012**: Imported values and file names MUST be rendered as text only.
- **FR-013**: The page MUST exist in all eight locales with translated slugs, copy, FAQ (the design file's seven questions) and metadata, its head from the shared SEO partial, a `WebApplication` and breadcrumb in its JSON-LD, a social card, and entries in the sitemap and `/llms.txt`.
- **FR-014**: The four tools MUST link to each other, and the merger MUST be linked from the header's Resources menu and from the footer. `tools` stays pageless and the breadcrumb is Home then the tool, not the design's "Free tools" crumb.
- **FR-015**: The Monica invitation ("One address book. One place for all your relationships.", "Discover Monica") MUST appear after a successful merge and in the editorial section, never before the download, and never imply the file was imported into Monica.
- **FR-016**: The hero illustration MUST be a reserved space until the owner supplies a panda in day and night versions; the layout MUST NOT shift when it arrives.
- **FR-017**: The page MUST meet WCAG 2.2 AA in both themes: every action reachable by keyboard (drag is never the only way to reorder), restrained `aria-live` announcements for additions, removals, moves, validation and completion, status never by colour alone, 44 px touch targets, reduced motion respected, no page-level horizontal scroll at 320 px.
- **FR-018**: The change MUST be logged in `changes.php`.

### Key Entities
- **Source**: one file added, with a session identifier, its position, name, size, encoding, versions, readable records, left-out records and warnings.
- **Record**: one vCard in a source, with a stable identifier, its ordinal, its version, its original text span, its contact summary for the preview and its diagnostics.
- **Output settings**: the mode (preserve, or convert with a target version), the file name, and the acknowledgments bound to the current revision of files and settings.
- **Plan**: the result of evaluating the sources against the settings: counts, versions written, left-out records, lost properties, blocking errors; it is what the button and summary read.
- **Merged file**: the bytes built from a plan, its name, count, size and notes; discarded when anything it was built from changes.

## Success Criteria *(mandatory)*
### Measurable Outcomes
- **SC-001**: Every fixture in product spec §8 gives its expected record count and order; in preservation every output record matches its source text exactly, and in conversion the output reparses to the same count with every supported field equal.
- **SC-002**: Three files totalling 5,000 ordinary contacts are read and combined within 3 seconds on a representative desktop; 50,000 simple records stay usable or are refused with a stated limit; measured figures are in the pull request.
- **SC-003**: Zero network requests carry contact data, filenames or diagnostics during a full session, success or failure, checked by request interception with canary values.
- **SC-004**: A first-time reader combines two files and downloads the result in under one minute with no explanation beyond the page, and can say afterwards that duplicates were kept.
- **SC-005**: The earlier tools' tests and golden files pass unchanged, and the production build passes (dead links, SEO check) in all eight locales, both themes and on a 320 px wide screen.

## Assumptions

- The design file's English copy is the source draft; every string goes through `lang/`. Its site header, footer and "Free tools" crumb are illustrative; the site's own apply.
- Limits are the shared engine's (`LIMITS`: 50 files, 50 MB, 50,000 contacts), which the design also states.
- Conversion keeps photos, groups and custom properties wherever the target can hold them (research R6); anything it cannot is reported, never dropped silently.
- No custom analytics events at launch, as with the viewer (product spec §7 is deferred).
- vCard property names and contact values are never translated, and there is no new runtime dependency.
- Out of scope: identity matching, deduplication, editing, excluding contacts one by one, repair, remote URLs, ZIP archives, a Free tools index, a handoff of contacts to the other tools, splitting files.

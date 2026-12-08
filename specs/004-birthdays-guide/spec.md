# Feature Specification: Second guide, "How to remember birthdays and anniversaries"

**Feature Branch**: `2026-12-08-keep-in-touch-guide` (the owner asked to stay on the first guide's branch)

**Created**: 2026-12-08

**Status**: Draft

**Input**: User description: "toujours dans cette branche, faire ce guide la: /home/djaiss/Downloads/how-to-remember-birthdays-and-anniversaries.md"

Source: the owner's draft at that path (about 3,900 words, ten numbered sections, a checklist, an FAQ,
a closing section, a related guides list, and HTML comments carrying editorial and verification
instructions). The draft's body is the owner's copy; its comments are instructions for this work and
never reach a reader. The guides section, its layout and the Resources menu wiring come from the first
guide ([003](../003-keep-in-touch-guide/spec.md)); this guide reuses them unchanged.

## User Scenarios & Testing *(mandatory)*

### User Story 1: Read practical advice on remembering important dates (Priority: P1)

A reader who searched for how to remember birthdays lands on the guide and reads it through: which
dates to keep, how to collect them, where to keep them, how to time reminders, the monthly review,
personal messages, awkward dates, what to do after forgetting, common mistakes, a checklist and an FAQ.

**Why this priority**: the guide exists to answer that search; everything else serves it.

**Independent Test**: open the English guide, read it top to bottom, and check that every section of
the draft is present, in order, with the owner's wording.

**Acceptance Scenarios**:

1. **Given** the guide in any locale, **When** a reader opens it, **Then** they see the title, the introduction, a table of contents, the ten sections, the checklist, the FAQ, the closing section and the related guides, all in their language.
2. **Given** a phone, **When** the reader scrolls any of the four tables, **Then** each stays readable without shrinking the text.
3. **Given** the built page, its Markdown copy and `/llms.txt`, **When** they are searched for the draft's editorial comments, **Then** none is found.

### User Story 2: Remember dates with Monica, by following section 7 (Priority: P1)

A reader who wants their dates kept with the people they belong to follows section 7 in Monica: record
a birthday on a contact, get reminded in time, record an anniversary, keep a gift idea nearby, and see
what is coming, with a real screenshot for each step Monica supports.

**Why this priority**: it is where the guide meets the product, and the draft forbids publishing it unverified.

**Independent Test**: follow every step of section 7 in a current Monica instance and get the result each screenshot shows.

**Acceptance Scenarios**:

1. **Given** section 7, **When** each step is compared with the current application and its code, **Then** every label, menu and result matches, and no step describes something Monica does not do.
2. **Given** a capability the draft asks about that Monica lacks (a yearless date, an advance reminder, an anniversary on a relationship, an upcoming dates view), **When** section 7 reaches it, **Then** the text states the limitation or offers the calendar workaround, with no screenshot of it.
3. **Given** a screenshot, **When** a reader looks at it, **Then** it shows a real Monica screen with demo data, carries alt text describing what it shows, and has a caption explaining the step.

### User Story 3: Move between the guides and the rest of the site (Priority: P2)

A reader reaches this guide from the Resources menu, and moves from it to the first guide and to the
personal CRM page; a search engine finds it through the sitemap, hreflang and `/llms.txt`.

**Why this priority**: a second guide is what makes the guides a section rather than a page.

**Independent Test**: from any page in any locale, open Resources and reach a guide in two actions; from this guide, reach the first one in one.

**Acceptance Scenarios**:

1. **Given** the Resources menu, **When** the reader selects the Guides heading or "Relationships & people", **Then** they land on the newest guide in their language, and the menu's order between the two guides is stable from build to build.
2. **Given** sections 3 and 6 and the related guides, **When** a reader follows their links, **Then** they reach the personal CRM page and the first guide in their language, and the unwritten "How to organize your personal contacts" is left out rather than linked.
3. **Given** the production build, **When** the dead link, SEO and sitemap checks run, **Then** they pass, with both guides listed in every locale.

### Edge Cases

- German runs about 30% longer: table cells, headings and checklist items wrap rather than overflow.
- Chinese and Russian: reading time counts their characters and words as the first guide does; dates in the tables and examples follow each language's usual format.
- Both guides share a publication date, so the newest one is not decided by the date alone.
- The draft's optional printable checklist and CSV template are not made: the draft says not to link a download until it exists.
- The draft's illustration markers are dropped, as in the first guide.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The site MUST publish the guide in all eight locales, the body translated, the slug `how-to-remember-birthdays-and-anniversaries` identical in every language, filed under the Relationships & people topic, with no new route, template or component.
- **FR-002**: The guide MUST reproduce the draft's text and structure; wording changes are limited to what verification of section 7 requires, and each is listed in the pull request.
- **FR-003**: No editorial comment from the draft MUST appear in the HTML, the Markdown copy or `/llms.txt`.
- **FR-004**: The guide MUST show a table of contents of its numbered sections, usable on a phone.
- **FR-005**: Tips, sample messages, tables, common mistakes and the checklist MUST use what the first guide's prose already draws, with no new visual language.
- **FR-006**: Every product claim in section 7 MUST be verified against the current Monica code and a running demo instance (date fields, yearless dates, reminders and their timing, recurrence, notification channels, anniversaries, notes, any upcoming view). An unsupported step MUST be rewritten as a stated limitation or a calendar workaround, or removed. Sections 8 and 10 MUST NOT imply Monica handles leap days, other calendars or approximate dates unless verified.
- **FR-007**: Section 7 MUST carry real screenshots from a local Monica instance with demo data, light mode, each with translated alt text and caption, the same images in every locale, and none for an unsupported step.
- **FR-008**: The first mention of a personal CRM in section 3 MUST link to the personal CRM page, and section 6 and the related guides MUST link to the first guide, each in the reader's language. Nothing links to an unpublished guide.
- **FR-009**: The guide MUST end with the same understated product introduction as the first guide, and no other call to action in the body.
- **FR-010**: The guide MUST ship without the draft's illustrations or any placeholder for them.
- **FR-011**: The Resources menu MUST keep leading to the newest guide, with a deterministic order when two guides share a date.
- **FR-012**: The guide MUST have its head from the shared SEO partial, a social card per locale, a sitemap entry with a hand kept `lastmod`, an `/llms.txt` entry and a Markdown copy; no FAQ structured data is added.
- **FR-013**: The FAQ MUST stay in the body as a heading with one subheading per question, as in the first guide.
- **FR-014**: The guide MUST show the owner as author and a real publication date, never an invented byline or date.
- **FR-015**: The change MUST be logged on the `/changes` page.

### Key Entities

- **Guide**: as defined in [003](../003-keep-in-touch-guide/spec.md); this one is the second, under the Relationships & people topic.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: The production build passes with both guides in eight locales and zero new dead links or `#` placeholders.
- **SC-002**: A search of every built file for the draft's comment markers (`VERIFY`, `SCREENSHOT`, `COMPONENT`, `ILLUSTRATION`, `INTERNAL LINK`, `PRODUCT`) finds nothing.
- **SC-003**: Every step of section 7 is reproduced in a current Monica instance by somebody who has not seen it before, with no step failing.
- **SC-004**: From any page, a reader reaches a guide in two actions, and from this guide reaches the first one in one.
- **SC-005**: On a phone at 200% zoom, the table of contents, the four tables and the checklist remain readable and keyboard operable.

## Assumptions

- The draft's front matter is illustrative: its `category` becomes the existing `relationships` topic.
- Screenshots are taken from a local instance with the demo vault, as for the first guide; the essay keeps the draft's fictional names (Maya, Daniel, Alex and Sam, Nina).
- Translations are drafted for the seven other locales and remain the owner's call.
- The title and angle are kept as written; no keyword research is part of this work.
- The author is the owner and the publication date is the merge date, as for the first guide.
- Illustrations, if the owner supplies them later, are a separate change.

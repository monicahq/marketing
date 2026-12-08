# Feature Specification: First guide, "How to keep in touch with friends as an adult"

**Feature Branch**: `2026-12-08-keep-in-touch-guide`

**Created**: 2026-12-08

**Status**: Draft

**Input**: User description: "nouveau guide, sur la base de ces instructions /home/djaiss/Downloads/how-to-keep-in-touch-with-friends.md"

Source: the owner's draft at that path (about 4,200 words, ten numbered sections, an FAQ, a closing
section, and HTML comments carrying editorial and verification instructions). The draft's body is the
owner's copy; its comments are instructions for this work and never reach a reader.

## Clarifications

### Session 2026-12-08

- Q: Does this change create a guides index page? → A: No. Only the guide page; the Resources menu links straight to it, and an index comes once there are several guides.
- Q: Who provides the draft's panda illustrations? → A: The owner, later. The guide ships without them and they are added in a later change.

## User Scenarios & Testing *(mandatory)*

### User Story 1: Read practical advice on keeping friendships alive (Priority: P1)

A reader who searched for how to stay in touch with friends lands on the guide and reads it through:
why it gets harder as an adult, ten practical sections, a monthly checklist and an FAQ, without being
pushed toward a product until the walkthrough and the closing section.

**Why this priority**: the guide exists to answer that search; everything else serves it.

**Independent Test**: open the English guide, read it top to bottom, and check that every section of
the draft is present, in order, with the owner's wording.

**Acceptance Scenarios**:

1. **Given** the guide in any locale, **When** a reader opens it, **Then** they see the title, the introduction, a table of contents, the ten sections, the FAQ and the closing section, all in their language.
2. **Given** a phone, **When** the reader opens the table of contents or scrolls the comparison table of section 6, **Then** both stay readable without shrinking the text.
3. **Given** the built page, its Markdown copy and `/llms.txt`, **When** they are searched for the draft's editorial comments, **Then** none is found.

### User Story 2: Set Monica up to stay in touch, by following section 7 (Priority: P1)

A reader who wants a system follows section 7 in Monica: add a few people, keep a note from a
conversation, set a reminder, and let Keep in touch suggest when to reconnect, with a real screenshot
for each step.

**Why this priority**: it is where the guide meets the product, and the draft forbids publishing it unverified.

**Independent Test**: follow every step of section 7 in a current Monica instance and get the result each screenshot shows.

**Acceptance Scenarios**:

1. **Given** section 7, **When** each step is compared with the current application, **Then** every label, menu and result matches, and no step describes something Monica does not do.
2. **Given** a screenshot, **When** a reader looks at it, **Then** it shows a real Monica screen with demo data, carries alt text describing what it shows, and has a caption explaining the step.

### User Story 3: Find the guide from the rest of the site (Priority: P2)

A reader of the site reaches the guide from the Resources menu in the header, and a search engine
finds it through the sitemap, hreflang and `/llms.txt`.

**Why this priority**: the Resources menu was built to hold guides; this is the first one to put there.

**Independent Test**: from any page in any locale, open Resources and reach the guide in two actions.

**Acceptance Scenarios**:

1. **Given** the Resources menu, **When** the reader selects the Guides heading or "Relationships & people", **Then** they land on the guide in their language, and "Browse all guides" and the other topics stay plain text.
2. **Given** the production build, **When** the dead link, SEO and sitemap checks run, **Then** they pass, with the guide listed in every locale.

### Edge Cases

- German runs about 30% longer: headings, table cells and checklist items wrap rather than overflow.
- Chinese and Russian: reading time counts their characters and words as the blog and handbook do.
- Section 6's internal link to "personal CRM" goes to the existing personal CRM page of the reader's language.
- The related guides the draft names do not exist yet, so they are not linked (no dead link, no `#` placeholder).
- The draft's optional printable PDF is not made: the draft says to omit the download unless it is produced and verified.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The site MUST publish the guide in all eight locales, the body translated, the slug `how-to-keep-in-touch-with-friends` identical in every language, under a guides section whose prefix is translated per locale like the handbook's.
- **FR-002**: The guides section MUST be built so a second guide needs only its content files, not a new route or template. No guides index page is created: "Browse all guides" stays unlinked.
- **FR-003**: The guide MUST reproduce the draft's text and structure; wording changes are limited to what verification of section 7 requires, and each is listed in the pull request.
- **FR-004**: No editorial comment from the draft MUST appear in the HTML, the Markdown copy, the feed or `/llms.txt`.
- **FR-005**: The guide MUST show a table of contents of its numbered sections, usable on a phone.
- **FR-006**: Tips, sample messages, the comparison table, common mistakes and the monthly checklist MUST use existing site components (as blog and handbook prose does), with no new visual language.
- **FR-007**: Every step of section 7 MUST be verified against the current Monica application and the shipped Keep in touch feature, and steps it does not support MUST be rewritten or removed.
- **FR-008**: Section 7 MUST carry real screenshots from a local Monica instance with demo data, light mode, each with translated alt text and caption, the same images in every locale.
- **FR-009**: The guide MUST ship without the draft's two panda illustrations and without any placeholder for them; the owner supplies them later, in a separate change.
- **FR-010**: The guide MUST end with an understated product introduction linking to sign up in the reader's language, and no other call to action in the body.
- **FR-011**: The Resources menu's Guides heading and its "Relationships & people" topic MUST lead to the guide; "Browse all guides" and the four other topics MUST stay unlinked.
- **FR-012**: The guide MUST have its head from the shared SEO partial (canonical, hreflang, Open Graph, an `Article` JSON-LD node, breadcrumb), a social card per locale, a sitemap entry with a hand kept `lastmod`, an `/llms.txt` entry and a Markdown copy.
- **FR-013**: The FAQ MUST stay in the guide's body as a heading with one subheading per question, so it reads as questions and answers on the page, in the Markdown copy and in `/llms.txt`.
- **FR-014**: The guide MUST show the author and publication date the owner gives, never an invented byline or date.
- **FR-015**: The change MUST be logged on the `/changes` page.

### Key Entities

- **Guide**: a long, practical article in every locale; title, slug, description, topic, author, published and updated dates, body.
- **Guide topic**: one of the five topics of the Resources menu; this guide belongs to Relationships & people.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: The production build passes with the guide in eight locales and zero new dead links or `#` placeholders.
- **SC-002**: A search of every built file for the draft's comment markers (`VERIFY`, `SCREENSHOT`, `COMPONENT`, `ILLUSTRATION`) finds nothing.
- **SC-003**: Every step of section 7 is reproduced in a current Monica instance by somebody who has not seen it before, with no step failing.
- **SC-004**: From any page, a reader reaches the guide in two actions (open Resources, choose).
- **SC-005**: On a phone at 200% zoom, the table of contents, the comparison table and the checklist remain readable and keyboard operable.

## Assumptions

- Keep in touch is shipped (PR 8162, announced in the blog on 2026-12-08), so section 7 may describe it rather than fall back to a calendar workaround.
- Screenshots are taken from a local instance with the demo vault, as feature posts are (the `feature-post` skill), so the walkthrough shows its Friends characters; the essay keeps the draft's fictional names.
- Translations are drafted for the seven other locales and remain the owner's call.
- The title and angle are kept as written; no keyword research is part of this work.
- The illustrations, once supplied, are a separate change that also records the new panda use in `.claude/CLAUDE.md`.
- The author is the owner unless they say otherwise; the publication date is the merge date.

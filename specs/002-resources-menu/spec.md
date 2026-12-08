# Feature Specification: Resources menu in the header

**Feature Branch**: `2026-12-08-resources-menu`

**Created**: 2026-12-08

**Status**: Draft

**Input**: User description: "Nouvelle branche. Fais un nouvel item dans le header qui s'appelle Resources, qui va contenir Blog et d'autres entrées. Même si on n'a pas encore tout comme objet, comme par exemple les guides, je veux que tu fasses semblant qu'ils y soient, donc les choses ne sont pas cliquables mais apparaissent quand même pour le moment. Le blog, je crois qu'on a déjà ce qu'il faut pour le faire vivre. Base-toi sur ce design (artifact c2555232-da0b-4d0b-8339-5a8ef24a73b5), using this codebase's own components and conventions."

## Design reference

The design (a canvas, artboard `Main`) shows the site header with a new **Resources** item between Pricing and Docs, open, and a wide panel under the header split in two:

- **Left, wide column: Guides.** A tinted icon tile, the heading "Guides" with an arrow, the line "Practical ways to organize your life, relationships and memories.", a hairline, an uppercase label "Explore our guides", then a two column list of five topics, each with a coloured glyph: Relationships & people, Home & possessions, Personal knowledge, AI & personal memory, Privacy & data ownership. A closing link "Browse all guides".
- **Right column, on a card coloured ground: two cards.**
  - **Blog**: tinted icon tile, heading "Blog" with an arrow, the line "Notes on building Monica and what we learn along the way.", a hairline, the uppercase label "Latest posts", then the three newest posts, each with its title and its date.
  - **Comparisons**: tinted icon tile, heading "Comparisons" with an arrow, the line "Find the right software for your needs." By the owner's decision (2026-12-08), the card also lists the three existing comparison pages, since there is no comparisons index to link the heading to.

## Clarifications

### Session 2026-12-08

- Q: What should the Comparisons card do, given three comparison pages exist but no index? → A: The card heading is not clickable; the card lists the three comparison pages (vs Dex, vs Folk, vs Mesh) as links.

## User Scenarios & Testing *(mandatory)*

### User Story 1: Reach the blog and its latest posts from any page (Priority: P1)

A reader on any page of the site opens Resources in the header and sees the blog, with its three most recent posts. They pick the blog itself or one of the posts and land on it.

**Why this priority**: The blog is the only resource that fully exists today. It currently has its own top level link in the header; moving it under Resources must not make it harder to reach, and surfacing the latest posts makes it easier.

**Independent Test**: On any page in any locale, open Resources, follow the Blog heading to the blog index, then reopen it and follow each of the three posts to its page.

**Acceptance Scenarios**:

1. **Given** a reader on the English homepage, **When** they open Resources, **Then** the panel shows the Blog card with the three newest English posts, newest first, each with its publication date.
2. **Given** a reader on the French pricing page, **When** they open Resources, **Then** the post titles, dates, labels and links are all French, and each link opens the French version of the post.
3. **Given** the Resources panel is open, **When** the reader selects the Blog heading, **Then** they land on the blog index of their language.
4. **Given** a new post is published, **When** the site is next built, **Then** it appears first in the Latest posts list without any change to the menu itself.

---

### User Story 2: See what resources Monica is building toward (Priority: P2)

A reader opening Resources sees Guides, its five topics and Comparisons, laid out as in the design, even though the guides do not exist yet. Those entries are visibly present but cannot be followed.

**Why this priority**: The owner wants the menu to show its intended shape now, so the header does not need to be redrawn when guides arrive. It must not send readers to pages that do not exist.

**Independent Test**: Open Resources and confirm that Guides, its topics, "Browse all guides" and Comparisons are shown, that none of them is a link, and that the dead link check stays clean.

**Acceptance Scenarios**:

1. **Given** the Resources panel is open, **When** the reader looks at the Guides column, **Then** they see the heading, the line under it, the "Explore our guides" label, the five topics with their glyphs and "Browse all guides".
2. **Given** the Resources panel is open, **When** the reader clicks or tabs over any Guides entry, **Then** nothing happens: it is not focusable as a link and does not show a link's hover state.
3. **Given** the production build runs, **When** the dead link check reads the output, **Then** it reports no new dead link and no new `#` placeholder caused by the menu.

---

### User Story 3: Use the menu like the other header menus (Priority: P2)

A reader who already knows the Features and Docs menus finds Resources behaves the same way: it opens on click, tap, keyboard and mouse rest, closes on Escape or a click elsewhere, and works in light and dark mode and on narrow screens.

**Why this priority**: Consistency with the existing header is what makes a new item feel native rather than bolted on.

**Independent Test**: Exercise Resources with mouse, keyboard and touch, in both themes and at phone width, and compare its behaviour to the Docs menu.

**Acceptance Scenarios**:

1. **Given** a keyboard user on any page, **When** they tab to Resources and press Enter, **Then** the panel opens and every followable entry can be reached with Tab; Escape closes it and returns focus to Resources.
2. **Given** a mouse user, **When** they rest the pointer on Resources, **Then** the panel opens with the same motion as the Features and Docs menus.
3. **Given** the reader has chosen dark mode, **When** they open Resources, **Then** every surface, tint and text colour follows dark mode.
4. **Given** a reader without JavaScript, **When** they activate Resources, **Then** the panel still opens and every link still works.

---

### Edge Cases

- A locale with fewer than three posts shows the posts it has rather than empty rows. (Today every locale has every post.)
- A long post title (German runs about 30% longer than English) wraps onto a second line inside the card rather than being cut off or widening the panel.
- On narrow screens the panel's two columns stack, and the menu follows whatever the header already does for Features and Docs at that width.
- A reader on a blog page or a post sees Resources marked as the current section, as the Blog link is marked today.
- An outdated post (`outdated: true`) can still be one of the three newest; it is listed like any other post.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The header MUST show a new item labelled "Resources" (translated in every locale), placed between Pricing and Docs, as in the design.
- **FR-002**: The existing top level "Blog" link MUST be removed from the header, since the blog moves under Resources.
- **FR-003**: Opening Resources MUST show a panel matching the design's layout: a wide Guides column on the left and, on a tinted ground on the right, a Blog card above a Comparisons card.
- **FR-004**: The Blog card's heading MUST link to the blog index of the reader's language.
- **FR-005**: The Blog card MUST list the three most recent posts of the reader's language, newest first, each with its translated title, its publication date formatted for that language, and a link to that post.
- **FR-006**: The Latest posts list MUST be derived from the blog itself at build time, so publishing a post updates it with no edit to the menu.
- **FR-007**: The Guides heading, its description, the "Explore our guides" label, the five topics and "Browse all guides" MUST be displayed, and MUST NOT be links, focusable controls or carry a hover state, until guides exist.
- **FR-008**: The Comparisons card MUST be displayed with its heading and description, neither of which is a link (there is no comparisons index). Below them, in the same way the Blog card lists its posts, the card MUST list the three existing comparison pages (Monica vs Dex, Monica vs Folk, Monica vs Mesh), each a link to that page in the reader's language.
- **FR-009**: Every string in the panel (labels, headings, descriptions, topic names, the menu's accessible name) MUST exist in all eight languages.
- **FR-010**: Resources MUST open and close the same way as the Features and Docs menus: on click, tap, keyboard and pointer rest; closing on Escape and on a click elsewhere; with the same opening motion and none under reduced motion.
- **FR-011**: The panel MUST work without JavaScript, at least to the extent the Docs menu does.
- **FR-012**: The panel MUST follow light and dark mode, using only the site's existing colour tokens, radii and shadows (the panel itself floats, the cards sit on it), with no new colour, gradient or shadow.
- **FR-013**: The topic glyphs and the icon tiles MUST use the product's own glyph set; where the set has no matching glyph, one MUST be drawn on the same grid rather than taken from a third party library.
- **FR-014**: Resources MUST be marked as the current section on the blog index, its later pages and every post.
- **FR-015**: The change MUST be logged on the site's `/changes` page.

### Key Entities

- **Resources menu**: a header menu grouping the site's reading material. Holds three sections: Guides, Blog and Comparisons.
- **Guide topic**: a named theme of future guides (label, glyph, tint). Five today, none yet with a destination.
- **Blog post (existing)**: title, slug, date and language, already published per locale; the menu reads the three newest.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: From any page, a reader reaches the blog index, any of the three newest posts or any of the three comparison pages in two actions (open Resources, choose).
- **SC-002**: In all eight languages, the menu shows no untranslated string and the three latest posts match the three newest entries of that language's blog index.
- **SC-003**: The production build passes with zero new dead links and zero new `#` placeholders.
- **SC-004**: A side by side comparison of the open menu against the design shows the same structure, order of sections and copy (in English), with differences limited to those imposed by the site's own components and tokens.
- **SC-005**: Every followable entry in the panel can be reached and activated with the keyboard alone, and the panel closes on Escape.

## Assumptions

- The menu sits between Pricing and Docs, as drawn; the header's other items (Features, Pricing, Docs, Contact sales, GitHub stars, language, theme, sign in, get started) are unchanged apart from Blog leaving.
- "Contact sales" and the other items appear in the design only as context; the design's "Log in" and "Sign up" labels are not a request to rename the existing buttons.
- The English copy is taken from the design as written. Translations are drafted for the other seven languages and remain the owner's call.
- The topic colours in the design become the site's existing identity tints, so they follow dark mode; exact hex values from the design are not copied.
- The design's tagline at the foot of the artboard ("Private by design. Open source. Self-hostable.") is the page beneath the menu, not part of this feature.
- Guides become links in a later change, once guide pages exist; this feature does not create any guide page, comparisons index or new route.
- The blog's footer link and any other existing path to the blog are left as they are.

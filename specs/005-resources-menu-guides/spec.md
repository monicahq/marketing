# Feature Specification: Resources menu redesigned around the guides

**Feature Branch**: `2026-12-09-resources-menu-guides`

**Created**: 2026-12-09

**Status**: Draft

**Input**: User description: "Nouvelle branche. Implémente ce design (Claude Design project 5adc9f9f, `Resources Header.dc.html`). Il faut remettre Blog à côté de Ressources et ne plus l'avoir dans le menu Ressources, et il faut redesigner le menu Ressources. Je veux que les articles qui apparaissent dans le menu Ressources correspondent aux sections et aux articles des 10 guides qu'on vient de mettre dans le code."

## Design reference

The header reads Features, Pricing, **Resources** (open), **Blog**, Docs, Contact sales. Under it, one panel in two columns:

- **Guides, two thirds wide.** A neutral icon tile (card ground, hairline, soft ink glyph), the heading "Guides" with an arrow, the line "Practical ways to organize your life, relationships and memories.", a hairline, the uppercase label "Explore our guides", a two column grid of topics, each with a soft ink glyph, then at the foot a hairline and "Browse all guides".
- **Comparisons, one third wide, on the card ground with a hairline on its left.** The same neutral tile, heading "Comparisons" with an arrow, the line "Find the right software for your needs.", the label "Compare Monica", one row per comparison with a chevron, then at the foot "See all comparisons".

The design draws the topics only. By the owner's request, the menu also lists every guide under its topic, so the panel shows the guides' sections and articles as they exist in the code.

## User Scenarios & Testing *(mandatory)*

### User Story 1: Reach the blog straight from the header (Priority: P1)

A reader on any page sees Blog as a plain header link beside Resources and lands on the blog index of their language in one click.

**Why this priority**: The blog is the site's most visited resource; burying it in a menu cost a click for no gain.

**Independent Test**: In any locale, click Blog in the header and land on that locale's blog index; open Resources and confirm the blog is no longer in it.

**Acceptance Scenarios**:

1. **Given** a reader on the French homepage, **When** they look at the header, **Then** Blog sits between Resources and Docs and links to the French blog index.
2. **Given** a reader on a blog index page or a post, **When** they look at the header, **Then** Blog is marked as the current section and Resources is not.
3. **Given** the Resources panel is open, **When** the reader reads it, **Then** it holds no blog card and no latest posts.

---

### User Story 2: Find a guide by its topic (Priority: P1)

A reader opens Resources and sees the five guide topics, each with the guides filed under it, and goes straight to the one they want.

**Independent Test**: Open Resources in each locale and check that every guide of that locale appears once, under its own topic, and opens its page.

**Acceptance Scenarios**:

1. **Given** the English panel, **When** the reader reads the guides column, **Then** they see Relationships & people with its four guides, Home & possessions with one, Personal knowledge with two, AI & personal memory with two, and Privacy & data ownership with one.
2. **Given** any locale, **When** the reader selects a guide, **Then** they land on that guide in the same locale.
3. **Given** any locale, **When** the reader selects a topic's name, **Then** they land on that topic's section of the guides index.
4. **Given** the reader selects the Guides heading or "Browse all guides", **Then** they land on the guides index of their language.
5. **Given** a new guide is published under an existing topic, **When** the site is next built, **Then** it appears under that topic with nothing in the menu edited by hand.

---

### User Story 3: Compare Monica with other tools (Priority: P2)

A reader opens Resources and finds the three comparison pages in the right column, as rows with a chevron.

**Independent Test**: Open Resources, follow each comparison row to its page in the reader's locale.

**Acceptance Scenarios**:

1. **Given** the panel is open, **When** the reader reads the right column, **Then** it shows the Comparisons heading, its line, the "Compare Monica" label and one row each for Dex, Folk and Mesh.
2. **Given** there is no comparisons index, **When** the reader reads the column, **Then** neither the heading nor any "See all comparisons" link leads anywhere, and nothing in it is a dead link.

---

### User Story 4: The menu behaves like the other header menus (Priority: P2)

The redesigned panel opens and closes, looks and reads as the Features and Docs menus do, in both themes, on a phone and without JavaScript.

**Independent Test**: Exercise Resources with mouse, keyboard and touch, in light and dark mode, at phone width and with JavaScript off, and compare with the Docs menu.

**Acceptance Scenarios**:

1. **Given** a keyboard user, **When** they open Resources, **Then** every link in it is reachable with Tab and Escape closes it.
2. **Given** a narrow screen, **When** the panel opens, **Then** the comparisons column moves under the guides and the guide lists stay readable in German, the longest locale.
3. **Given** dark mode, **When** the panel opens, **Then** every ground, hairline and text colour follows it.

---

### Edge Cases

- A topic with no guide in a locale still shows its name as plain text with no list under it, and nothing to follow.
- A long guide title (German, French) wraps inside its column rather than widening the panel.
- A guide or the guides index marks Resources as the current section.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The header MUST show Blog as a plain link between Resources and Docs, in every locale.
- **FR-002**: The Resources panel MUST NOT contain the blog or its posts.
- **FR-003**: The guides column MUST list the five topics in the guides index's order, each with its glyph.
- **FR-004**: Under each topic the column MUST list every guide of the page's locale filed under it, newest first, each linking to that guide.
- **FR-005**: A topic's name MUST link to its section of the guides index when it holds a guide, and be plain text otherwise.
- **FR-006**: The Guides heading and "Browse all guides" MUST link to the guides index of the page's locale.
- **FR-007**: The comparisons column MUST list the three comparison pages as rows with a chevron, under the label "Compare Monica".
- **FR-008**: The Comparisons heading MUST NOT be a link, and "See all comparisons" MUST be left out, while no comparisons index exists.
- **FR-009**: The panel MUST follow the design's layout and neutral styling (neutral tiles and glyphs, the comparisons on the card ground), using only the design system's tokens.
- **FR-010**: Every new or changed string MUST exist in all eight locales.
- **FR-011**: The menu MUST keep the other header menus' behaviour: native disclosure, hover to open, Escape and outside click to close, the same opening motion, working without JavaScript.
- **FR-012**: The change MUST be logged on the site's changes page.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: From any page in any locale, the blog index is one click away.
- **SC-002**: All 10 guides appear in the menu in each of the 8 locales, each exactly once, under its own topic.
- **SC-003**: The production build passes with no new dead link, no new `#` placeholder and no missing translation.
- **SC-004**: Every link in the panel is reachable and operable by keyboard alone.
- **SC-005**: At 375px wide in German, no menu text overflows its column.

## Assumptions

- "Articles" in the request means the ten guides; the menu lists all of them, since ten fit in the panel without scrolling on a laptop screen.
- Topic and guide order follow the guides index, so the two never disagree.
- The design's neutral tiles and glyphs replace the current identity colours in this menu only; the Features and Docs menus are unchanged.
- "See all comparisons" returns when a comparisons index page exists; that page is out of scope.
- Guide titles are shown as written in each guide's front matter, not shortened.

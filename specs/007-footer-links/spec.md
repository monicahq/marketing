# Feature Specification: Bring the footer's links up to date

**Feature Branch**: `2026-12-09-footer-links` | **Created**: 2026-12-09 | **Status**: Clarified

**Input**: User description: "le footer n'a pas ete msi à jour depuis quelques temps. que manque t il comme lien la dedans?"

## Audit

The footer has four columns, each one section today:

| Column | Links |
| :--- | :--- |
| Product | Pricing, Personal data management, AI memory, MCP server, What is a personal CRM?, Changelog |
| Developers | Docs, MCP (reference), API (reference) |
| Company | About, Blog, Handbook, Team, Contribute, Support, Contact sales, Privacy, Terms, Website changes |
| Comparisons | Monica vs Dex, Monica vs folk, Monica vs Mesh |

Missing, against every page the site builds and every destination in `links`:

| Missing | Note |
| :--- | :--- |
| All 21 feature pages | none is in the footer |
| API and MCP feature page | linked from no page at all, header included |
| Guides index | the header's Resources menu is the only way to it |
| Self-hosting guide, issue tracker | in the header's docs menu only |
| Sign in | the header's button only |
| Home | the footer's Monica mark is not a link |
| RSS feed, Docker image, Sponsor | left out on purpose (see Assumptions) |

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Find the features from the bottom of a page (Priority: P1)

A reader finishes a guide, a post or the pricing page and wants to see what else Monica does. The footer offers the three feature headings, each leading on to its own pages.

**Why this priority**: the feature pages are the bulk of the site and the ones meant to convert, and none is reachable from the footer; a reader on a phone, with the header's menu behind a button, has the hardest time.

**Independent Test**: from any page in any locale, the footer opens People, Possessions and Knowledge in one click.

**Acceptance Scenarios**:

1. **Given** any page, **When** the reader looks at the footer, **Then** a Features section sits directly above Developers in the same column, with People, Possessions and Knowledge.
2. **Given** a French page, **When** the reader follows one of them, **Then** they land on the French page at its translated slug.
### User Story 2 - Reach the guides (Priority: P2)

A reader who liked a post wants more practical reading and looks for the guides in the footer.

**Why this priority**: the guides are the site's largest new body of content, and the footer is the only site-wide navigation without them.

**Independent Test**: from any page, the footer opens the guides index in the reader's language.

**Acceptance Scenarios**:

1. **Given** any page, **When** the reader looks at Company, **Then** Guides sits between Blog and Handbook.
### User Story 3 - Find the open-source entry points (Priority: P2)

A developer or a self-hoster wants to run Monica, report a bug, or see what the API is for.

**Why this priority**: self-hosting and the issue tracker are what that audience comes for, and the API and MCP page has no link anywhere.

**Independent Test**: the Developers section links to the self-hosting guide, the issue tracker and the API and MCP feature page.

**Acceptance Scenarios**:

1. **Given** the footer, **When** the reader scans Developers, **Then** they find the self-hosting guide, the issue tracker and the API and MCP page beside the documentation and the references.
### User Story 4 - Sign in or go home (Priority: P3)

A returning user at the bottom of a long page wants to sign in, or go back to the homepage, without scrolling up.

**Why this priority**: a convenience; the header serves both today.

**Independent Test**: the footer offers a sign-in link, and its Monica mark opens the homepage.

**Acceptance Scenarios**:

1. **Given** the footer, **When** the reader activates the Monica mark, **Then** they land on the homepage in their language.
2. **Given** the footer, **When** a returning user looks for a way in, **Then** a sign-in link opens the sign-in page.
### Edge Cases

- A page written in fewer languages than the site: its link lands on the default locale and announces the language change, as the existing ones do.
- German runs about 30% longer: labels wrap rather than overflow, and the taller Developers column never causes horizontal scrolling on a phone.
- A destination still marked `#` (such as `docsGuidelines`) is not added.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The footer MUST have a Features section directly above Developers in the same column, linking to People, Possessions and Knowledge in the header's order, and to nothing else.
- **FR-002**: The second level feature pages and the space pages (Templates, Vaults, Sharing, Languages, Privacy) MUST NOT be linked from the footer.
- **FR-003**: Company MUST link to the guides index, between Blog and Handbook.
- **FR-004**: Developers MUST link to the self-hosting guide, the GitHub issue tracker and the API and MCP feature page.
- **FR-005**: The Monica mark in the footer MUST link to the homepage in the reader's language.
- **FR-006**: The footer MUST link to the sign-in page.
- **FR-007**: Every new label MUST exist in all eight languages, in sentence case, never hard coded.
- **FR-008**: Every new link MUST resolve in every locale, so the production build's dead link check passes.
- **FR-009**: Privacy, Terms and Website changes MUST stay in Company; no legal column is added.
- **FR-010**: The change MUST be logged on the website changes page.

### Key Entities

- **Footer column**: one or more sections stacked. Four columns stay; Developers' column gains Features above it.
- **Footer section**: a heading and an ordered list of links, each a translated label and either a localized page or an external URL from `links`.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Every feature page under People, Possessions and Knowledge is at most two clicks from the footer of any page.
- **SC-002**: The production build passes with zero dead links in all eight locales.
- **SC-003**: At phone width, the footer shows no horizontal scrolling and no clipped label in any locale, German included.

## Assumptions

- Labels reuse the header's copy where it exists (the three headings, Guides, the sign-in label); only labels the site lacks are added.
- Guides goes in Company with Blog and Handbook: reading material, not part of the product.
- The RSS feed is discoverable from every page's head, the Docker image is covered by the self-hosting guide, and Sponsor stays on the contribute page.
- Sharing and the Privacy feature page remain reachable from the header's menu only; that is accepted (FR-002).
- Existing labels and marketing copy are not rewritten.

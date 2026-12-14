# Feature Specification: Send sign up buttons to the registration form

**Feature Branch**: `2026-12-14-register-links` | **Created**: 2026-12-14 | **Status**: Draft

**Input**: User description: "je veux que tous les liens qui amenent vers la page waitlist quand on clique sur register, amene plutot sur lapage my.monicahq.com/register" (every link that leads to the waitlist page when a reader clicks to register should lead to `https://my.monicahq.com/register` instead).

**Context**: On 2026-12-11 every button that invites a reader to start using Monica (the header's sign up button, the homepage and feature page calls to action, the pricing plans, the blog and guide "try Monica" panels, the footer) was pointed at the new application's preview page, `https://my.monicahq.com/preview`, which acts as a waitlist. Registration is now open, so those same buttons should take the reader straight to the registration form. This reverses that change and nothing else.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - A reader who wants an account reaches the registration form (Priority: P1)

A reader on any page of the site, in any of the eight languages, clicks a button that invites them to sign up or get started, and lands on the new Monica's registration form, where they can create an account straight away, instead of a waitlist.

**Why this priority**: it is the whole request. Every reader the site convinces currently stops at a waitlist instead of becoming a user.

**Independent Test**: on the built site, click the header's sign up button, the homepage's main call to action, a pricing plan's button and the footer's sign up link in two locales; each opens `https://my.monicahq.com/register`.

**Acceptance Scenarios**:

1. **Given** any page in any locale, **When** the reader clicks the header's sign up button, **Then** they arrive at `https://my.monicahq.com/register`.
2. **Given** the homepage, a feature page, the pricing page, a blog post, a guide or a free tool page, **When** the reader clicks its sign up or get started call to action, **Then** they arrive at `https://my.monicahq.com/register`.
3. **Given** the complete built site, **When** it is searched for the preview page's address, **Then** no link to it remains.

### User Story 2 - The change is recorded (Priority: P2)

A reader of the site's change log sees that the sign up buttons now lead to the registration form again.

**Why this priority**: every change a reader could notice is logged, but the log does not affect where the buttons go.

**Independent Test**: the `/changes` page lists one new entry, dated in UTC, saying the sign up buttons now open the registration form.

**Acceptance Scenarios**:

1. **Given** the change is built, **When** a reader opens the changes page, **Then** the newest entry says the sign up buttons lead to the registration form, applying to every page.

### Edge Cases

- The sign in buttons (new Monica and Monica classic) are not sign up buttons and keep their current destinations.
- Links that open documentation, the self-hosting guide, the changelog or the status page are untouched.
- The comparison pages state, as a fact observed at the time they were written, that "the public signup led to a waitlist when checked". That sentence becomes inaccurate once registration is open, so it is removed (FR-005).
- A reader without JavaScript follows the same link: the destination is in the page's markup, not added by a script.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Every link on the site that today leads to the preview (waitlist) page MUST lead to `https://my.monicahq.com/register` instead, in all eight locales.
- **FR-002**: No page of the built site MUST link to `https://my.monicahq.com/preview` after the change.
- **FR-003**: Sign in links, documentation links and every other outbound link MUST keep their current destination.
- **FR-004**: The visible wording of the buttons MUST stay as it is: only their destination changes.
- **FR-005**: The three comparison rows that say the public signup led to a waitlist MUST lose that sentence, in all eight languages; the rest of each row (the self-hosting and managed hosting prices) stays word for word.
- **FR-006**: The site's change log MUST gain one entry, timestamped in UTC, describing the new destination, applying to all pages.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% of sign up and get started buttons, across every page and all eight languages, open the registration form in one click.
- **SC-002**: Zero links to the preview page remain in the published site.
- **SC-003**: Zero changes to any other outbound link's destination, and zero changes to button wording.
- **SC-004**: The production build passes its dead link and SEO checks with no new warning.

## Assumptions

- "The waitlist page" means `https://my.monicahq.com/preview`, the destination introduced on 2026-12-11 for every sign up button; there is no other waitlist link on the site.
- `https://my.monicahq.com/register` is live and open to anyone, so sending readers there is safe.
- The same registration address serves every language; there is no per-locale registration form to link to.
- The Monica classic application (`app.monicahq.com`) is not part of this change.
- The sitemap's `lastmod` dates do not move: a button's destination is not a change to a page's copy.

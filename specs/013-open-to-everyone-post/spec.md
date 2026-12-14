# Feature Specification: Blog post, Monica is now open to everyone

**Feature Branch**: `2026-12-14-register-links` | **Created**: 2026-12-14 | **Status**: Draft

**Input**: User description: "nouveau blog post avec ce texte" followed by the English text of an announcement titled "Monica is now open to everyone!", signed by Alexis and Regis, ending on a "Create your account" link.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - A reader finds and reads the announcement (Priority: P1)

A reader opens the blog, in any of the eight languages, sees the announcement at the top of the list, opens it and reads the founders' message that Monica no longer needs a waiting list or an invitation, in their own language.

**Why this priority**: this is the whole request. The post is how the site tells readers, existing users and search engines that registration is open.

**Independent Test**: open the blog index in each locale, check the post is first, open it and read it through; the text matches the owner's English text, translated faithfully for the other seven.

**Acceptance Scenarios**:

1. **Given** the blog index in any locale, **When** the reader looks at the newest posts, **Then** "Monica is now open to everyone" is listed first, with its date, author and summary.
2. **Given** the post's page in any locale, **When** the reader reads it, **Then** every paragraph of the supplied text appears, in order, in that locale's language, signed "Alexis and Regis".
3. **Given** the post page, **When** the reader clicks "Create your account", **Then** they land on a page where they can create an account.
4. **Given** the post page in any locale, **When** it is shared on social media, **Then** it shows a card with the post's title and summary.

---

### User Story 2 - The announcement reaches subscribers and crawlers (Priority: P2)

A reader subscribed to the blog's feed receives the post, and search engines find it in the sitemap and in the list of pages for language models, like every other post.

**Why this priority**: it extends the reach of the announcement, but the post works without it.

**Independent Test**: in the built site, find the post in each locale's feed, in the sitemap with a date, and in the site's listing for language models, and check its Markdown copy exists.

**Acceptance Scenarios**:

1. **Given** each locale's blog feed, **When** it is read, **Then** the post is its newest entry with its full text.
2. **Given** the sitemap and the listing for language models, **When** they are read, **Then** the post is present for every locale.

---

### User Story 3 - The change is recorded (Priority: P3)

A reader of the site's change log sees that the announcement was published, with its time.

**Why this priority**: every change a reader could notice is logged, but the log does not affect the post.

**Independent Test**: open the changes page and find the entry.

**Acceptance Scenarios**:

1. **Given** the changes page, **When** it is read, **Then** an entry names the new post, dated in UTC.

### Edge Cases

- A translation missing in one language leaves a dead link in the sitemap for that locale, so the build MUST fail rather than ship it.
- Names in the post (Monica, Alexis, Regis) stay in Latin script in Chinese and Russian, and Monica is never declined in Russian.
- Long German or French titles and summaries must not break the blog index cards or the social card.
- The title carries an exclamation mark in the supplied text, which the site's voice rules otherwise forbid.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The site MUST publish one new blog post, titled "Monica is now open to everyone", dated 2026-12-14, in every language the site ships in, with the same address and date in all of them.
- **FR-002**: The post body MUST contain the owner's supplied text, unchanged in meaning and order, including the sign-off "Alexis and Regis". The other seven languages MUST be faithful translations that follow each language's rules of address and typography.
- **FR-003**: The post MUST have a title, a short summary for the index and for search results, and a byline naming its author.
- **FR-004**: The post MUST appear first in each language's blog index and in that language's feed.
- **FR-005**: The post MUST have a social card in every language, drawn like those of the other posts.
- **FR-006**: The post MUST be present in the sitemap, in the listing for language models and as a Markdown copy, in every language.
- **FR-007**: The "Create your account" link MUST be present in every language and lead to a page where an account can be created.
- **FR-008**: The post MUST NOT be flagged as outdated or as a feature post, since it announces news rather than one feature.
- **FR-009**: The site's change log MUST record the post, with its time in UTC.
- **FR-010**: The post MUST meet the site's accessibility rules, including descriptive link text.

### Key Entities

- **Blog post**: a dated article with a title, summary, author, body and social card, existing once per language with the same address and date.
- **Change log entry**: a dated line on the changes page describing what readers can now notice.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In all 8 languages, the post is the first item on the blog index.
- **SC-002**: 100% of the supplied paragraphs appear in the post in every language.
- **SC-003**: A reader goes from the blog index to the account creation page in two clicks or fewer.
- **SC-004**: The site builds with no missing translation and no dead link, and the post's address appears in 8 of 8 sitemap, feed and language model listing entries.
- **SC-005**: Sharing the post's address in any language shows a card with that language's title.

## Assumptions

- The owner's text is final English copy and is not rewritten; translating it into the seven other languages is part of the work.
- The post is by Regis Freyd, the byline the other announcement posts use, and signed by both founders in the body.
- The address is `open-to-everyone`, derived from the title, following the blog's rule that the address is the same in every language.
- The title keeps its exclamation mark as supplied, because marketing copy is the owner's call. This departs from the site's usual no-exclamation-mark rule, and the owner may want to drop it.
- The supplied link points to the English homepage, `https://www.monicahq.com/en/`. It is kept as supplied, pointing to each language's homepage in the translations, since the site's own sign up buttons already lead on to registration. The owner may prefer a direct link to the registration form.
- The post uses no screenshot, as it is news and not a feature post.
- Related work already in progress (sending sign up buttons to the registration form) is a separate change and out of scope.

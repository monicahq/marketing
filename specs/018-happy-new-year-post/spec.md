# Feature Specification: Blog post, Happy New Year from the Monica team

**Feature Branch**: `2026-12-30-happy-new-year` | **Created**: 2026-12-30 | **Status**: Draft

**Input**: User description: "Écris un blog post pour ça", followed by the English text of a New Year message from the Monica team, signed by Alexis and Régis: thanks to the community, a new version of Monica started last August, a slower two weeks over the holidays, back at full speed in January, and wishes for 2027.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - A reader finds and reads the New Year message (Priority: P1)

A reader opens the blog, in any of the eight languages, sees the message at the top of the list, opens it and reads the team's thanks and wishes in their own language.

**Why this priority**: this is the whole request. The post is how the team greets the community and says when development picks up again.

**Independent Test**: open the blog index in each locale, check the post is first, open it and read it through; the text matches the owner's English text, translated faithfully for the other seven.

**Acceptance Scenarios**:

1. **Given** the blog index in any locale, **When** the reader looks at the newest posts, **Then** "Happy New Year from the Monica team" is listed first, with its date, author and summary.
2. **Given** the post's page in any locale, **When** the reader reads it, **Then** every paragraph of the supplied text appears, in order, in that locale's language, signed "Alexis and Régis".
3. **Given** the post page in any locale, **When** it is shared on social media, **Then** it shows a card with the post's title and summary.

---

### User Story 2 - The message reaches subscribers and crawlers (Priority: P2)

A reader subscribed to the blog's feed receives the post, and search engines find it in the sitemap and in the list of pages for language models, like every other post.

**Why this priority**: it extends the reach of the message, but the post works without it.

**Independent Test**: in the built site, find the post in each locale's feed, in the sitemap with a date, and in the site's listing for language models, and check its Markdown copy exists.

**Acceptance Scenarios**:

1. **Given** each locale's blog feed, **When** it is read, **Then** the post is its newest entry with its full text.
2. **Given** the sitemap and the listing for language models, **When** they are read, **Then** the post is present for every locale.

---

### User Story 3 - The change is recorded (Priority: P3)

A reader of the site's change log sees that the message was published, with its time.

**Why this priority**: every change a reader could notice is logged, but the log does not affect the post.

**Independent Test**: open the changes page and find the entry.

**Acceptance Scenarios**:

1. **Given** the changes page, **When** it is read, **Then** an entry names the new post, dated in UTC.

### Edge Cases

- A translation missing in one language leaves a dead link in the sitemap for that locale, so the build MUST fail rather than ship it.
- The supplied text opens with the title as an exclamation ("Happy New Year from the Monica team!"). The site's voice rules forbid exclamation marks, so the title drops it.
- The text says "2026" and "2027" and "last August": the post is dated 2026-12-30, so "last August" stays correct and the years stay as supplied.
- Names (Monica, Alexis, Régis) stay in Latin script in Chinese and Russian, and Monica is never declined in Russian.
- Long German or French titles and summaries must not break the blog index cards or the social card.
- The text is personal and warm, with no product claim, link or call to action. Translations keep that tone and the forms of address each language uses for the team's readers.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The site MUST publish one new blog post, titled "Happy New Year from the Monica team", dated 2026-12-30, in every language the site ships in, with the same address and date in all of them.
- **FR-002**: The post body MUST contain the owner's supplied text, unchanged in meaning and order, including the sign-off "Alexis and Régis". The other seven languages MUST be faithful translations that follow each language's rules of address and typography.
- **FR-003**: The post MUST have a title, a short summary for the index and for search results, and a byline naming its author.
- **FR-004**: The post MUST appear first in each language's blog index and in that language's feed.
- **FR-005**: The post MUST have a social card in every language, drawn like those of the other posts.
- **FR-006**: The post MUST be present in the sitemap, in the listing for language models and as a Markdown copy, in every language.
- **FR-007**: The post MUST NOT be flagged as outdated or as a feature post, since it is a message from the team and not a feature.
- **FR-008**: The post MUST NOT contain an exclamation mark, an emoji or a dash used as punctuation, in any language.
- **FR-009**: The site's change log MUST record the post, with its time in UTC.

### Key Entities

- **Blog post**: a dated article with a title, summary, author, body and social card, existing once per language with the same address and date.
- **Change log entry**: a dated line on the changes page describing what readers can now notice.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In all 8 languages, the post is the first item on the blog index.
- **SC-002**: 100% of the supplied paragraphs appear in the post in every language.
- **SC-003**: The site builds with no missing translation and no dead link, and the post's address appears in 8 of 8 sitemap, feed and language model listing entries.
- **SC-004**: Sharing the post's address in any language shows a card with that language's title.

## Assumptions

- The owner's text is final English copy and is not rewritten; translating it into the seven other languages is part of the work.
- The post is by Regis Freyd, the byline the other announcement posts use, and signed by both founders in the body.
- The address is `happy-new-year`, derived from the title, following the blog's rule that the address is the same in every language.
- The date is 2026-12-30, the day the message is published, and orders the post first everywhere.
- The sign-off is written "Alexis and Régis", the order and spelling the owner supplied and the site's language files use. Earlier announcements wrote "Regis" without the accent; this post follows the owner's text.
- The post uses no screenshot and no link, as it is a message and not a feature post.

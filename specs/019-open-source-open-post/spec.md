# Feature Specification: Blog post, Open source should be more open in the age of AI

**Feature Branch**: `2027-01-01-open-source-more-open` | **Created**: 2027-01-01 | **Status**: Draft

**Input**: User description: "Speckit specify this new article", followed by the English text of an opinion piece titled "Open Source #hould be more open in the age of AI" (the "#" is a typo for "s"). The author argues that projects which close or restrict external pull requests because of AI-generated code (tldraw, Ladybird, Ghostty, OpenAI's Codex, Godot, curl) go against the philosophy of open source, explains why the Monica team welcomes the flood of contributions instead, and says what Monica will do in January: explain the project's philosophy and rules, publish a roadmap with specification-like issues, and build tools that let the community contribute without lowering quality.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - A reader finds and reads the article (Priority: P1)

A reader opens the blog, in any of the eight languages, sees the article at the top of the list, opens it and reads the Monica team's position on open source in the age of AI in their own language.

**Why this priority**: this is the whole request. The post is how the team states its position and tells contributors what to expect from Monica in January.

**Independent Test**: open the blog index in each locale, check the post is first, open it and read it through; the text matches the owner's English text, translated faithfully for the other seven.

**Acceptance Scenarios**:

1. **Given** the blog index in any locale, **When** the reader looks at the newest posts, **Then** "Open source should be more open in the age of AI" is listed first, with its date, author and summary.
2. **Given** the post's page in any locale, **When** the reader reads it, **Then** every paragraph and every list item of the supplied text appears, in order, in that locale's language.
3. **Given** the post's page in any locale, **When** the reader looks at the list of six projects, **Then** each project name (tldraw, Ladybird, Ghostty, OpenAI's Codex, Godot, curl) leads to the page the owner supplied for it, and the description beside it is translated.
4. **Given** the post's page in any locale, **When** the reader follows the link on "our own repository", **Then** they reach the Monica pull requests page the owner supplied; **When** they follow the link on "Monica", **Then** they reach the site's home page in their language.
5. **Given** the post page in any locale, **When** it is shared on social media, **Then** it shows a card with the post's title and summary.

---

### User Story 2 - The article reaches subscribers and crawlers (Priority: P2)

A reader subscribed to the blog's feed receives the post, and search engines find it in the sitemap and in the list of pages for language models, like every other post.

**Why this priority**: it extends the reach of the article, but the post works without it.

**Independent Test**: in the built site, find the post in each locale's feed, in the sitemap with a date, and in the site's listing for language models, and check its Markdown copy exists.

**Acceptance Scenarios**:

1. **Given** each locale's blog feed, **When** it is read, **Then** the post is its newest entry with its full text and absolute links.
2. **Given** the sitemap and the listing for language models, **When** they are read, **Then** the post is present for every locale.

---

### User Story 3 - The change is recorded (Priority: P3)

A reader of the site's change log sees that the article was published, with its time.

**Why this priority**: every change a reader could notice is logged, but the log does not affect the post.

**Independent Test**: open the changes page and find the entry.

**Acceptance Scenarios**:

1. **Given** the changes page, **When** it is read, **Then** an entry names the new post, dated in UTC.

### Edge Cases

- The supplied title contains a typo ("#hould"). The published title is "Open source should be more open in the age of AI", in sentence case like the other titles ("Open source" is not capitalised as a proper noun).
- The supplied text quotes each project name to mark a link. The quotation marks are not part of the published text: the name is the link text.
- The text says "Alexis and me". It is written in the first person by Regis, so the byline is Regis Freyd and the other languages keep the first person singular for the author and "we" for the team.
- The text ends with no sign-off. The post adds none.
- The supplied text contains no exclamation mark, emoji or dash used as punctuation; translations MUST NOT introduce any. Hyphens inside compound words ("AI-generated", "low-quality") are not punctuation and are kept where the language uses compounds.
- The post is dated 2027-01-01 and speaks of 2026 in the past ("in 2026", "in June 2026", "in January 2026") and of "January" as the coming month. The years stay as supplied.
- The six project links and the Monica repository link are third-party pages. The site's link check lists external hosts without fetching them, so an unreachable page cannot fail the build.
- The supplied link on "Monica" is the site's own domain. Like the other posts, the post links to the home page of its own language instead, so a reader stays in their language and the offline link check resolves it.
- Project names (tldraw, Ladybird, Ghostty, Codex, Godot, curl, Monica) stay in Latin script in Chinese and Russian, and are never declined in Russian. "tldraw" and "curl" keep their lower case, including at the start of a list item.
- "Software factory", "vouch system" and "bug bounty" are terms of the trade: translations use the form the language's developer community uses, and keep the English term in parentheses on first use only where the local term is not established.
- Long German or French titles and summaries must not break the blog index cards or the social card.
- The post carries no screenshot, so there is no alternative text to translate.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The site MUST publish one new blog post, titled "Open source should be more open in the age of AI", dated 2027-01-01, in every language the site ships in, with the same address and date in all of them.
- **FR-002**: The post body MUST contain the owner's supplied text, unchanged in meaning and order, including the six-item list of projects. The other seven languages MUST be faithful translations that follow each language's rules of address and typography.
- **FR-003**: Every project in the list and "our own repository" MUST link to the address the owner supplied, and "Monica" MUST link to the site's home page, in every language.
- **FR-004**: The post MUST have a title, a short summary for the index and for search results, and a byline naming its author.
- **FR-005**: The post MUST appear first in each language's blog index and in that language's feed.
- **FR-006**: The post MUST have a social card in every language, drawn like those of the other posts.
- **FR-007**: The post MUST be present in the sitemap, in the listing for language models and as a Markdown copy, in every language.
- **FR-008**: The post MUST NOT be flagged as outdated or as a feature post, since it is an opinion piece and not a feature.
- **FR-009**: The post MUST NOT contain an exclamation mark, an emoji or a dash used as punctuation, in any language.
- **FR-010**: The site's change log MUST record the post, with its time in UTC.

### Key Entities

- **Blog post**: a dated article with a title, summary, author, body and social card, existing once per language with the same address and date.
- **Referenced project**: one of six open source projects named in the list, each with a name, a one-sentence description of its contribution policy and a link to the source of that policy.
- **Change log entry**: a dated line on the changes page describing what readers can now notice.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In all 8 languages, the post is the first item on the blog index.
- **SC-002**: 100% of the supplied paragraphs and list items appear in the post in every language.
- **SC-003**: 8 of 8 languages carry all 8 links: the six projects and the Monica repository at the supplied addresses, and "Monica" at the home page of that language.
- **SC-004**: The site builds with no missing translation and no dead internal link, and the post's address appears in 8 of 8 sitemap, feed and language model listing entries.
- **SC-005**: Sharing the post's address in any language shows a card with that language's title.

## Assumptions

- The owner's text is final English copy and is not rewritten beyond fixing the title's typo; translating it into the seven other languages is part of the work.
- The post is by Regis Freyd, the byline the other posts use, since the text speaks as "I" and of "Alexis and me".
- The address is `open-source-should-be-more-open`, derived from the title, following the blog's rule that the address is the same in every language.
- The date is 2027-01-01, the day the article is handed over for publication, and orders the post first everywhere. The owner can change it before publishing.
- The summary is written from the text, in the site's voice, without exclamation mark or dash.
- The post uses no screenshot, as it is an opinion piece and not a feature post.
- The post makes no promise about dates: "January" is the owner's wording and is kept as supplied.

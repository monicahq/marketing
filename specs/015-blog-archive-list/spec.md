# Feature Specification: Blog archive list

**Feature Branch**: `2026-12-17-blog-archive-list`

**Created**: 2026-12-17

**Status**: Draft
**Input**: The blog index shows ten whole posts per page behind a numbered pagination. Replace it with one page listing every post by title, newest first, grouped by month for the last six months and then one "Older posts" group. Each row shows the short date, the full title and, on the right, the reading time. The reference image is a direction, not a drawing to copy: the table must follow the design language.

## Why a list, for search and for readers

A single page that links to every post gives a crawler every post one click from the blog index, where today the oldest posts sit several paginated pages deep. The page also gets much lighter, since it carries titles rather than ten full bodies. Readers see everything Monica has written at a glance and open only what interests them. The older paginated URLs stop being a second, thinner way to reach the same posts.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See every post at a glance (Priority: P1)

A reader opens the blog and sees the complete list of posts, newest first, with no "next page" to click.

**Why this priority**: it is the whole feature.

**Independent Test**: open `/en/blog/` and count the rows against the number of posts in the collection. They match, with no pagination control on the page.

**Acceptance Scenarios**:

1. **Given** the blog has N posts in a language, **When** a reader opens that language's blog index, **Then** N rows appear, newest first, and no post is missing.
2. **Given** two posts in the same month, **When** the list is drawn, **Then** the later one is above the earlier one.
3. **Given** a row, **When** the reader clicks or presses Enter on its title, **Then** the post opens.

---

### User Story 2 - Orient by month (Priority: P1)

A reader scans the list by time: recent months are named, everything older is one group.

**Why this priority**: the grouping is what makes a long list scannable, and the user asked for it explicitly.

**Independent Test**: build the page and read the group headings in order.
**Acceptance Scenarios**:

1. **Given** posts published in the last six months, **When** the list is drawn, **Then** each month with at least one post has its own heading naming the month and year ("December 2026"), most recent first.
2. **Given** a month with no post inside that window, **When** the list is drawn, **Then** it has no heading.
3. **Given** posts older than the window, **When** the list is drawn, **Then** they are all under one heading, "Older posts", after the monthly groups, still newest first.
4. **Given** no post older than the window, **When** the list is drawn, **Then** no "Older posts" heading appears.

---

### User Story 3 - Read the row (Priority: P2)

Each row tells the reader what and when and how long, in the reader's own language.

**Why this priority**: it is the list's content, though bare titles would still work.

**Independent Test**: open the same post's row in two languages and compare.
**Acceptance Scenarios**:

1. **Given** a row, **When** it is drawn, **Then** it shows the short date (month and day, in the page's language, plus the year for a post under "Older posts") at the left, the full title (never cut with an ellipsis) after it, and the reading time pushed to the right edge.
2. **Given** a narrow phone screen, **When** a long title is drawn, **Then** the title wraps onto several lines and the reading time stays readable, with nothing scrolling sideways.
3. **Given** the German, Russian and Chinese pages, **When** the list is drawn, **Then** dates, month names and reading times are in that language and nothing overflows.

---

### User Story 4 - Old pagination links keep working (Priority: P2)

A reader or crawler who arrives on `/en/blog/page/2/` from a bookmark, a search result or an old link lands on the archive.

**Why this priority**: it protects links and rankings already in the wild.

**Independent Test**: request page 2 of any language's old pagination and follow it.
**Acceptance Scenarios**:

1. **Given** an old numbered blog page URL in any language, **When** it is requested, **Then** the reader ends up on that language's blog index with a permanent redirect.
2. **Given** the sitemap, **When** it is read, **Then** it lists no numbered blog page.

### Edge Cases

- A post's title is very long (some run past 90 characters): it wraps, the date and reading time keep their columns.
- A post exists in English but is missing in another language: the build fails, as it does today.
- All posts inside the window, or none: "Older posts" is absent, or the only group.
- A reader without JavaScript or with a screen reader: the list is plain links in document order, and each month heading is a real heading.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Each language's blog index MUST list every post of that language on a single page, newest first, with no pagination.
- **FR-002**: The list MUST be grouped under one heading per calendar month, for the six most recent months counted back from the build month and including it. Months without a post MUST NOT get a heading.
- **FR-003**: Every post older than that window MUST sit under one "Older posts" heading placed after the monthly groups, and that heading MUST be absent when there is no such post.
- **FR-004**: A row MUST show the short date (with the year next to it for every post under "Older posts"), the complete title as a link to the post, and the reading time at the far right.
- **FR-005**: Month headings, short dates, the "Older posts" label and the reading time wording MUST be localised in all eight languages, with plural free phrasing where the language needs it.
- **FR-006**: The page MUST keep its heading, introduction, RSS feed link and breadcrumb, and MUST NOT show post excerpts, images, bylines or feature badges in the list.
- **FR-007**: The list MUST follow the design language (tokens, radii, no gradients, no hover movement, no shadow on hover, sentence case, no emoji) and MUST NOT be a copy of the reference image's table styling. Hover MAY change a row's background or text colour only.
- **FR-008**: Every row MUST be reachable and operable by keyboard with a visible focus, and month headings MUST be headings so a screen reader can jump between them.
- **FR-009**: Numbered blog pages (`/<locale>/blog/page/N/`) MUST no longer be built, MUST redirect permanently to that language's blog index, and MUST NOT appear in the sitemap, the hreflang clusters or `/llms.txt`.
- **FR-010**: The blog index's canonical, hreflang cluster, social card and structured data MUST keep working, and its structured data SHOULD list every post.
- **FR-011**: The Markdown copy of the index MUST list every post with its link.
- **FR-012**: A production build MUST still pass the dead link and SEO checks, and the change MUST be recorded in the change log.

### Key Entities

- **Post row**: one post as the list shows it: publication date, title, link, reading time.
- **Month group**: a heading and the rows of one calendar month inside the window, or the single "Older posts" group after it.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Every post of a language is reachable from that language's blog index in one click, where today the oldest sit several pages deep.
- **SC-002**: On a phone, every post of the last six months is reachable within three screens of scrolling.
- **SC-003**: In all eight languages, the list has exactly as many rows as the language has posts, checked on every build.
- **SC-004**: Every previously published numbered blog URL answers with a permanent redirect to the blog index, with zero dead links reported by the build.
- **SC-005**: The blog index is lighter than today's first page, since it carries no post bodies.

## Assumptions

- "Last six months" means the build month and the five before it. The site is static, so the window moves at the next deploy after a month turns, which is acceptable for a blog published several times a month.
- The short date shows the month and day only, because the month heading already gives the year. Posts under "Older posts" show the year too, since no heading gives it.
- Titles come from each language's own post file, as today. Reading time reuses the existing calculation.
- The RSS feed, post pages, the previous and next links on a post and the posts' own URLs do not change.
- The full cards (screenshot, excerpt, byline, feature badge) are retired from the index by the owner's request. Nothing replaces them.

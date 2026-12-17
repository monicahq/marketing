# Feature Specification: Blog post, our CI hit Docker Hub's pull limit

**Feature Branch**: `2026-12-17-docker-hub-mirror-post` | **Created**: 2026-12-17 | **Status**: Draft

**Input**: User description: "ecris un blog post sur ca: https://github.com/monicahq/monica/pull/8305", for a technical audience, with code that reads well. Context: a few days ago the project found it was being rate limited by Docker Hub, which had never happened before; it investigated and made the changes in that pull request.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - A developer reads how we fixed the failing CI (Priority: P1)

A developer, in any of the eight languages, opens the post from the blog index and learns why Monica's test jobs started failing before a single test ran, how the cause was found, what changed in the workflows, and what the change costs.

**Why this priority**: this is the request. The post is the story of pull request #8305, told for people who run CI themselves.

**Independent Test**: open the post in each locale and check it covers the symptom, the cause, the three changes and the trade off, with every claim matching the pull request.

**Acceptance Scenarios**:

1. **Given** the blog index in any locale, **When** the reader looks at the newest posts, **Then** the post is listed first with its date, title and reading time.
2. **Given** the post, **When** it is read, **Then** it explains the symptom (`429 Too Many Requests` on pulling the Meilisearch image), the cause (anonymous pulls are limited per address and hosted runners share addresses), and why it appeared recently.
3. **Given** the post, **When** it is read, **Then** it shows each change as code: the Meilisearch and MariaDB images pulled through `mirror.gcr.io`, and the licence check run as `pipx run reuse==6.3.0 lint` instead of a Docker based action.
4. **Given** the post, **When** it is read, **Then** it states the trade off: the mirror is a third party cache with no fallback, so a tag it does not serve fails the job.
5. **Given** the post, **When** the reader wants the source, **Then** it links to pull request #8305.

---

### User Story 2 - The code is easy to read and copy (Priority: P2)

A reader on a desktop or a phone reads the workflow snippets without the page widening, sees what changed, and can copy a line into their own workflow.

**Why this priority**: the owner asked explicitly for code that looks good; the post still works with plain blocks.

**Independent Test**: open the post on a phone and on a desktop, in light and dark mode, and read every block.

**Acceptance Scenarios**:

1. **Given** a code block, **When** it is wider than the column, **Then** it scrolls inside itself and the page does not widen.
2. **Given** a before and after change, **When** it is read, **Then** the old and new lines are distinguishable without relying on colour alone (a `-` or `+` marker).
3. **Given** any code block, **When** read in light or dark mode, **Then** its text meets AA contrast.
4. **Given** a block in a named language (YAML, shell, diff), **When** it is read, **Then** its syntax is highlighted, and the page still reads whole without JavaScript.

---

### User Story 3 - The post reaches feeds, crawlers and the change log (Priority: P3)

Like every post: it is in each locale's feed, the sitemap, `/llms.txt` and its Markdown copy, has a social card per locale, and the changes page records it.

**Independent Test**: check the built feed, sitemap, `/llms.txt`, Markdown copies, cards and changes page.

### Edge Cases

- Code, image names, tags, commands and the HTTP status stay identical in every language; only prose and code comments the post adds are translated.
- A long German title must still fit the social card and the index row.
- The post must not imply the hosted product or self hosted installs were affected: only the project's CI was.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The site MUST publish one new blog post about pull request #8305, dated 2026-12-18 (see research R5), in all eight languages, with the same address and date in each.
- **FR-002**: The post MUST cover, in order: the symptom, the investigation and cause, the changes, and the trade off.
- **FR-003**: Every technical claim MUST match the merged pull request; facts about Docker Hub's limits not in the pull request MUST be checked against Docker's documentation, or left out.
- **FR-004**: The post MUST show the changed workflow lines as fenced code blocks, one per change, with the language named.
- **FR-005**: Code blocks MUST be syntax highlighted at build time, with no script added to the page, in colours taken from the design tokens that meet AA contrast in light and dark mode; this applies to every post's code blocks, not only this one.
- **FR-006**: The post MUST link to pull request #8305.
- **FR-007**: The post MUST be an ordinary post, not a feature post and not outdated.
- **FR-008**: The post MUST appear first in each locale's index and feed, and in the sitemap, `/llms.txt` and as Markdown.
- **FR-009**: The post MUST have a social card in every locale.
- **FR-010**: The change log MUST record the post with its time in UTC.

### Key Entities

- **Blog post**: dated article with title, summary, author, body and social card, once per language.
- **Code block**: a fenced snippet in the body, identical in every language except added comments.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In 8 of 8 languages the post is first on the blog index.
- **SC-002**: 100% of the pull request's changes (3) appear in the post as code.
- **SC-003**: On a 375px wide screen, no code block widens the page.
- **SC-004**: The production build passes with no missing translation and no dead link.
- **SC-005**: A developer can reproduce the fix in their own workflow from the post alone, without opening the pull request.

## Assumptions

- Audience is developers; technical vocabulary (runner, service container, registry, rate limit) is used without explanation.
- The address is `docker-hub-rate-limit`.
- The byline is Alexis Saettler, who wrote the pull request (owner's decision, 2026-12-17); the author photo already exists.
- The owner approved one new Composer dependency for build time highlighting (2026-12-17); the prose.css comment that rules highlighting out is updated with it.
- No screenshot is needed; an excerpt of the failing job's log may be shown as a code block if it can be quoted faithfully.
- Why it appeared "recently" is told as the owner described it (it never happened before, then started); no date of a Docker policy change is asserted without a source.

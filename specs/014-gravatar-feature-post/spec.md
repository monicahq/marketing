# Feature Specification: Feature post, contacts without a photo can show their Gravatar

**Feature Branch**: `2026-12-17-feature-post-gravatar` | **Created**: 2026-12-17 | **Status**: Draft

**Input**: User description: "on a recemment livré https://github.com/monicahq/monica/pull/8308 fais en un blog post sur cette feature." The pull request is "feat(contacts): show a contact's Gravatar when they have no photo", merged on 2026-12-17.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - A reader learns the feature and how to turn it on (Priority: P1)

A Monica user opens the blog, in any of the eight languages, sees the new feature post at the top, and learns that a contact without a photo can now show the picture they chose on gravatar.com, that the setting is off until they turn it on, and exactly where to turn it on.

**Why this priority**: this is the whole request. The post is how readers find out the feature exists and how to reach it.

**Independent Test**: open the blog index in each locale, check the post is first and carries the "New feature" badge, open it and follow its steps in the application from the vault dashboard to the setting.

**Acceptance Scenarios**:

1. **Given** the blog index in any locale, **When** the reader looks at the newest posts, **Then** the Gravatar post is first, with its date, author and summary.
2. **Given** the post page, **When** the reader reads it, **Then** it says what was true before (initials only), what changes, that a photo they upload always comes first, and that the setting is off by default.
3. **Given** the post page, **When** the reader follows the numbered steps, **Then** they reach **Use Gravatar for contacts without a photo** in Preferences, starting from the vault dashboard, using the application's own labels.
4. **Given** the post page, **When** the reader looks for the privacy implications, **Then** the post states that Monica asks Gravatar itself, so Gravatar never learns who is looking.
5. **Given** a screenshot in the post, **When** the reader clicks it, **Then** it opens full screen.

---

### User Story 2 - Developers and assistants users learn of the API change (Priority: P2)

A reader who uses the Monica API or an assistant connected through MCP learns that the setting can be read and changed there, and that getting the picture of a contact now always answers an image.

**Why this priority**: the pull request is flagged as a breaking API change, so integrators must be warned, but most readers only care about the setting.

**Independent Test**: read the post's last section and check it names the changed behaviour, the new `avatar_url` field and the documentation link.

**Acceptance Scenarios**:

1. **Given** the post, **When** an integrator reads its closing section, **Then** they learn that the picture of a contact now answers the photo, else the Gravatar, else the initials as an image, and no longer answers "not found".
2. **Given** the post, **When** they look for more detail, **Then** the documentation, pull request and report a problem links are under the body.

---

### User Story 3 - The post reaches subscribers, crawlers and is logged (Priority: P3)

The post appears in each locale's feed, sitemap and listing for language models like every other post, has a social card per language, and the change is recorded on the site's changes page with its time in UTC.

**Why this priority**: it extends reach and keeps the log honest, but the post works without it.

**Independent Test**: in the built site, find the post in each feed, the sitemap, its Markdown copy and the changes page.

**Acceptance Scenarios**:

1. **Given** each locale's feed and the sitemap, **When** they are read, **Then** the post is present for all eight locales.
2. **Given** the changes page, **When** it is read, **Then** an entry names the new post, dated in UTC.

### Edge Cases

- A translation missing in one language leaves a dead link in the sitemap for that locale, so the build MUST fail rather than ship it.
- Gravatar, Monica and the interface labels are translated the way the application shows them in each language, and are the same each time within a post. Monica is never declined in Russian.
- A long German or French title must not break the blog card or the social card, so a shorter card title is allowed.
- The application's behaviour for a person with several email addresses, or one marked sensitive, is stated only as the help guide states it: addresses are tried in the order the page shows them, and a sensitive one is never sent.
- Demo vault people are used as examples, never a generic "user".

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The site MUST publish one new feature post (a post with the feature category) dated 2026-12-17, in every language the site ships in, with the same address, date, icon, pull request number and documentation link in all of them.
- **FR-002**: The post MUST follow the feature post shape: the situation before, what changes and the benefit, a "how to" section with numbered steps starting from the vault dashboard, then what happens to the reader's data.
- **FR-003**: The steps MUST use the application's own labels, taken from its help guide, and MUST end on the setting **Use Gravatar for contacts without a photo** in Preferences.
- **FR-004**: The post MUST state that the setting is off until turned on, that an uploaded photo always comes first, that Monica asks Gravatar itself so Gravatar never sees who is looking, and that pages draw the initials first and the picture when it arrives.
- **FR-005**: The post MUST mention the API and assistant tools for the setting, and warn plainly of the API change to the picture of a contact and the new `avatar_url` field.
- **FR-006**: The post MUST carry a main screenshot and a screenshot for the steps that need one, taken from the local application with the demo vault, each with alt text describing what it shows. No fabricated screenshots.
- **FR-007**: The post MUST link to the documentation (the Preferences guide), the pull request and the issue tracker, and MUST list related feature posts only when a real one exists.
- **FR-008**: The post MUST appear first in each language's blog index and feed, and be present in the sitemap, the listing for language models and as a Markdown copy, in every language.
- **FR-009**: The post MUST have a social card in every language.
- **FR-010**: The site's change log MUST record the post, with its time in UTC.
- **FR-011**: The post MUST follow the site's voice: sentence case, no emoji, no exclamation marks, no dashes as punctuation, the reader addressed as "you".

### Key Entities

- **Feature post**: a dated article with title, summary, author, main screenshot, icon, pull request, documentation link and body, existing once per language with the same address and date.
- **Change log entry**: a dated line on the changes page describing what readers can now notice.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In all 8 languages, the post is the first item on the blog index and shows the "New feature" badge.
- **SC-002**: A reader starting on the vault dashboard reaches the Gravatar setting by following the post in 5 steps or fewer.
- **SC-003**: Every label in bold in the post matches the label the application shows in that language.
- **SC-004**: The site builds with no missing translation and no dead link, and the post's address appears in 8 of 8 sitemap and feed entries.
- **SC-005**: Sharing the post's address in any language shows a card with that language's title.

## Assumptions

- The author is Regis Freyd, the byline the other feature posts use.
- The address is `gravatar-for-contacts`, taken from the changelog entry, and is the same in every language.
- The title says what the reader gets: "Contacts without a photo can now show their Gravatar", after the changelog's own title.
- The documentation link is the Preferences guide, `https://my.monicahq.com/docs/en/your-account-and-security/preferences`, to be confirmed against the guide's section and slug.
- The main screenshot is a contact list or page of the demo vault with Gravatar pictures shown. If the local data has no Gravatar for any demo address, the changelog's or the pull request's own screenshot is reused, cropped.
- The API change is covered in a short closing section, since the help centre has the detail.
- Not in scope: rewriting existing posts, adding new site copy in `lang/`, and opening the pull request, which is done only when asked.

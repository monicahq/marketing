# Feature Specification: Press and mentions

**Feature Branch**: `2027-01-01-press-mentions` | **Created**: 2027-01-01 | **Status**: Clarified

**Input**: User description: "Lance speckit specify pour la feature suivante", with the brief "Monica, Press & Mentions" and the census `monica-revue-du-web-2027-01-01.md` (411 addresses). The brief is kept beside this file as [product-spec.md](product-spec.md). It is the source for the English copy (§4.1, §4.7, §5.2), the categories (§4.5), the fields of a source and a publication (§6.2, §6.3), the validation rules (§6.5) and the editorial rules (§7), which are not restated here. Where the two differ, this file wins.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See who has written about Monica (Priority: P1)
A visitor who wonders whether Monica is serious opens "Monica around the world", sees how many mentions, sources, languages and countries there are, and goes through the whole catalogue by category, each entry leading straight to the original publication.

**Why this priority**: the catalogue is the feature; everything else selects from it or feeds it. **Independent Test**: open the page in any language with JavaScript off; every published mention can be reached through plain links, and the four figures match a count of the catalogue made by hand.

**Acceptance Scenarios**:
1. **Given** the published catalogue, **When** the page opens, **Then** each category with at least one mention has a heading, a count and a compact list, newest first, undated entries last, ties in title order.
2. **Given** a mention with no known author, date or country, **When** it is listed, **Then** those fields are absent, with no "unknown" and no guess in their place.
3. **Given** a French page listing a German article, **Then** the title stays in German, and the interface, the category and the language's name are in French.
4. **Given** a talk with a page and a recording, **Then** it is one mention with a secondary link, and counts once.

### User Story 2 - Trust Monica from the homepage (Priority: P1)
A first time visitor scrolling the homepage meets a small section saying people have written about Monica since 2017, with four to six publications they may recognise, the real number of mentions and a link to the page.

**Why this priority**: most visitors never open the press page; this is where the catalogue earns trust. **Independent Test**: on the homepage, every publication shown exists in the catalogue as a published, verified mention, the figure never exceeds the catalogue's count, and the link opens the press page in the reader's language.

**Acceptance Scenarios**:
1. **Given** a publication whose logo may not be used, **Then** its name is shown as text in the same row.
2. **Given** a phone, **Then** the publications wrap onto several lines and nothing scrolls sideways or moves by itself.
3. **Given** any wording in the section, **Then** nothing calls these publications partners, customers or endorsers.

### User Story 3 - Find the mentions that matter to me (Priority: P2)
A reader looking for a Synology tutorial or for articles in Spanish searches and filters the whole catalogue, then shares the address of the result.

**Why this priority**: with hundreds of entries, browsing alone stops working, but the catalogue is useful without it. **Independent Test**: search "synology", add a language and a year, copy the address into a new window; the same results, count and controls come back.

**Acceptance Scenarios**:
1. **Given** several filters and a search, **Then** only mentions matching all of them remain, with the number of results announced.
2. **Given** "echange" typed without its accent or in capitals, **Then** it finds "échange".
3. **Given** active filters, **Then** categories without a result disappear, and one action clears everything.
4. **Given** no result, **Then** the page says so and offers to clear the search.

### User Story 4 - Start with the best pieces (Priority: P2)
A journalist short of time reads four to six pieces chosen by the team, each with its source, original title, short description, and year, language and type when known.

**Independent Test**: the selection shows in the order the team set; removing one of its mentions from the published catalogue stops the build with a message naming it.

### User Story 5 - Write about Monica (Priority: P2)
A journalist or video maker finds, on the same page, a short and a long description, the project's history and founders, logos, illustrations and recent screenshots to download with their conditions of use, and the way to contact the team.

**Independent Test**: every asset downloads, opens and states its conditions of use; no screenshot shows a real person's data; the contact link opens the existing support page.

### User Story 6 - Suggest a publication (Priority: P3)
Somebody who wrote about Monica follows a link to a prefilled public form asking for the address (required), and the source, title and language (optional). The team decides what is added.

**Independent Test**: the link opens the form with its fields; submitting without an address is refused.

### User Story 7 - Keep the catalogue true (Priority: P3)
A maintainer adds, corrects or archives a mention by changing the catalogue in a pull request, following a written weekly procedure (§11.2), and is stopped when an entry is invalid.

**Independent Test**: a duplicate address, an unknown source, a malformed country code and a selection naming a draft each stop the build, with a message naming the entry.

### Edge Cases
- The census often translates titles into French (for more than half of its non French entries, by a rough count). Such a title is never published as the original: it is read again from the publication, or the entry stays a draft.
- A video was not watched, or only an indexed extract was read (15 and 30 census entries): it is at most partially verified, its description says only what is known, and it is never featured.
- A link fails once: the entry stays, is checked again, and is archived only by a person.
- A filter address holds a value that no longer exists: it is ignored, and the rest of the selection applies.
- JavaScript is off: search and filters are not shown, and the full catalogue remains browsable.
- Titles in Chinese, Japanese or Russian, or very long ones: they wrap, and are announced in their own language.
- A critical review or an article about an old version: it is listed like the others, with its version when known.

## Requirements *(mandatory)*

### Functional Requirements
- **FR-001**: The site MUST have one press page per site language, at a translated address under the language's prefix (`/en/press/` in English), linked as "Press & mentions" in the footer's Company section and not in the header.
- **FR-002**: The four figures and every category count MUST be computed from the published catalogue, and an editor MUST be able to hide a figure whose data is too thin.
- **FR-003**: The page MUST show the editor's ordered selection of 4 to 6 mentions, which also stay in the catalogue.
- **FR-004**: Every published mention MUST be listed under its one main category, in the order fixed by the brief, with the fields of §4.4 that are known; a country MUST show its flag beside its name, never alone.
- **FR-005**: The whole catalogue MUST be on the press page, without pagination and readable without JavaScript, and the introduction MUST link to the catalogue and to the press kit, which the list pushes far down.
- **FR-006**: Readers MUST be able to search title, source, author, description and tags, and to combine filters on category, language, country, year and Monica version, over the whole catalogue.
- **FR-007**: The search and filters MUST be kept in the page's address, and those addresses MUST NOT be offered to search engines as separate pages.
- **FR-008**: Only entries marked published and verified, or partially verified and approved by a person, MUST be public; drafts and archived entries MUST be left out of the page, the figures and the files sent to the browser.
- **FR-009**: The build MUST fail on any entry or selection breaking the rules of §6.5, and MUST report possible editorial duplicates without failing.
- **FR-010**: A reprint, a translation or another access to the same content MUST be a secondary link of one mention, never a second mention.
- **FR-011**: Talks by the team, sponsored pieces and pages by competitors or partners MUST be labelled as such when known.
- **FR-012**: The homepage section MUST sit between the privacy and pricing sections, with the copy of §5.2, 4 to 6 publications chosen by the editor and the count rounded down to the ten.
- **FR-013**: A logo MUST be shown only when its use is allowed and recorded; otherwise the publication's name is shown as text.
- **FR-014**: Each description MUST be original, neutral and one or two sentences long, written in English; a page in another language MUST show its translation when there is one and the English text, announced as English, until then.
- **FR-015**: Everything else on the page and in the homepage section MUST ship in all eight languages together, while titles, authors and source names stay as published.
- **FR-016**: The import MUST account for each of the 411 census addresses as a mention, a secondary link, a draft or an exclusion with its reason.
- **FR-017**: A country known only from the forum or platform (61 addresses) or from a third party (25) MUST be left empty until confirmed.
- **FR-018**: The press kit MUST reuse existing descriptions, history, logos and pandas, and state the conditions of use of each asset.
- **FR-019**: The feature MUST NOT add any measurement: no event on a click, a download, a search or a filter (§10 of the brief is dropped).
- **FR-020**: The page MUST load nothing from a third party for its entries (no embed, remote image or script), and carry no rating, review or endorsement markup.
- **FR-021**: The maintenance procedure MUST be written in the repository, and every change to the catalogue MUST go through a pull request approved by a person.
- **FR-022**: Links to publications MUST be followed by search engines by default, whatever their category and including those suggested by the community; only a sponsored piece is marked `sponsored` and a source of uncertain reliability `nofollow`, each recorded by an editor on the entry or its source, `ugc` is never used, and a link opening a new tab carries `noopener`.

### Key Entities
- **Source**: a publication, blog, channel or platform with a stable identity, whatever its number of domains.
- **Mention**: one distinct piece of content about Monica, from one source, in one main category, with its secondary links and its state of verification.
- **Category**: one of the ten fixed groups, translated, in a fixed order.
- **Selections**: two independent ordered lists of mentions, one for the press page and one for the homepage.

## Success Criteria *(mandatory)*

### Measurable Outcomes
- **SC-001**: 411 of 411 census addresses are accounted for, and no published title, date, author or country lacks a source that a reviewer can check.
- **SC-002**: The published figures equal a manual recount of the catalogue, in 8 of 8 languages.
- **SC-003**: A reader finds a given tutorial by search or filters in under 30 seconds.
- **SC-004**: With 1,000 entries, results update within half a second of the last key press on a mid range phone.
- **SC-005**: The homepage loads none of the catalogue beyond the publications it shows.
- **SC-006**: Both surfaces meet WCAG 2.2 AA in light and dark mode, by keyboard alone, in German and in Chinese.
- **SC-007**: A maintainer adds a valid mention by editing the catalogue alone, without touching a template.

## Assumptions
- One page holds the whole catalogue, by the owner's decision of 2027-01-01, against §4.6 of the brief: 390 mentions at most weigh about 30 kB compressed. Splitting it is reconsidered near 1,000. Launch does not wait for every census entry: verified ones go live, the rest stay drafts. The launch count will be below 411, since at least 21 addresses are reprints, so "400+" is a format and not a promise.
- Repeated automatic bulletins (14 addresses, two series) become one mention per series, under Archives.
- The contribution form lives in this site's public repository, where the catalogue is, not in the application's. The weekly check is a written procedure; scheduling an agent to run it is a separate decision.
- The press contact is the support page; the address itself is never printed. The brief counts as the owner's approval for press logos, panda pictures (the team page's globe on the press page, a new one on the homepage when supplied) and a light entrance effect on the homepage, off when reduced motion is asked. These exceptions are recorded in the design rules; hover changes colour only. Without a picture, both surfaces ship without one.
- English descriptions on translated pages are an exception to principle IV of the constitution, which the pull request that builds the feature MUST amend, for these descriptions only.
- The site's existing page view count, present on every page, is left as it is and covers the press page like any other. The awards row under the homepage headline stays as it is; the new section shows publications, not rankings.
- Out of scope: a page per mention, a content management system, on site submissions, automatic publication, a header link and usage measurement.

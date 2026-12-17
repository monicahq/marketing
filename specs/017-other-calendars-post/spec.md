# Feature Specification: Feature post, dates in another calendar

**Feature Branch**: `2026-12-17-other-calendars-post` | **Created**: 2026-12-17 | **Status**: Draft

**Input**: User description: "dans la pr 8321 de monica, on introduit la notion de calendrier autre que gregorian. c'est une feature tres importante et bcp demandée. fais en un blog post qui explique d'abord à quoi ca sert, pourquoi on fait ca, comment ca marche, et pourquoi c genial dans monica. c un blog post de feature." The pull request is "feat(reminders): support other non gregorian calendars" (monicahq/monica#8321, open on 2026-12-17), closing issues #7343, #3355 and #7627.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - A reader understands why this matters and how to use it (Priority: P1)

A Monica user, in any of the eight languages, opens the newest post and learns, in this order: what a date in another calendar is for (a grandmother's lunar birthday that moves every year, a yahrzeit, a Hijri birthday), why Monica built it (one of the most requested features, people whose family keeps dates in two calendars), how it works (the steps from the vault dashboard), and why it is better in Monica than elsewhere (reminders on the right day every year, leap months handled by each calendar's custom, nothing sent to an outside service, the calendar kept through phones, exports and the API).

**Why this priority**: this is the whole request, and the order of the four parts is the owner's.

**Independent Test**: read the post in each locale and check the four parts come in that order; follow the steps in the application from the vault dashboard to a saved birthday in the Chinese calendar.

**Acceptance Scenarios**:

1. **Given** the blog index in any locale, **When** the reader looks at the newest posts, **Then** this post is first, with the "New feature" badge, its date, author and summary.
2. **Given** the post, **When** the reader reads its opening, **Then** it shows, with a demo vault person, a date that falls on a different Gregorian day each year and what keeping it by hand meant.
3. **Given** the post, **When** the reader reads why it was built, **Then** it says the feature was long and widely requested, without inventing a count of votes or users.
4. **Given** the post, **When** the reader follows the numbered steps, **Then** they reach **Use another calendar**, the **Calendar** list and a saved date, starting from the vault dashboard, with the application's own labels.
5. **Given** the post, **When** the reader reaches the part on why it is good in Monica, **Then** it names the six calendars, the reminders on the right Gregorian day, the handling of missing days and leap months, the age kept in Gregorian years, smart lists, and that the calendar survives phones (CardDAV and CalDAV), exports and the API.
6. **Given** a screenshot in the post, **When** the reader clicks it, **Then** it opens full screen.

---

### User Story 2 - A careful reader learns the limits (Priority: P2)

A reader whose family follows a sighted moon or starts a day at sunset learns where Monica's day may differ from theirs, and what is not supported.

**Why this priority**: honesty about limits protects trust, but most readers only need the steps.

**Independent Test**: read the closing section and check each limit against the help guide.

**Acceptance Scenarios**:

1. **Given** the post, **When** the reader looks for limits, **Then** it says a Hebrew or Islamic day starts at sunset, Islamic communities waiting for the moon can be a day or two apart, dates that happen once stay Gregorian, weekly and monthly reminders are not offered, and each calendar covers a range of years.

---

### User Story 3 - The post reaches subscribers, crawlers and is logged (Priority: P3)

The post appears in each locale's feed, sitemap, Markdown copy and listing for language models, has a social card per language, and is logged on the changes page in UTC.

**Independent Test**: in the built site, find the post in each feed, the sitemap, `/llms.txt` and the changes page.

**Acceptance Scenarios**:

1. **Given** each locale's feed and the sitemap, **When** they are read, **Then** the post is present for all eight locales.
2. **Given** the changes page, **When** it is read, **Then** an entry names the new post, dated in UTC.

### Edge Cases

- The pull request is not merged yet: the post must not ship before the feature is live, or it promises something readers cannot use.
- Calendar names, month names and interface labels are translated as the application shows them in each language; the examples stay correct (a real Gregorian day for the lunar date given, checked, not guessed).
- No calendar, festival or religion is presented as the default or the exception; examples are neutral and respectful.
- A long German or French title must not break the blog card or the social card.
- Demo vault people are used as examples, never a generic "user".

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The site MUST publish one new feature post in every language the site ships in, with the same address, date, icon, pull request number and documentation link in all of them.
- **FR-002**: The body MUST follow the owner's order: what it is for, why Monica built it, how it works (numbered steps from the vault dashboard), why it is good in Monica, then the limits.
- **FR-003**: The steps MUST use the labels of the help guide "Keep a date in another calendar" (**Use another calendar**, **Calendar**, **I do not know the year**, **Gregorian calendar** to go back).
- **FR-004**: The post MUST list the six calendars (Chinese, Korean, Hebrew, Islamic civil, Islamic Umm al-Qura, Persian) and say what each is used for, as a table or list.
- **FR-005**: The post MUST state that Monica works the days out itself from published tables and never asks an outside service.
- **FR-006**: Every fact in the post MUST be checkable in the pull request, its help guide or its changelog entry; no claim beyond them.
- **FR-007**: The post MUST carry a main screenshot and screenshots for the steps that need one, taken from the application with the demo vault, or the pull request's own screenshots, each with alt text describing what it shows.
- **FR-008**: The post MUST link to the help guide, the pull request and the issue tracker, and list the smart lists and keep in touch posts as related where they genuinely relate.
- **FR-009**: The post MUST appear first in each language's blog index and feed, and in the sitemap, `/llms.txt` and as a Markdown copy, with a social card in every language.
- **FR-010**: The site's change log MUST record the post, with its time in UTC.
- **FR-011**: The post MUST follow the site's voice: sentence case, no emoji, no exclamation marks, no dashes as punctuation, the reader addressed as "you", Monica in the third person.

### Key Entities

- **Feature post**: a dated article with title, summary, author, main screenshot, icon, pull request, documentation link and body, once per language with the same address and date.
- **Change log entry**: a dated line on the changes page.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In all 8 languages, the post is the first item on the blog index and shows the "New feature" badge.
- **SC-002**: A reader starting on the vault dashboard saves a birthday in another calendar by following the post in 6 steps or fewer.
- **SC-003**: Every label in bold matches the label the application shows in that language, and every worked example (lunar date to Gregorian day) is correct.
- **SC-004**: The site builds with no missing translation and no dead link, and the post appears in 8 of 8 feeds and sitemap entries.
- **SC-005**: A reader can answer, from the post alone, what the feature is for, why it exists, how to use it and what it does not do.

## Assumptions

- The post ships only once #8321 is merged and deployed; it is dated the day it ships (2026-12-17 if merged today).
- The author is Regis Freyd, the byline of the other feature posts.
- The address is `birthdays-in-other-calendars`, from the changelog entry's file name; the title is close to the changelog's: "Birthdays can now be written in the Chinese, Hebrew, Islamic or Persian calendar", shortened if a card needs it.
- The documentation link is `https://my.monicahq.com/docs/en/people/keep-a-date-in-another-calendar` (section and slug of the help guide).
- The example is a demo vault person with a Chinese lunar birthday, as the help guide does with Ross's grandmother; a second short example may use the Hebrew or Islamic calendar.
- "Why we built it" cites the three closed issues as evidence of demand, without numbers the issues do not show.
- The API, MCP and DAV details get one short paragraph; the help centre has the rest.
- Not in scope: new site copy in `lang/`, a feature page for calendars, and opening the pull request, done only when asked.

# Feature Specification: Blog post announcing Keep in touch

**Feature Branch**: `2026-12-08-keep-in-touch-post`

**Created**: 2026-12-08

**Status**: Draft

**Input**: User description: "la pr 8162 a apporté un changement important: les keep in touch. fais un super blog post pour cette feature. indique à quoi ça va servir. indique pourquoi on en a besoin. ajoute comme les autres blog posts des screenshots et un tutorial d'utilisation. utilise la skill pour ça"

Sources (the authority on every label and click): changelog entry `01M99J3J0ZT5JTKGF8X2X652ZW` and
pull request 8162 in `monicahq/monica`, merged 2026-12-08, and the help centre guide
`relationships-and-life-events/keep-in-touch`. The `feature-post` skill governs the shape of the work.

## User Scenarios & Testing *(mandatory)*

### User Story 1: Understand what Keep in touch is for and why it exists (Priority: P1)

A reader of the blog (a current user or somebody evaluating Monica) opens the post and learns, before
any instruction, what they had to put up with before (Monica said when they were last in touch, but
noticing that months had passed was up to them) and what Monica now does for them (suggest when to
reconnect, from a rhythm they choose per person).

**Why this priority**: the user asked first for "what it is for" and "why we need it"; without that
the tutorial has no reason to be read.

**Independent Test**: read only the text above the first heading; it answers "what can I do now that
I could not before, and why would I want to" with a person from the demo vault.

**Acceptance Scenarios**:

1. **Given** the post in any locale, **When** a reader reads its opening, **Then** it names the problem (people drifting away unnoticed) and the benefit (a gentle suggestion, never a score or a streak).
2. **Given** the opening, **When** it is compared with the guide, **Then** it states that suggestions follow the life events already recorded, so nothing is entered twice.

### User Story 2: Turn Keep in touch on for someone by following the post (Priority: P1)

A Monica user follows a numbered tutorial, starting on the vault dashboard, to give a person a rhythm
and see the result on their page, with a screenshot on most steps.

**Why this priority**: the tutorial is the second explicit request, and the shape every feature post shares.

**Independent Test**: a user with an account follows only the numbered steps and ends with a person
whose Keep in touch button shows the chosen rhythm.

**Acceptance Scenarios**:

1. **Given** the tutorial, **When** a reader follows it, **Then** step 1 starts on the vault dashboard and every step is one click or one decision, with the application's own label in bold.
2. **Given** a screenshot in a step, **When** the reader clicks it, **Then** it opens full screen with its caption, and the arrows move between the post's screenshots.

### User Story 3: Learn the rest of the feature from the same post (Priority: P2)

After the tutorial, the reader learns, in short sections, how to snooze a suggestion, where the Keep in
touch view of the dashboard is and what its three tabs hold, how to ask for the daily or weekly email,
and how to turn Keep in touch off.

**Why this priority**: these are the next questions a reader asks; the guide linked under the post has the detail.

**Independent Test**: each section can be followed on its own and matches the guide's labels.

**Acceptance Scenarios**:

1. **Given** the snooze section, **When** read, **Then** it states that a snooze changes neither Last in touch nor the rhythm.
2. **Given** the email section, **When** read, **Then** it states that no email is sent when nobody needs attention.

### Edge Cases

- A contact that cannot have a rhythm (the reader's own contact, an archived or a partial contact) is mentioned in one sentence, as the guide does.
- The 2018 post `stay-in-touch` already uses a similar name: the new post's slug and title must not collide with or be confused with it.
- A title too long for the social card in a long locale (German) gets a shorter card title in that locale only.
- A screenshot the local demo data cannot show (an overdue suggestion, the dashboard view with several people) falls back to the help centre's or the pull request's image, cropped.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The post MUST exist in all eight locales, with the same slug (`keep-in-touch`), date (2026-12-08), author and file name in each.
- **FR-002**: The post MUST be a feature post (`category: feature`) carrying an icon, the pull request number 8162, the help centre URL of the guide, and a main screenshot with translated alt text.
- **FR-003**: The body MUST follow the feature post shape: the situation before, what changes and why it matters, a `How to` tutorial, then short sections on snoozing, the dashboard view, the email and turning it off.
- **FR-004**: The tutorial's first step MUST start on the vault dashboard, and each interface label MUST match the application in that locale, the same way each time.
- **FR-005**: The post MUST carry one main screenshot and a screenshot for most steps, taken from the local instance with the demo vault, each with alt text describing the screen and its state and a one sentence caption.
- **FR-006**: The copy MUST NOT present Keep in touch as a score, a streak or a task list, and MUST NOT imply an assistant built into Monica: the API and MCP access is described as connecting the reader's own tools.
- **FR-007**: The examples MUST use people from the demo vault (Phoebe, Ross, Joey, Chandler) rather than "a user".
- **FR-008**: Every locale MUST have its social card drawn and committed, and `changes.php` MUST have an entry for the new post.
- **FR-009**: The copy MUST contain no emoji, no exclamation mark and no dash used as punctuation, in any locale.

### Key Entities

- **Rhythm**: how often the reader wants to see a person (a preset from every week to every year, or a number of days).
- **Suggestion**: the next moment to reconnect, worked out from Last in touch plus the rhythm; it can be snoozed.
- **Keep in touch view**: a view of the vault dashboard with Needs attention, Upcoming and All.
- **Keep in touch email**: an optional daily or weekly summary, set in the account settings.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A reader can say what Keep in touch does and why it exists after reading only the opening, in under one minute.
- **SC-002**: A user following only the tutorial turns Keep in touch on for one person in under two minutes, without opening the help centre.
- **SC-003**: 100% of the bold interface labels in the post match the application's labels in that locale.
- **SC-004**: The post appears on the blog index of all eight locales, with its "New feature" badge, and the production build passes.
- **SC-005**: Every screenshot opens full screen and is legible at that size in light and dark site themes.

## Assumptions

- The reader is a single person with their own account; nothing in the post suggests sharing or a team (product invariant).
- `related` stays empty: no existing feature post covers the same area. Last in touch has no post of its own.
- The 2018 `stay-in-touch` post is left as it is; flagging it `outdated` is a separate decision for the owner.
- The vault dashboard redesign shipped in the same pull request (full width, vertical tabs) appears in the screenshots but is not announced by this post.
- No new copy is needed in `lang/`: the labels around a feature post already exist under `blog.feature`.
- The author is Regis Freyd, and the post is dated the day the pull request was merged.

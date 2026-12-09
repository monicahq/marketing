# Feature Specification: Blog post announcing the Keep in touch board

**Feature Branch**: `2026-12-09-keep-in-touch-board-post`

**Created**: 2026-12-09

**Status**: Draft

**Input**: User description: "on vient d'ajouter une grosse feature, les Keep in touch, dans les dernieres pull request. surtout la derniere pr en fait qui ajoute un dashboard de keep in touch. fais un blog post qui serait la suite de https://www.monicahq.com/en/blog/keep-in-touch/, pour indiquer ce qu' est la nouvelle feature, comment ca marche, avec screenshot etc,... et link les deux posts ensemble"

Sources (the authority on every label and click): changelog entry `01M9DRN6FC69JAFGGK843TTKN7`
("Everybody in a vault can now be sorted by rhythm on a board") and pull request 8171
(`feat(vaults): keep in touch board`) in `monicahq/monica`, merged 2026-12-09, and the help centre
guide `relationships-and-life-events/keep-in-touch`, section "Sort everybody by rhythm". The post it
follows is `keep-in-touch` (2026-12-08, pull request 8162). The `feature-post` skill governs the shape
of the work.

## User Scenarios & Testing *(mandatory)*

### User Story 1: Understand what the board adds to Keep in touch (Priority: P1)

A reader who read yesterday's post, or who arrives here first, learns from the opening what was
missing (a rhythm could only be chosen one person at a time, from their page, and nothing showed who
had no rhythm at all) and what the board now does (everybody in the vault, sorted into one column per
rhythm, with a column for the people not decided yet).

**Why this priority**: the user asked first for "what the new feature is"; the post is a sequel, so
its opening has to say what is new compared with the first post without repeating it.

**Independent Test**: read only the text above the first heading; it answers "what can I do now that
I could not do yesterday", and links to the first post for what Keep in touch itself is.

**Acceptance Scenarios**:

1. **Given** the post in any locale, **When** a reader reads its opening, **Then** it names the limit of the first release (one person at a time, no view of who is undecided) and the benefit of the board (decide for a whole vault at once).
2. **Given** the opening, **When** a reader has not read the first post, **Then** a link in the text leads to it, in the reader's locale.

### User Story 2: Sort people by rhythm by following the post (Priority: P1)

A Monica user follows a numbered tutorial, starting on the vault dashboard, to open the board, move a
person from **Not decided yet** to a rhythm (by dragging, or with the card's move menu), read the line
that confirms the change, and undo it.

**Why this priority**: "comment ça marche, avec screenshots" is the second explicit request, and the
shape every feature post shares.

**Independent Test**: a user with an account follows only the numbered steps and ends with a person
on a rhythm they chose from the board, without opening that person's page.

**Acceptance Scenarios**:

1. **Given** the tutorial, **When** a reader follows it, **Then** step 1 starts on the vault dashboard, and the board is reached from **Keep in touch** in the sidebar, just above **People**.
2. **Given** the step that moves a person, **When** read, **Then** it gives both ways: dragging the card, and the move menu on the card for a keyboard or a phone.
3. **Given** a screenshot in a step, **When** the reader clicks it, **Then** it opens full screen with its caption, and the arrows move between the post's screenshots.

### User Story 3: Know the rules of the board (Priority: P2)

After the tutorial, the reader learns in a short section what the columns mean and what a move does:
**Another rhythm** holds custom numbers of days and takes no cards, moving to another rhythm ends a
snooze and keeps Last in touch, moving to **Not decided yet** turns Keep in touch off after asking,
the name filter, and the one-column-at-a-time view on a phone.

**Why this priority**: these are the questions a reader asks once they start moving cards; the guide
linked under the post has the detail.

**Independent Test**: each rule in the section matches the help centre guide, label for label.

**Acceptance Scenarios**:

1. **Given** the section, **When** read, **Then** it states that moving someone to Not decided yet asks first and leaves their life events and Last in touch as they are.
2. **Given** the section, **When** read, **Then** it states that the reader's own contact, archived and partial contacts are not on the board.

### User Story 4: Move between the two posts (Priority: P2)

A reader of either post finds the other one: the new post links to the first one in its text and in
its similar features, and the first post lists the new one in its similar features, in every locale.

**Why this priority**: "link les deux posts ensemble" is an explicit request.

**Independent Test**: from either post, in any locale, one click reaches the other post in the same locale.

**Acceptance Scenarios**:

1. **Given** the first post in any locale, **When** a reader reaches the end of it, **Then** the new post is listed under its similar features.
2. **Given** the new post in any locale, **When** read, **Then** the first post is linked in the opening and listed under its similar features.

### Edge Cases

- A vault with no contacts shows an empty board that explains how it fills; the post mentions it in at most one sentence, or not at all.
- The first post's text still describes the Keep in touch view of the dashboard, which remains true; it is not rewritten. The view's new **See them by rhythm** link is mentioned in the new post.
- Linking the first post changes what its page shows (a new similar feature) but not its copy, so its `updated` date does not move.
- A title too long for the social card in a long locale (German) gets a shorter card title in that locale only.
- A drag cannot be shown in a still image: the screenshot of the move shows the move menu open on a card, or the board after the move with the confirmation line.
- The 2018 post `stay-in-touch` already uses a similar name; the new slug must not be confused with it.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The post MUST exist in all eight locales, with the same slug (`keep-in-touch-board`), date (2026-12-09), author and file name in each.
- **FR-002**: The post MUST be a feature post (`category: feature`) carrying an icon, the pull request number 8171, the help centre URL of the Keep in touch guide, a main screenshot of the board with translated alt text, and `related` naming `keep-in-touch`.
- **FR-003**: The first post (`keep-in-touch`) MUST list `keep-in-touch-board` in its `related`, in all eight locales, with nothing else in it changed.
- **FR-004**: The opening MUST link to the first post in the reader's locale, and MUST NOT repeat its tutorial (turning Keep in touch on from a person's page, snoozing, the email).
- **FR-005**: The body MUST follow the feature post shape: the situation before, what changes and why it matters, a `How to` tutorial on the board, then a short section on the rules of the board.
- **FR-006**: The tutorial's first step MUST start on the vault dashboard, and each interface label MUST match the application in that locale, the same way each time.
- **FR-007**: The post MUST carry one main screenshot and a screenshot for most steps, taken from the local instance with the demo vault, each with alt text describing the screen and its state, and a one sentence caption.
- **FR-008**: The copy MUST NOT present the board as a task list, a score or a pipeline to clear, and MUST NOT imply an assistant built into Monica: the new API and MCP access to a column is described as connecting the reader's own tools.
- **FR-009**: The examples MUST use people from the demo vault (Monica Geller, Phoebe, Ross, Joey, Chandler) rather than "a user".
- **FR-010**: Every locale MUST have its social card drawn and committed, and `changes.php` MUST have an entry for the new post.
- **FR-011**: The copy MUST contain no emoji, no exclamation mark and no dash used as punctuation, in any locale.

### Key Entities

- **Keep in touch board**: a page of each vault, opened from the sidebar, showing everybody who can have a rhythm, one column per rhythm.
- **Column**: one rhythm (Every week to Every year), plus **Not decided yet** (no rhythm) and **Another rhythm** (a custom number of days, takes no cards).
- **Card**: one person, with when they were last in touch and where they stand (overdue, due today, snoozed, or the next moment).
- **Move**: putting a card in another column, by dragging or with the card's menu; it can be undone right after.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A reader can say what the board adds to Keep in touch after reading only the opening, in under one minute.
- **SC-002**: A user following only the tutorial gives a person a rhythm from the board in under two minutes, without opening the help centre or the person's page.
- **SC-003**: 100% of the bold interface labels in the post match the application's labels in that locale.
- **SC-004**: In all eight locales, each post reaches the other in one click.
- **SC-005**: The post appears at the top of the blog index of all eight locales, with its "New feature" badge, and the production build passes.
- **SC-006**: Every screenshot opens full screen and is legible at that size in light and dark site themes.

## Assumptions

- "Le dashboard de keep in touch" in the request is the board of pull request 8171 (a vault page reached from the sidebar), not the Keep in touch view of the vault dashboard, which the first post already covers.
- The post is a short sequel rather than a full restatement: whatever the first post explains is linked, not repeated.
- The reader is a single person with their own account; nothing in the post suggests sharing or a team (product invariant).
- The author is Regis Freyd, and the post is dated the day the pull request was merged.
- No new copy is needed in `lang/`: the labels around a feature post already exist under `blog.feature`.
- Screenshots are taken from a local instance of `monicahq/monica` at or after the merge of pull request 8171, with the demo vault; the changelog's own image is the fallback for the main screenshot.

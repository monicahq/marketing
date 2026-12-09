# Research: second guide

Checked against `~/code/monica` (working tree on `2026-12-08-me-profile-api`; `origin/main` is
`27391fedb`) and the local demo instance. The guides plumbing is the first guide's
([003 research](../003-keep-in-touch-guide/research.md)).

| # | Decision | Rationale | Rejected |
| --- | --- | --- | --- |
| R1 | Guides sort `['-date', 'filename']` | Dates are days and both guides share one, so the menu needs a stated tie breaker (FR-011); Jigsaw's `sort` takes a list | Inventing a later date for this guide |
| R2 | Section 7 rewritten to what the code does, below | The draft's paragraphs were placeholders by its own note (FR-006) | Keeping the draft's hedged wording |
| R3 | Three screenshots: Chandler's Personal details in edit, Add a reminder, the vault's Reminders page on Coming up | The only steps the demo vault shows without editing its data; no screenshot for the anniversary field or gift ideas, which the demo vault does not hold (FR-007) | Seeding data into somebody's working instance |
| R4 | Related guides lists only the first guide | "How to organize your personal contacts" is unwritten (FR-008) | A `#` link |

## What section 7 may say (R2)

- A birthday is a **Birthday** field of the contact's template; on Basic contact it is in **Personal details** on the **General** tab, edited with **Edit**.
- **I do not know the year** stores month and day only. A month without a day is not possible.
- **Remind me about this date** repeats **Every year** by default (also 2, 5, 10 years, or once), at a time and time zone, and fires on the day only. The help centre itself advises a second reminder earlier for preparation.
- A contact's own reminders (**Reminders** panel on **Overview**, or the full **Add a reminder** form): **Once and no more**, **Every week**, **Every month**, **Every year**; "Nothing is sent ahead of it."
- Channels: in the app, email, and Telegram or text message where the instance offers them, set under **Settings**, **Notifications**, each with **Send a test**. Each reminder keeps its own time zone.
- Anniversary: a relationship's **Started on** and a **Marriage** life event record the date but drive no reminder; a **Recurring date** field added to the template, or a yearly reminder, does.
- Gift ideas: a **Gift ideas** section in the Friends and family template; on Basic contact, a note.
- Upcoming: the vault's **Reminders** page (**Coming up**, grouped by **When it is sent** or **Contact**), and **Needs your attention** on the dashboard, a week ahead.
- 29 February: a yearly reminder fires on the 28th in common years (tested). The guide stays general in section 8 and makes no other claim.

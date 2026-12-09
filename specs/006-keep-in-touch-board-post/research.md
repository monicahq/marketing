# Research: Blog post announcing the Keep in touch board

## R1. Where the screenshots come from

- **Decision**: the local instance (`https://monica.test`), as it stands. `~/code/monica` is on
  `2026-12-09-keep-in-touch-board` at `15abc636d`, which already holds the board (#8171) and one later fix,
  so nothing needs updating. Only the `.env` toggle of the `feature-post` skill (step 3) is touched, then restored.
- **Rationale**: the checkout has an uncommitted change (`changelog/2026-12-08-…-keep-in-touch.md`); it is
  somebody's working copy, so no switch, pull or migration. If a migration turns out to be missing, ask first.
- **Fallback**: the changelog image `public/images/changelog/01M9DRN6FC69JAFGGK843TTKN7-1.webp` for the main screenshot.
- **Alternatives considered**: the changelog image only (one image, not enough for a tutorial).

## R2. Interface labels in each locale

Read from `lang/<app locale>.json` in `~/code/monica` (site locale to app file as in spec 001: fr `fr_FR`,
de `de_DE`, es `es_ES`, pt `pt_BR`, nl `nl_NL`, zh `zh_CN`, ru `ru_RU`).

| English | fr | de | zh | ru |
| --- | --- | --- | --- | --- |
| Keep in touch | Garder le contact | In Kontakt bleiben | 保持联系 | Поддержание связи |
| Not decided yet | Pas encore décidé | Noch nicht festgelegt | 尚未决定 | Пока не выбрано |
| Another rhythm | Un autre rythme | Ein anderer Rhythmus | 其他频率 | Другой ритм |
| See them by rhythm | Les voir par rythme | Nach Rhythmus ansehen | 按频率查看 | Показать по ритму |
| Undo | Rétablir | Rückgängig | 撤销 | Отменить |

- The card's menu heading is **Move to** (`_move-menu.blade.php`); the bare key `Move` is translated as
  moving house in every file, so the post never uses it alone. The other locales are read the same way at translation time.
- Undo in French is "Rétablir" in the app: the post follows the app, as FR-006 requires.

## R3. Front matter values

| Field | Value |
| --- | --- |
| file | `source/_posts_<locale>/2026-12-09-keep-in-touch-board.md` |
| slug | `keep-in-touch-board` |
| icon | `grip` (the drag handle on a card; there is no columns glyph, and `calendar-repeat` is the first post's) |
| pullRequest | `8171` |
| docs | `https://my.monicahq.com/docs/en/relationships-and-life-events/keep-in-touch` (the board is a section of it) |
| related | `[keep-in-touch]`; and the first post gets `related: [keep-in-touch-board]` |
| images | `source/assets/images/blog/2026-12-09-keep-in-touch-board-<what>.webp` |

## R4. Linking the two posts

- **Decision**: `related` both ways (the skill's rule), plus a link in the new post's opening to
  `/<locale>/blog/keep-in-touch/`, written as a root relative Markdown link per locale.
- **Rationale**: `related` is what the layout renders as "Similar features"; the opening link is what a
  reader who did not read the first post needs first. The first post's copy and `updated` stay untouched (spec edge case).
- **Alternatives considered**: a "Read next" line added to the first post's body (a copy change to a post a day old; not asked).

## R5. Post outline (English, translated after)

1. Before: from Phoebe's page, one person at a time; nothing showed who still had no rhythm. Link to the first post.
2. What changes: a board per vault, one column per rhythm, **Not decided yet** for everybody else; decide for a whole vault in one sitting. A nudge, never a list to clear.
3. `## How to sort everybody by rhythm`: dashboard, **Keep in touch** in the sidebar above **People** (or **See them by rhythm** from the dashboard view), the board, drag Monica Geller to **Every month** or open her card's menu, **Move to**, **Every month**, the line above the board, **Undo**.
4. `## What a move does`: Another rhythm takes no cards; a new rhythm ends a snooze and keeps Last in touch; Not decided yet turns it off after asking; the filter; one column at a time on a phone; who is not on the board.
5. One line: apps and assistants the reader connects can list a column through the API and MCP.

## R6. Image conversion

`magick in.png -quality 82 out.webp`, as in spec 001 (`cwebp` is not installed).

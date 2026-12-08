# Research: Blog post announcing Keep in touch

## R1. Where the screenshots come from

- **Decision**: take them from the local instance (`https://monica.test`, served by lerd) after it reaches
  `origin/main` (merge `65aa688`, #8162) and its migrations have run. The three help centre images in
  `public/images/docs/en/life-events.keep-in-touch/` are the fallback for a state the demo data cannot show.
- **Rationale**: the local checkout is on `main` but one commit behind, so the feature is not there yet.
  Fast forwarding it and migrating touches somebody's working copy, so it needs the owner's go ahead first
  (`feature-post` skill, step 3).
- **Alternatives considered**: help centre images only (three images, not enough for a step by step tutorial).

## R2. Interface labels in each locale

- **Decision**: read the bold labels from `lang/<app locale>.json` on `origin/main` of `monicahq/monica`.
  Site locale to app file: fr `fr_FR`, de `de_DE`, es `es_ES`, pt `pt_BR` (the site writes "contato"),
  nl `nl_NL`, zh `zh_CN`, ru `ru_RU`.
- **Rationale**: the strings already exist on main (for example fr "Garder le contact", "Demande votre
  attention", "Reporter"), so SC-003 is checkable string by string.
- **Alternatives considered**: translating labels freely (fails FR-004).

## R3. Front matter values

| Field | Value |
| --- | --- |
| file | `source/_posts_<locale>/2026-12-08-keep-in-touch.md` |
| slug | `keep-in-touch` (the 2018 post is `stay-in-touch`) |
| icon | `calendar-repeat` (a rhythm; exists in `_partials/icon.blade.php`) |
| pullRequest | `8162` |
| docs | `https://my.monicahq.com/docs/en/relationships-and-life-events/keep-in-touch` |
| related | none |
| images | `source/assets/images/blog/2026-12-08-keep-in-touch-<what>.webp` |

## R4. Image conversion

- **Decision**: `magick in.png -quality 82 out.webp`.
- **Rationale**: `cwebp`, named by the skill, is not installed here; ImageMagick writes WebP itself.
  Installing a tool is not needed.

## R5. Post outline (English, translated after)

1. Before: Monica knew when you last saw Phoebe, but noticing that months had passed was up to you.
2. Why and what changes: a rhythm per person, a suggestion from Last in touch, a nudge and never a score.
3. `## How to keep in touch with someone`: dashboard, People, Phoebe's page, **Keep in touch**,
   **How often?**, **Start keeping in touch**, the band on Overview.
4. `## When the timing is wrong`: **Snooze** (Ross travelling), Undo, nothing else changes.
5. `## See who to reconnect with`: the dashboard view, Needs attention, Upcoming, All.
6. `## Get an email`: Settings, Keep in touch, Daily or Weekly, never sent when nobody needs attention.
7. `## Turn it off`, then one line on apps and assistants through the API and MCP.

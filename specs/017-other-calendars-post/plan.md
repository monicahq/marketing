# Implementation Plan: Feature post, dates in another calendar

**Branch**: `2026-12-17-other-calendars-post` | **Date**: 2026-12-17 | **Spec**: [spec.md](spec.md)

## Summary

One feature post (`category: feature`) in eight locales, following the `feature-post` and `blog-post` skills, built from monicahq/monica#8321, its help guide and changelog entry. Screenshots are the pull request's own (see [research.md](research.md)).

## Technical Context

| | |
| --- | --- |
| Stack | Jigsaw, Blade, Markdown posts in `source/_posts_<locale>/`, no code change |
| New files | 8 posts, 3 WebP screenshots, 8 social cards, one `changes.php` entry |
| Checks | `npm run build` (translations, dead links), post first on every index |
| Constraints | Constitution IV, VII, VIII, IX; voice rules of `.claude/CLAUDE.md` |

## Constitution Check

| Principle | Status |
| --- | --- |
| I Static, II Simplicity, III Jigsaw | Pass: content only, collections pick the post up |
| IV Every language ships together | Pass: 8 posts, labels from the app's own `lang/*.json` |
| V Accessible | Pass: alt text on every image, existing post layout |
| VI Design system | Pass: no styling change |
| VII Real product | Pass: real screenshots from the pull request; claims only from the PR, guide and changelog |
| VIII URLs | Pass: build and link check; card per locale |
| IX Logged | Pass: `changes.php` entry, `lastmod.changes` moved |
| XI Short record | Pass |

No violation; re-checked after design, unchanged.

## Post outline (English, then translated)

1. Before: Monica Geller's mother keeps her birthday on a Chinese lunar date; every year someone looks up the Gregorian day.
2. Why: long requested (issues #3355, #7343, #7627); families living with two calendars.
3. `## How to write a date in another calendar`: 6 steps, dashboard, People, the person, **Edit** on **Personal details**, **Use another calendar** and **Calendar**, year/month/day (or **I do not know the year**), **Save this section**.
4. `## Why it works well in Monica`: six calendars table, reminders on the right day, missing days and leap months, age stays Gregorian, smart lists, phones/exports/API/MCP, no outside service, right to left.
5. `## What to keep in mind`: sunset, sighted moon, one-off dates stay Gregorian, weekly/monthly reminders, year ranges, going back.

## Project Structure

```text
source/_posts_<locale>/2026-12-17-birthdays-in-other-calendars.md   (×8)
source/assets/images/blog/2026-12-17-birthdays-in-other-calendars-{preview,header,rtl}.webp
source/og/blog-birthdays-in-other-calendars-*.jpg  (npm run og)
changes.php, config.php (lastmod.changes)
```

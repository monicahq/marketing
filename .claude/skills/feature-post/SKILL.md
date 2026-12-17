---
name: feature-post
description: Use whenever a blog post has to be written about a feature that shipped in the Monica application (`category: feature`), from a changelog entry, a pull request or a feature name. Covers the research in monicahq/monica, the screenshots, the front matter, the body, the translations and the checks. Trigger on feature post, announce a feature, write up a changelog entry.
---

# Feature post

A blog post with `category: feature`: the layout adds a "New feature" badge, the main screenshot, the links (docs, pull request, report a problem) and similar features. Also follow `blog-post`.

## 1. Understand the feature

The application is checked out at `~/code/monica` (`git fetch` first). Read, in order, until you can say what a reader could not do before, what they can do now, and every click from the vault dashboard:

1. The changelog entry, `origin/main:changelog/<date>-<id>-<name>.md`: the spine of the post. Its screenshots are `public/images/changelog/<id>-<n>.webp`.
2. The pull request (`gh pr list --repo monicahq/monica --search "<words>" --state merged`): its number goes in the front matter; its screenshots may be reused.
3. The help centre guide, `docs/portal/en/<section>/<n>-<slug>.md`: the documentation URL (`https://my.monicahq.com/docs/en/<section>/<slug>`) and the authority on labels.
4. The code under `resources/views/app/`, only for what is still unclear.

## 2. Screenshots

Follow the application's `take-screenshot` skill (`~/code/monica/.claude/skills/take-screenshot/SKILL.md`), with Iris.

- Back up `~/code/monica/.env` to the scratchpad, add `MONICA_SCREENSHOT_LINK_ENABLED=true` and `DEBUGBAR_ENABLED=false`, `php artisan config:clear`. **Restore `.env` and clear the config when done.** Touch nothing else there.
- One link per capture (expires in five minutes); Herd serves https, so force `APP_URL`:

  ```bash
  L=$(APP_URL=https://monica.test php artisan monica:screenshot-link monica.geller@centralperk.example "--to=/vaults/1" | head -1)
  iris --scale 2 --size 1280x900 "$L" -o <scratchpad>/dashboard.png
  ```

- Crop with `magick in.png -crop WxH+X+Y +repage out.png`, or capture an element with `--selector '…' --padding 24`. Look at every image: Iris does not notice a sign-in page.
- `cwebp -quiet -q 82 in.png -o source/assets/images/blog/<date>-<slug>-<what>.webp`, `<what>` being `preview` for the main one, then `dashboard`, `panel`… Keep the 2x pixels.

## 3. English post

`source/_posts_en/<date>-<slug>.md`:

```yaml
---
title: 'You can now change the template of a contact'
slug: change-contact-template
date: 2026-11-25
author: 'Regis Freyd'
description: 'One or two sentences: what changed, and the benefit.'
category: feature
icon: layers                      # a name from source/_partials/icon.blade.php
screenshot:
  src: /assets/images/blog/2026-11-25-change-contact-template-preview.webp
  alt: 'What the screenshot shows, and in what state'
  caption: 'The line under it.'    # optional
pullRequest: 8014
docs: https://my.monicahq.com/docs/en/people/change-the-template
related: [other-feature-slug]      # optional; add this slug to theirs too, in every locale
---
```

`isFeature()` fails the build on a missing field or an unknown `related` slug.

Body, always this shape:

1. **Before**: what a reader put up with, with a demo vault person (Rachel, Monica, Chandler).
2. **Now**: what they can do, and what Monica does to make it safe.
3. **`## How to <do the thing>`**: an ordered list. Step 1 always starts on the vault dashboard; each step is one click with the interface's label in bold. A screenshot sits indented inside its step, caption as the image title:

   ```markdown
   1. Open your vault. On its dashboard, choose **People** in the sidebar.

      ![The dashboard of the Personal vault, with People in the sidebar](/assets/images/blog/…-dashboard.webp "The vault dashboard. People is in the sidebar.")
   ```

4. Optionally, what happens to the data, what is not possible yet, how to go back.

Alt text describes the screen and its state, never the file.

## 4. Translate

`translate` skill. Identical in every locale: file name, slug, date, `category`, `icon`, `screenshot.src`, `pullRequest`, `docs`, `related`. Translated: `title`, `description`, `screenshot.alt`, `screenshot.caption`, body, alt texts, captions; bold labels as the app shows them in that language.

## 5. Cards and checks

`npm run og -- blog-<slug>` (the card reads "New feature · <year>"). Then `npm run build`, and in the built-in browser (`npm run serve`, never Claude in Chrome): badge, screenshots, numbered steps, links, full screen view with arrows and Escape, a phone width, dark mode, another language. Commit as `feat(blog): announce …`; open the pull request only when asked.

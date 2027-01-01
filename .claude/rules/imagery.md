---
paths:
  - "source/assets/images/**"
  - "source/_partials/**/*illustration*"
  - "source/_partials/home/product/**"
  - "source/_partials/home/awards/**"
---

# Pictures, marks and illustrations

The rule is flat colour, no imagery. Every exception below is the owner's decision; nothing else gets one.

## Photos

- The blog byline (`authorAvatar()` in `config.php`, `assets/images/authors/`, initials otherwise) and the about page's cut-out portraits in tinted arches (`_partials/about/team.blade.php`, `assets/images/about/`, WebP with `@2x`).
- The demo vault's photo avatars for Chandler Bing, Monica Geller, Rachel Green and Ross Geller (`_partials/home/product/avatar.blade.php`, `assets/images/home/people/`, 80px with `@2x`): in the homepage product picture, the row of faces above the headline (eager, first screenful), and in the drawings of the AI memory, people, details, relationships, timeline and reminders pages. The partial knows them by the vault's spelling and by `cast` in the page's language. Everybody else keeps initials.

## Third-party marks

Claude, OpenAI and Gemini on the API page (`_partials/api/brand.blade.php`, inline SVG, OpenAI's in `currentColor`, Gemini's gradients included); GitHub beside the star count and on its award badge (`_partials/github-mark.blade.php`); Docker's whale on its badge (`_partials/docker-mark.blade.php`, Simple Icons); the MCP clients on the AI memory page (`_partials/ai-memory/client-mark.blade.php`: Claude and ChatGPT reuse the API marks, Claude Code, Cursor and Codex from LobeHub Icons in `currentColor`).

## The press page

- **Flags of countries** (`_partials/flag.blade.php`, uppercase ISO codes) beside a publication's country, always with its name. The language menu has its own, in lowercase. No other page shows a country's flag.
- **Logos of publications**: none until their permission is recorded in `logo_attribution` in `source/_press/sources.json`. Names stand as text until then.

## The pandas, the one illustration family

Usually a day and a night version (two lazy `<img>`, `dark:hidden` and `hidden dark:block`) with `@2x` copies, in `assets/images/<area>/`:

- footer (every page); homepage headline meadow (`home/meadow-day.webp`, `meadow-night.webp`, in `home/product.blade.php`); pricing headline; team mission globe (also on the press page, without the two people); blog index rule (`blog-index/garden.webp`); cookie notice; AI memory hero and open-source section; personal data hero, and its dark ownership band (night only); MCP hero, and its dark self-hosting band (one picture); languages hero (one transparent picture); handbook introduction; contribute page (light only); sign-in page (party hat for the new Monica, armchair for classic); sales hero, team and closing; every guide (`guides/panda-day.webp`, `panda-night.webp`, one pair for all); vCard to CSV hero; the four award popovers on the homepage (`home/panda-throne-*`, `panda-desk-*`, `panda-cage-*`, `panda-whale-*`).
- Light mode only until they get night versions: the blog index garden, the cookie notice and the contribute page.

The CSV to vCard, vCard viewer and vCard merger pages have none yet.
